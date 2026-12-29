<script>
    const FACTOR_IVA = 1.15;//definido dependiendo el impuesto

    function lineSubtotalConIva(cantidad, precioPvp, descuento = 0) {
        return Number((
            (parseFloat(cantidad) * parseFloat(precioPvp)) - parseFloat(descuento || 0)
        ).toFixed(2));
    }

    function totalesDesdeLineas(subtotalesConIva) {
        const total = Number(subtotalesConIva.reduce((a, b) => a + b, 0).toFixed(2));
        const subtotalSinIva = Number((total / FACTOR_IVA).toFixed(2));
        const iva = Number((total - subtotalSinIva).toFixed(2));

        return { subtotalSinIva, iva, total };
    }

    function precioSinIvaVisual(precioPvp) {
        return Number((parseFloat(precioPvp) / FACTOR_IVA).toFixed(2));
    }

    function aplicarTotalesEnFormulario(subtotalesConIva) {
        const { subtotalSinIva, iva, total } = totalesDesdeLineas(subtotalesConIva);

        $('#sumas').html(subtotalSinIva.toFixed(2) + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;');
        $('#iva').html(iva.toFixed(2) + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;');
        $('#total').html(total.toFixed(2) + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;');
        $('#impuesto').val(iva.toFixed(2));
        $('#inputTotal').val(total.toFixed(2));

        return { subtotalSinIva, iva, total };
    }

    function recalcularDesdeArraySubtotales(subtotalArray) {
        const lineas = subtotalArray.filter(v => v !== undefined && !isNaN(v));
        return aplicarTotalesEnFormulario(lineas);
    }
</script>
