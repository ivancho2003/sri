<?php
date_default_timezone_set('America/Guayaquil');

include '../../conexion1.php';
$conectar = new mysqli($servidor, $nombre, $clave, $base);

/* ===========================
   DATOS DE LA EMPRESA (EMISOR)
   =========================== */
$empre = "SELECT * FROM datos_empresa";
$res   = $conectar->query($empre);

$dato1 = 0;
if ($res->num_rows > 0) {
    while($rowx = $res->fetch_assoc()) {

        $dato1  = $rowx['RUC'];
        $dato2  = $rowx['RAZON_SOCIAL'];
        $dato3  = $rowx['NOMBRE_COMERCIAL'];
        $dato4  = $rowx['DIRECCION'];
        $dato5  = $rowx['DEPARTAMENTO'];
        $dato6  = $rowx['PROVINCIA'];
        $dato7  = $rowx['DISTRITO'];
        $dato8  = $rowx['TELEFONO'];
        $dato9  = $rowx['CORREO'];
        $dato10 = $rowx['WEB'];
        $dato11 = $rowx['UBIGEO'];
        $dato12 = $rowx['ESTABLECIMIENTO'];
        $dato13 = $rowx['PUNTO_EMISION'];
    }
}

/* ===========================
   DATOS DE LA NOTA DE DÉBITO
   (TABLA nota_legal)
   =========================== */
$sql       = "SELECT * FROM nota_legal";
$resultado = $conectar->query($sql);

$total1 = 0;
if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {

        $id       = $row['ID'];
        $total1   = $row['FECHA_REGISTRO'];       // fecha emisión ND (formato BD)
        $total2   = $row['HORA_REGISTRO'];
        $total3   = $row['TIPO_COMPROBANTE_DESP'];
        $total4   = $row['SERIE_DESP'];
        $total5   = $row['SECUENCIAL_DESP'];      // secuencial ND
        $total6   = $row['TIPO_COMPROBANTE_ANT']; // tipo doc modificado
        $totalxp  = $row['FECHA_EMISION_ANT'];    // fecha doc sustento (factura)
        $total7   = $row['DNI'];                  // identificacion cliente
        $total8   = $row['NOMBRE'];               // nombre cliente
        $total9   = $row['DIRECCION'];            // dirección cliente
        $total10  = $row['DESCRIPCION'];          // concepto
        $total11  = $row['PRECIO_UNITARIO'];      // valor base
        $total12  = $row['IGV'];                  // opcional, si lo usas
        $total13  = $row['SUB_TOTAL'];
        $total14  = $row['NOTA'];
        $total15  = $row['JUSTIFICACION'];        // motivo ND
        $total16  = $row['SERIE_ANT'];            // serie factura modificada (001-001)
        $total17  = $row['SECUENCIAL_ANT'];       // secuencial factura modificada
    }
}

/* ==============
   UTILIDADES
   ============== */
function nf($n, $d = 2) { 
    return number_format($n, $d, '.', ''); 
}

function mod11($c) {
    $b = 7; $f = 2; $t = 0;
    for ($i = strlen($c) - 1; $i >= 0; $i--) {
        $t += $f * $c[$i];
        $f = ($f < $b) ? $f + 1 : 2;
    }
    $m = 11 - ($t % 11);
    return $m == 11 ? '0' : ($m == 10 ? '1' : $m);
}

/**
 * Clave de Acceso – Estructura oficial SRI:
 * DDMMAAAA + TIPO + RUC + AMBIENTE + SERIE + SECUENCIAL + COD.NUM. + TIPO_EMISION + DIGITO (mod11)
 */
function claveAcceso($f, $td, $r, $amb, $serie, $sec, $cn, $te = '1') {

    // Aseguramos que solo haya dígitos en campos numéricos
    $r     = preg_replace('/\D/', '', $r);
    $serie = preg_replace('/\D/', '', $serie);
    $sec   = preg_replace('/\D/', '', $sec);
    $cn    = preg_replace('/\D/', '', $cn);

    $base = date('dmY', strtotime($f)) .
            str_pad($td, 2, '0', STR_PAD_LEFT) .
            str_pad($r, 13, '0', STR_PAD_LEFT) .
            $amb . $serie .
            str_pad($sec, 9, '0', STR_PAD_LEFT) .
            str_pad($cn, 8, '0', STR_PAD_LEFT) . $te;

    return $base . mod11($base);
}

/* ==============
   EMISOR
   ============== */
$emisor = [
    'ruc'                   => $dato1,
    'razonSocial'           => $dato2,
    'nombreComercial'       => $dato3,
    'dirMatriz'             => $dato4,
    'dirEstablecimiento'    => 'CALLE FALSA 123',
    'obligadoContabilidad'  => 'SI',
    'ambiente'              => '1',     // 1: pruebas, 2: producción
    'tipoEmision'           => '1',     // emisión normal
    'estab'                 => $dato12,
    'ptoEmi'                => $dato13,
    'secuencial'            => $total5, // SECUENCIAL_DESP = secuencial ND
    'codDoc'                => '05'     // NOTA DE DÉBITO (según SRI)
];

/* ==============
   CLIENTE
   ============== */
$cliente = [
    'tipoIdentificacionComprador' => '05',     // cédula
    'razonSocial'                 => $total8,  // nombre cliente
    'identificacion'              => $total7,  // DNI / cédula
    'direccion'                   => $total9,
    'email'                       => 'arroba'  // aquí luego pones el correo real
];

/* ===========================
   DATOS NOTA DE DÉBITO
   =========================== */
$fecha         = $total1;                      // fecha de emisión ND en la BD (Y-m-d)
$serie         = $emisor['estab'] . $emisor['ptoEmi'];  // EEEPPP
$estabptoemi   = $emisor['estab'] . "-" . $emisor['ptoEmi'];
$numeroFacturaModificada = $total16 . '-' . $total17;   // ej: 001-001-000000123
// Fecha de emisión del documento sustento en formato dd/mm/aaaa (como exige SRI)
// LIMPIAR Y USAR TAL CUAL VIENE DE LA BD
$fechaEmisionDocSustento = trim($totalxp);
file_put_contents('oculto.txt', $fechaEmisionDocSustento);
// Validación opcional para asegurar que cumple el patrón del SRI: dd/mm/20xx
if (!preg_match('/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/20[0-9]{2}$/', $fechaEmisionDocSustento)) {
    die('Error: FECHA_EMISION_ANT tiene un formato inválido: ' . htmlspecialchars($fechaEmisionDocSustento));
}

$motivo       = $total15;                      // justificación / razón ND

/* ==============
   DETALLES ND
   ============== */
$detalles = [
    [
        'codigoInterno'   => 'P001',
        'descripcion'     => $total10,   // descripción del concepto
        'cantidad'        => 1,
        'precioUnitario'  => $total11,   // base que se incrementa
        'descuento'       => 0,
        'codigo'          => '2',       // IVA
        'codigoPorcentaje'=> '2',       // según tabla SRI (ajústalo si usas 15% oficial)
        'tarifa'          => 15         // % IVA (ej. 15)
    ]
];

/* ==============
   CÁLCULOS
   ============== */
foreach ($detalles as &$d) {
    $d['precioTotalSinImpuesto'] = $d['cantidad'] * $d['precioUnitario'] - $d['descuento'];
    $d['baseImponible']          = $d['precioTotalSinImpuesto'];
    $d['valor']                  = round($d['baseImponible'] * $d['tarifa'] / 100, 2);
}
unset($d);

$totSin = 0; 
$impTot = 0; 
$tImp   = [];

foreach ($detalles as $d) {
    $totSin += $d['precioTotalSinImpuesto'];
    $impTot += $d['precioTotalSinImpuesto'] + $d['valor'];

    $k = $d['codigo'] . '-' . $d['codigoPorcentaje'];

    if (!isset($tImp[$k])) {
        $tImp[$k] = [
            'codigo'           => $d['codigo'],
            'codigoPorcentaje' => $d['codigoPorcentaje'],
            'baseImponible'    => 0,
            'valor'            => 0
        ];
    }
    $tImp[$k]['baseImponible'] += $d['baseImponible'];
    $tImp[$k]['valor']          += $d['valor'];
}

/* ==============
   CLAVE DE ACCESO (NOTA DE DÉBITO – codDoc 05)
   ============== */
$emisor['claveAcceso'] = claveAcceso(
    $fecha,                 // fecha emisión ND (BD)
    $emisor['codDoc'],      // 05 – Nota de Débito
    $emisor['ruc'],
    $emisor['ambiente'],
    $serie,
    $emisor['secuencial'],
    '12345678',             // código numérico (puedes generarlo aleatorio)
    $emisor['tipoEmision']
);

/* ==================
   infoNotaDebito (según ficha técnica SRI)
   ================== */
$infoNotaDebito = [
    'fechaEmision'                => date('d/m/Y', strtotime($fecha)),
    'dirEstablecimiento'          => $emisor['dirEstablecimiento'],
    'tipoIdentificacionComprador' => $cliente['tipoIdentificacionComprador'],
    'razonSocialComprador'        => $cliente['razonSocial'],
    'identificacionComprador'     => $cliente['identificacion'],
    'obligadoContabilidad'        => $emisor['obligadoContabilidad'],
    'codDocModificado'            => '01',                    // factura
    'numDocModificado'            => $numeroFacturaModificada,
    'fechaEmisionDocSustento'     => $fechaEmisionDocSustento,
    'totalSinImpuestos'           => nf($totSin),
    'valorTotal'                  => nf($impTot),             // en ND se usa "valorTotal"
    'moneda'                      => 'DOLAR',
    'totalConImpuestos'           => $tImp,
    // Para el nodo <motivos><motivo><razon>... se usará este campo en el generador XML
    'motivo'                      => $motivo
];

require 'xml_ec_nd.php';   // <-- archivo para construir la NOTA DE DÉBITO (no la de crédito)

// Crear carpeta 'xml' si no existe
if (!is_dir('xml')) mkdir('xml');

// Definir ruta del archivo XML
$ruta      = 'xml/' . $emisor['claveAcceso'] . '.xml';
$xmlmues   = $emisor['claveAcceso'] . '.xml';
$xmlmuesin = $emisor['claveAcceso'];

// Crear instancia del generador y generar el XML de NOTA DE DÉBITO
$gen = new GeneradorXMLEcuador21();
$gen->crearXMLNotaDebito($ruta, $emisor, $cliente, $infoNotaDebito, $detalles);

// Mensaje final
echo "✅ Nota de Débito v 1.0.0 generada correctamente: $ruta";

// Registrar datos de la ND en la tabla (claveAcceso, serie, etc.)
require '../regisdato.php';
$reg = new Registroda();
$reg->Generadanotadebito($id, $xmlmuesin, $estabptoemi);

// Firmar XML
require '../firmaecu/firma.php';
$fir = new Generadorfirma();
$fir->Firmacomprobante($xmlmues);

// Enviar al SRI
require '../enviarsri/enviar_xml_sri.php';
$env = new Generarenvioxmlfir();
$env->Enviarxml($xmlmues);

// Consultar autorización
require '../autorizacion/consultar_autorizacion.php';
$aut = new Generarauto();
$aut->Autorizacionxml($xmlmuesin);
