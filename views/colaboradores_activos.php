<?php

require_once "clases/myConexionPDO.php";

$db = new mod_db();

// consulta para ver solo los colaboradores con cargo activo
$consulta = "SELECT 
                c.id,
                c.documento,
                c.nombre,
                c.apellido,
                c.edad,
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
                p.activo
            FROM colaboradores c
            INNER JOIN perfiles_laborales p 
            ON c.id = p.colaborador_id
            WHERE p.activo = 'Si'
            ORDER BY c.id DESC";

$colaboradores = $db->Arreglos($consulta);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Colaboradores Activos</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h1>Colaboradores Activos</h1>

    <a class="boton" href="index.php">Nuevo colaborador</a>
    <a class="boton" href="index.php?accion=listar">Ver historial</a>
    <a class="boton" href="exportar_excel.php">Exportar Excel</a>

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
                <th>Cargo actual</th>
                <th>Planilla</th>
                <th>Tipo</th>
                <th>Salario</th>
                <th>Fecha inicio</th>
                <th>Activo</th>
                <th>Accion</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($colaboradores) > 0) { ?>

                <?php foreach ($colaboradores as $fila) { ?>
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
                        <td><?php echo $fila["fecha_inicio"]; ?></td>
                        <td><?php echo $fila["activo"]; ?></td>
                        <td>
                            <a class="boton" href="index.php?accion=nuevoCargo&id=<?php echo $fila["id"]; ?>">
                                Nuevo cargo
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="17">No hay colaboradores activos</td>
                </tr>

            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>