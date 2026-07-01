<?php

require_once "clases/myConexionPDO.php";

$db = new mod_db();

$id = isset($_GET["id"]) ? $_GET["id"] : 0;

// buscar datos del colaborador para mostrar el nombre
$consulta = "SELECT * FROM colaboradores WHERE id = $id";
$colaborador = $db->object($consulta);

if (!$colaborador) {
    echo "Colaborador no encontrado";
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Cargo</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h1>Asignar Nuevo Cargo</h1>

    <p>
        Colaborador:
        <strong>
            <?php echo $colaborador->nombre . " " . $colaborador->apellido; ?>
        </strong>
    </p>

    <form action="index.php?accion=guardarCargo" method="POST">

        <input type="hidden" name="colaborador_id" value="<?php echo $colaborador->id; ?>">

        <h2>Nuevo perfil laboral</h2>

        <label>Codigo de empleado</label>
        <input type="text" name="codigo_empleado" required>

        <label>Nueva ocupacion</label>
        <input type="text" name="ocupacion" required>

        <label>Planilla</label>
        <select name="planilla" required>
            <option value="">Seleccione</option>
            <option value="Permanente">Permanente</option>
            <option value="Eventual">Eventual</option>
            <option value="Interino">Interino</option>
        </select>

        <label>Tipo de empleado</label>
        <select name="tipo_empleado" required>
            <option value="">Seleccione</option>
            <option value="Administrativo">Administrativo</option>
            <option value="Operativo">Operativo</option>
            <option value="Tecnico">Tecnico</option>
        </select>

        <label>Nuevo salario</label>
        <input type="number" step="0.01" name="salario" required>

        <label>Fecha de inicio del nuevo cargo</label>
        <input type="date" name="fecha_inicio" required>

        <button type="submit">Guardar nuevo cargo</button>

        <a class="boton" href="index.php?accion=listar">Volver</a>

    </form>
</div>

</body>
</html>