<?php

namespace App\Services\Sri;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use DOMDocument;
use DOMElement;
use DOMXPath;
use RuntimeException;

/**
 * Firma XAdES-BES (enveloped) segun el Anexo 14 de la ficha tecnica del SRI:
 * RSA-SHA1, C14N 1.0 inclusivo y tres referencias
 * (SignedProperties, KeyInfo y el comprobante #comprobante).
 */
class XadesBesSigner
{
    private const NS_DS = 'http://www.w3.org/2000/09/xmldsig#';
    private const NS_ETSI = 'http://uri.etsi.org/01903/v1.3.2#';
    private const NS_XMLNS = 'http://www.w3.org/2000/xmlns/';
    private const C14N = 'http://www.w3.org/TR/2001/REC-xml-c14n-20010315';
    private const SHA1 = 'http://www.w3.org/2000/09/xmldsig#sha1';

    private DOMDocument $doc;

    public function firmar(string $xml, string $p12, string $clave, ?DateTimeInterface $ahora = null): string
    {
        $certs = [];
        if (!openssl_pkcs12_read($p12, $certs, $clave)) {
            $detalle = [];
            while ($e = openssl_error_string()) {
                $detalle[] = $e;
            }
            throw new RuntimeException('No se pudo abrir el .p12 (clave incorrecta o formato antiguo): ' . implode(' | ', $detalle));
        }

        $certPem = $certs['cert'];
        $pkey = openssl_pkey_get_private($certs['pkey']);
        if (!$pkey) {
            throw new RuntimeException('No se pudo leer la llave privada del certificado');
        }

        $info = openssl_x509_parse($certPem);
        $ahora ??= new DateTimeImmutable('now', new DateTimeZone('America/Guayaquil'));
        if ($info['validTo_time_t'] < $ahora->getTimestamp()) {
            throw new RuntimeException('El certificado de firma esta vencido');
        }
        if ($info['validFrom_time_t'] > $ahora->getTimestamp()) {
            throw new RuntimeException('El certificado de firma aun no es valido (revisa la hora del servidor)');
        }

        $detalles = openssl_pkey_get_details(openssl_pkey_get_public($certPem));
        if (($detalles['type'] ?? null) !== OPENSSL_KEYTYPE_RSA) {
            throw new RuntimeException('El certificado no es RSA');
        }

        $der = base64_decode(preg_replace('/-----(BEGIN|END) CERTIFICATE-----|\s+/', '', $certPem));
        $certB64 = base64_encode($der);
        $certDigest = base64_encode(sha1($der, true));
        $modulo = base64_encode($detalles['rsa']['n']);
        $exponente = base64_encode($detalles['rsa']['e']);

        $this->doc = new DOMDocument('1.0', 'UTF-8');
        $this->doc->preserveWhiteSpace = false;
        if (!$this->doc->loadXML($xml)) {
            throw new RuntimeException('El XML a firmar no esta bien formado');
        }
        $raiz = $this->doc->documentElement;
        if ($raiz->nodeName !== 'factura' || $raiz->getAttribute('id') !== 'comprobante') {
            throw new RuntimeException('El XML debe ser una factura con id="comprobante"');
        }
        if ($raiz->getElementsByTagNameNS(self::NS_DS, 'Signature')->length > 0) {
            throw new RuntimeException('El XML ya esta firmado');
        }

        // Digest del comprobante (antes de insertar la firma = transformacion enveloped)
        $digestComprobante = $this->digest($raiz);

        $n = fn () => random_int(100000, 999999);
        $sigId = 'Signature' . $n();
        $signedInfoId = 'Signature-SignedInfo' . $n();
        $sigValueId = 'SignatureValue' . $n();
        $certId = 'Certificate' . $n();
        $spId = $sigId . '-SignedProperties' . $n();
        $objId = $sigId . '-Object' . $n();
        $refSpId = 'SignedPropertiesID' . $n();
        $refCompId = 'Reference-ID-' . $n();

        // --- Estructura (los DigestValue y SignatureValue se completan despues)
        $sig = $this->doc->createElementNS(self::NS_DS, 'ds:Signature');
        $sig->setAttributeNS(self::NS_XMLNS, 'xmlns:etsi', self::NS_ETSI);
        $sig->setAttribute('Id', $sigId);

        $signedInfo = $this->e($sig, 'ds:SignedInfo', ['Id' => $signedInfoId]);
        $this->e($signedInfo, 'ds:CanonicalizationMethod', ['Algorithm' => self::C14N]);
        $this->e($signedInfo, 'ds:SignatureMethod', ['Algorithm' => 'http://www.w3.org/2000/09/xmldsig#rsa-sha1']);

        $refSp = $this->e($signedInfo, 'ds:Reference', [
            'Id' => $refSpId,
            'Type' => 'http://uri.etsi.org/01903#SignedProperties',
            'URI' => '#' . $spId,
        ]);
        $this->e($refSp, 'ds:DigestMethod', ['Algorithm' => self::SHA1]);
        $dvSp = $this->e($refSp, 'ds:DigestValue');

        $refKi = $this->e($signedInfo, 'ds:Reference', ['URI' => '#' . $certId]);
        $this->e($refKi, 'ds:DigestMethod', ['Algorithm' => self::SHA1]);
        $dvKi = $this->e($refKi, 'ds:DigestValue');

        $refComp = $this->e($signedInfo, 'ds:Reference', ['Id' => $refCompId, 'URI' => '#comprobante']);
        $transforms = $this->e($refComp, 'ds:Transforms');
        $this->e($transforms, 'ds:Transform', ['Algorithm' => 'http://www.w3.org/2000/09/xmldsig#enveloped-signature']);
        $this->e($refComp, 'ds:DigestMethod', ['Algorithm' => self::SHA1]);
        $this->e($refComp, 'ds:DigestValue', [], $digestComprobante);

        $sigValue = $this->e($sig, 'ds:SignatureValue', ['Id' => $sigValueId]);

        $keyInfo = $this->e($sig, 'ds:KeyInfo', ['Id' => $certId]);
        $x509 = $this->e($keyInfo, 'ds:X509Data');
        $this->e($x509, 'ds:X509Certificate', [], $certB64);
        $keyValue = $this->e($keyInfo, 'ds:KeyValue');
        $rsa = $this->e($keyValue, 'ds:RSAKeyValue');
        $this->e($rsa, 'ds:Modulus', [], $modulo);
        $this->e($rsa, 'ds:Exponent', [], $exponente);

        $obj = $this->e($sig, 'ds:Object', ['Id' => $objId]);
        $qp = $this->e($obj, 'etsi:QualifyingProperties', ['Target' => '#' . $sigId]);
        $sp = $this->e($qp, 'etsi:SignedProperties', ['Id' => $spId]);
        $ssp = $this->e($sp, 'etsi:SignedSignatureProperties');
        $this->e($ssp, 'etsi:SigningTime', [], $ahora->setTimezone(new DateTimeZone('America/Guayaquil'))->format('Y-m-d\TH:i:sP'));
        $sc = $this->e($ssp, 'etsi:SigningCertificate');
        $cert = $this->e($sc, 'etsi:Cert');
        $cd = $this->e($cert, 'etsi:CertDigest');
        $this->e($cd, 'ds:DigestMethod', ['Algorithm' => self::SHA1]);
        $this->e($cd, 'ds:DigestValue', [], $certDigest);
        $is = $this->e($cert, 'etsi:IssuerSerial');
        $this->e($is, 'ds:X509IssuerName', [], $this->nombreEmisor($info['issuer']));
        $this->e($is, 'ds:X509SerialNumber', [], (string) $info['serialNumber']);
        $sdop = $this->e($sp, 'etsi:SignedDataObjectProperties');
        $dof = $this->e($sdop, 'etsi:DataObjectFormat', ['ObjectReference' => '#' . $refCompId]);
        $this->e($dof, 'etsi:Description', [], 'contenido comprobante');
        $this->e($dof, 'etsi:MimeType', [], 'text/xml');

        $raiz->appendChild($sig);

        // --- Digests de SignedProperties y KeyInfo, ya dentro del documento
        $this->setText($dvSp, $this->digest($sp));
        $this->setText($dvKi, $this->digest($keyInfo));

        // --- Firma del SignedInfo
        $canonSignedInfo = $signedInfo->C14N(false, false);
        if (!openssl_sign($canonSignedInfo, $firma, $pkey, OPENSSL_ALGO_SHA1)) {
            throw new RuntimeException('No se pudo firmar: ' . openssl_error_string());
        }
        $this->setText($sigValue, base64_encode($firma));

        return $this->doc->saveXML();
    }

    /**
     * Verificacion local: recalcula los tres digests y comprueba la firma con el
     * certificado incluido en KeyInfo. Devuelve la lista de errores (vacia si es valida).
     */
    public function verificar(string $xmlFirmado): array
    {
        $errores = [];
        $doc = new DOMDocument();
        $doc->preserveWhiteSpace = false;
        if (!$doc->loadXML($xmlFirmado)) {
            return ['XML mal formado'];
        }

        $xp = new DOMXPath($doc);
        $xp->registerNamespace('ds', self::NS_DS);
        $xp->registerNamespace('etsi', self::NS_ETSI);

        $sig = $xp->query('//ds:Signature')->item(0);
        if (!$sig) {
            return ['No hay ds:Signature'];
        }
        $signedInfo = $xp->query('./ds:SignedInfo', $sig)->item(0);

        foreach ($xp->query('./ds:Reference', $signedInfo) as $ref) {
            /** @var DOMElement $ref */
            $uri = $ref->getAttribute('URI');
            $esperado = trim($xp->query('./ds:DigestValue', $ref)->item(0)->textContent);

            if ($uri === '#comprobante') {
                $copia = new DOMDocument();
                $copia->preserveWhiteSpace = false;
                $copia->loadXML($xmlFirmado);
                $cx = new DOMXPath($copia);
                $cx->registerNamespace('ds', self::NS_DS);
                foreach (iterator_to_array($cx->query('/*/ds:Signature')) as $s) {
                    $s->parentNode->removeChild($s);
                }
                $calculado = $this->digest($copia->documentElement);
            } else {
                $id = ltrim($uri, '#');
                $nodo = $xp->query("//*[@Id='{$id}' or @id='{$id}']")->item(0);
                if (!$nodo) {
                    $errores[] = "No se encontro el elemento referenciado {$uri}";
                    continue;
                }
                $calculado = $this->digest($nodo);
            }

            if ($calculado !== $esperado) {
                $errores[] = "Digest distinto en la referencia {$uri}";
            }
        }

        $certB64 = trim($xp->query('.//ds:X509Certificate', $sig)->item(0)->textContent ?? '');
        $pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split($certB64, 64, "\n") . "-----END CERTIFICATE-----\n";
        $valor = base64_decode(trim($xp->query('./ds:SignatureValue', $sig)->item(0)->textContent));
        $ok = openssl_verify($signedInfo->C14N(false, false), $valor, $pem, OPENSSL_ALGO_SHA1);
        if ($ok !== 1) {
            $errores[] = 'La firma (SignatureValue) no corresponde al SignedInfo';
        }

        return $errores;
    }

    private function digest(DOMElement $nodo): string
    {
        return base64_encode(sha1($nodo->C14N(false, false), true));
    }

    private function e(DOMElement $padre, string $nombre, array $attrs = [], ?string $texto = null): DOMElement
    {
        $ns = str_starts_with($nombre, 'etsi:') ? self::NS_ETSI : self::NS_DS;
        $el = $this->doc->createElementNS($ns, $nombre);
        foreach ($attrs as $k => $v) {
            $el->setAttribute($k, $v);
        }
        if ($texto !== null) {
            $el->appendChild($this->doc->createTextNode($texto));
        }
        $padre->appendChild($el);

        return $el;
    }

    private function setText(DOMElement $el, string $texto): void
    {
        $el->appendChild($this->doc->createTextNode($texto));
    }

    /** Nombre del emisor al estilo RFC 2253 (del mas especifico al mas general), como en el ejemplo del SRI */
    private function nombreEmisor(array $issuer): string
    {
        $partes = [];
        foreach (array_reverse($issuer, true) as $clave => $valor) {
            foreach (array_reverse((array) $valor) as $v) {
                $partes[] = $clave . '=' . preg_replace('/([,+"\\\\<>;])/', '\\\\$1', (string) $v);
            }
        }

        return implode(',', $partes);
    }
}