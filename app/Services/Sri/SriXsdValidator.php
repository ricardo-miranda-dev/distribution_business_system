<?php

namespace App\Services\Sri;

use DOMDocument;

class SriXsdValidator
{
    /**
     * Devuelve la lista de errores; vacia si el XML cumple el XSD.
     * El XSD importa xmldsig-core-schema.xsd por ruta relativa: debe estar en la misma carpeta.
     */
    public function validar(string $xml, string $xsdPath): array
    {
        $prev = libxml_use_internal_errors(true);
        libxml_clear_errors();

        $doc = new DOMDocument();
        $errores = [];

        if (!$doc->loadXML($xml)) {
            $errores[] = 'El XML no esta bien formado';
        } elseif (!$doc->schemaValidate($xsdPath)) {
            foreach (libxml_get_errors() as $e) {
                $errores[] = trim($e->message) . ' (linea ' . $e->line . ')';
            }
        }

        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        return $errores;
    }
}