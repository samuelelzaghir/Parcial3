<?php

require_once "vendor/autoload.php";
require_once "clases/myConexionPDO.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// conexion a la base de datos
$sql = new mod_db();
$con = $sql->getConexion();

// crear documento de excel
$documento = new Spreadsheet();

$documento
    ->getProperties()
    ->setCreator("Parcial3")
    ->setLastModifiedBy("Parcial3")
    ->setTitle("Reporte de Colaboradores")
    ->setDescription("Archivo generado desde el sistema de rrhh");

// hoja principal
$hoja = $documento->getActiveSheet();
$hoja->setTitle("Colaboradores");

// encabezados del reporte
$encabezado = [
    "ID",
    "Documento",
    "Nombre",
    "Apellido",
    "Edad",
    "Tipo Sangre",
    "Sexo",
    "Nacionalidad",
    "Ruta",
    "Departamento",
    "Estado Civil",
    "Correo",
    "Celular",
    "Codigo Empleado",
    "Ocupacion",
    "Planilla",
    "Tipo Empleado",
    "Salario",
    "Fecha Inicio",
    "Fecha Fin",
    "Activo",
    "Motivo Baja",
    "Firma Digital",
    "Estado Firma"
];

$hoja->fromArray($encabezado, null, "A1");

// consulta para traer los datos
$consulta = "SELECT 
                c.id,
                c.documento,
                c.nombre,
                c.apellido,
                c.edad,
                c.tipo_sangre,
                c.sexo,
                c.nacionalidad,
                c.ruta,
                c.departamento,
                c.estado_civil,
                c.correo,
                c.celular,
                p.codigo_empleado,
                p.ocupacion,
                p.planilla,
                p.tipo_empleado,
                p.salario,
                p.fecha_inicio,
                p.fecha_fin,
                p.activo,
                p.motivo_baja,
                p.firma_digital
            FROM colaboradores c
            INNER JOIN perfiles_laborales p
            ON c.id = p.colaborador_id
            ORDER BY c.id ASC";

$sentencia = $con->prepare($consulta);
$sentencia->execute();

// llenar excel desde la fila 2
$filaExcel = 2;

while ($reg = $sentencia->fetchObject()) {

    // verificar firma digital
    $salarioFirma = rtrim(rtrim($reg->salario, "0"), ".");

    $textoFirma = $reg->codigo_empleado . $reg->ocupacion . $reg->planilla . $reg->tipo_empleado . $salarioFirma . $reg->fecha_inicio;
    $firmaNueva = hash("sha256", $textoFirma);

    if ($firmaNueva == $reg->firma_digital) {
        $estadoFirma = "Valido";
    } else {
        $estadoFirma = "Alterado";
    }

    $hoja->setCellValue("A" . $filaExcel, $reg->id);
    $hoja->setCellValue("B" . $filaExcel, $reg->documento);
    $hoja->setCellValue("C" . $filaExcel, $reg->nombre);
    $hoja->setCellValue("D" . $filaExcel, $reg->apellido);
    $hoja->setCellValue("E" . $filaExcel, $reg->edad);
    $hoja->setCellValue("F" . $filaExcel, $reg->tipo_sangre);
    $hoja->setCellValue("G" . $filaExcel, $reg->sexo);
    $hoja->setCellValue("H" . $filaExcel, $reg->nacionalidad);
    $hoja->setCellValue("I" . $filaExcel, $reg->ruta);
    $hoja->setCellValue("J" . $filaExcel, $reg->departamento);
    $hoja->setCellValue("K" . $filaExcel, $reg->estado_civil);
    $hoja->setCellValue("L" . $filaExcel, $reg->correo);
    $hoja->setCellValue("M" . $filaExcel, $reg->celular);
    $hoja->setCellValue("N" . $filaExcel, $reg->codigo_empleado);
    $hoja->setCellValue("O" . $filaExcel, $reg->ocupacion);
    $hoja->setCellValue("P" . $filaExcel, $reg->planilla);
    $hoja->setCellValue("Q" . $filaExcel, $reg->tipo_empleado);
    $hoja->setCellValue("R" . $filaExcel, $reg->salario);
    $hoja->setCellValue("S" . $filaExcel, $reg->fecha_inicio);
    $hoja->setCellValue("T" . $filaExcel, $reg->fecha_fin);
    $hoja->setCellValue("U" . $filaExcel, $reg->activo);
    $hoja->setCellValue("V" . $filaExcel, $reg->motivo_baja);
    $hoja->setCellValue("W" . $filaExcel, $reg->firma_digital);
    $hoja->setCellValue("X" . $filaExcel, $estadoFirma);

    $filaExcel++;
}

// se guarda el archivo en la carpeta doc_exportados
$nombreArchivo = "Reporte_Colaboradores.xlsx";
$ruta = "doc_exportados/" . $nombreArchivo;

$writer = new Xlsx($documento);
$writer->save($ruta);

// descargar el archivo
header("Location: " . $ruta);
exit;

?>