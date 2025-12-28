<?php
/* ============================================================
 *  Generador XML  SRI –  Factura versión 2.1.0  (sin contribuyenteEspecial)
 * ============================================================ */
class GeneradorXMLEcuador21
{
    public function crearXMLFactura(
        string $ruta, array $emi, array $cli,
        array $infoF, array $det, array $rets = []
    ): void {

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput       = true;
        $doc->preserveWhiteSpace = false;

        /* -------- raíz -------- */
        $fact = $doc->createElement('factura');
        $fact->setAttribute('id',      'comprobante');
        $fact->setAttribute('version', '2.1.0');
        $doc->appendChild($fact);

        /* -------- infoTributaria -------- */
        $it = $fact->appendChild($doc->createElement('infoTributaria'));
        foreach ([
            'ambiente','tipoEmision','razonSocial','nombreComercial','ruc',
            'claveAcceso','codDoc','estab','ptoEmi','secuencial','dirMatriz'
        ] as $t) $it->appendChild($doc->createElement($t, $emi[$t]));

        /* -------- infoFactura -------- */
        $inf = $fact->appendChild($doc->createElement('infoFactura'));
        foreach ([
            'fechaEmision','dirEstablecimiento','obligadoContabilidad',
            'tipoIdentificacionComprador','razonSocialComprador',
            'identificacionComprador','totalSinImpuestos','totalDescuento'
        ] as $t) $inf->appendChild($doc->createElement($t, $infoF[$t]));

        /* totalConImpuestos */
        $tci = $inf->appendChild($doc->createElement('totalConImpuestos'));
        foreach ($infoF['totalConImpuestos'] as $imp) {
            $ti = $tci->appendChild($doc->createElement('totalImpuesto'));
            $ti->appendChild($doc->createElement('codigo',           $imp['codigo']));
            $ti->appendChild($doc->createElement('codigoPorcentaje', $imp['codigoPorcentaje']));
            $ti->appendChild($doc->createElement('baseImponible',    number_format($imp['baseImponible'],2,'.','')));
            $ti->appendChild($doc->createElement('valor',            number_format($imp['valor'],2,'.','')));
        }

        foreach (['propina','importeTotal','moneda'] as $t)
            $inf->appendChild($doc->createElement($t, $infoF[$t]));

        /* pagos obligatorios */
        $pagos = $inf->appendChild($doc->createElement('pagos'));
        foreach ($infoF['pagos'] as $p){
            $pago = $pagos->appendChild($doc->createElement('pago'));
            foreach (['formaPago','total','plazo','unidadTiempo'] as $f)
                if ($p[$f] !== '')
                    $pago->appendChild($doc->createElement($f, $p[$f]));
        }

        /* retenciones (si existen) */
        if ($rets){
            $rN = $fact->appendChild($doc->createElement('retenciones'));
            foreach ($rets as $r){
                $re = $rN->appendChild($doc->createElement('retencion'));
                foreach ([
                    'codigo','codigoRetencion','baseImponible','porcentaje',
                    'valor','codDocSustento','numDocSustento','fechaEmisionDocSustento'
                ] as $f) $re->appendChild($doc->createElement($f, $r[$f]));
            }
        }

        /* -------- detalles -------- */
        $dn = $fact->appendChild($doc->createElement('detalles'));
        foreach ($det as $d){
            $de = $dn->appendChild($doc->createElement('detalle'));
            foreach (['codigoPrincipal','descripcion'] as $f)
                $de->appendChild($doc->createElement($f,$d[$f]));
            foreach ([['cantidad',6],['precioUnitario',6],
                      ['descuento',2],['precioTotalSinImpuesto',2]] as [$f,$dec])
                $de->appendChild($doc->createElement($f,
                                 number_format($d[$f],$dec,'.','')));

            $imps = $de->appendChild($doc->createElement('impuestos'));
            $im   = $imps->appendChild($doc->createElement('impuesto'));
            foreach (['codigo','codigoPorcentaje','tarifa'] as $f)
                $im->appendChild($doc->createElement($f,$d[$f]));
            foreach (['baseImponible','valor'] as $f)
                $im->appendChild($doc->createElement($f,
                                 number_format($d[$f],2,'.','')));
        }

        /* -------- infoAdicional -------- */
        $ia = $fact->appendChild($doc->createElement('infoAdicional'));
        foreach ([
            'Dirección'=>$cli['direccion'],
            'Email'     =>$cli['email'] ?? ''
        ] as $nom=>$val)
            if ($val!==''){
                $c=$doc->createElement('campoAdicional', htmlspecialchars($val));
                $c->setAttribute('nombre',$nom);
                $ia->appendChild($c);
            }

        /* guardar */
        $doc->save($ruta);
    }
}