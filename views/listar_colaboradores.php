<?php

require_once "clases/myConexionPDO.php";

$db = new mod_db();

// consulta para traer los colaboradores con su perfil laboral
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
                p.firma_digital
            FROM colaboradores c
            INNER JOIN perfiles_laborales p 
            ON c.id = p.colaborador_id
            ORDER BY c.id DESC";

$colaboradores = $db->Arreglos($consulta);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Colaboradores</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h1>Lista de Colaboradores</h1>

    <a class="boton" href="index.php">Nuevo colaborador</a>
    <a class="boton" href="exportar_excel.php">Exportar Excel</a>
    <a class="boton" href="index.php?accion=activos">Ver activos</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Edad</th>
                <th>Departamento</th>
                <th>Estado civil</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Codigo</th>
                <th>Ocupacion</th>
                <th>Planilla</th>
                <th>Tipo</th>
                <th>Salario</th>
                <th>Activo</th>
                <th>Firma</th>
                <th>Estado firma</th>
                <th>Accion</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($colaboradores) > 0) { ?>

                <?php foreach ($colaboradores as $fila) { ?>

                    <?php
                        // se vuelve a crear la firma para comparar
                        $salarioFirma = rtrim(rtrim($fila["salario"], "0"), ".");

                        $textoFirma = $fila["codigo_empleado"] . $fila["ocupacion"] . $fila["planilla"] . $fila["tipo_empleado"] . $salarioFirma . $fila["fecha_inicio"];
                        $firmaNueva = hash("sha256", $textoFirma);

                        if ($firmaNueva == $fila["firma_digital"]) {
                            $estadoFirma = "Valido";
                        } else {
                            $estadoFirma = "Alterado";
                        }
                    ?>

                    <tr>
                        <td><?php echo $fila["id"]; ?></td>
                        <td><?php echo $fila["documento"]; ?></td>
                        <td><?php echo $fila["nombre"]; ?></td>
                        <td><?php echo $fila["apellido"]; ?></td>
                        <td><?php echo $fila["edad"]; ?></td>
                        <td><?php echo $fila["departamento"]; ?></td>
                        <td><?php echo $fila["estado_civil"]; ?></td>
                        <td><?php echo $fila["correo"]; ?></td>
                        <td><?php echo $fila["celular"]; ?></td>
                        <td><?php echo $fila["codigo_empleado"]; ?></td>
                        <td><?php echo $fila["ocupacion"]; ?></td>
                        <td><?php echo $fila["planilla"]; ?></td>
                        <td><?php echo $fila["tipo_empleado"]; ?></td>
                        <td><?php echo $fila["salario"]; ?></td>
                        <td><?php echo $fila["activo"]; ?></td>
                        <td><?php echo substr($fila["firma_digital"], 0, 12) . "..."; ?></td>
                        <td><?php echo $estadoFirma; ?></td>
                        <td>
                            <a class="boton" href="index.php?accion=nuevoCargo&id=<?php echo $fila["id"]; ?>">
                                Nuevo cargo
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="18">No hay colaboradores registrados</td>
                </tr>

            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>