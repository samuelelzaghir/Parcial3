<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Colaborador</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<div class="contenedor">
    <h1>Registro de Colaborador</h1>
    <p>Formulario para registrar datos personales y laborales</p>

    <form action="index.php?accion=guardar" method="POST">

        <h2>Datos personales</h2>

        <label>Documento de identificacion</label>
        <input type="text" name="documento" required>

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Apellido</label>
        <input type="text" name="apellido" required>

        <label>Edad</label>
        <input type="number" name="edad" required>

        <label>Tipo de sangre</label>
        <select name="tipo_sangre" required>
            <option value="">Seleccione</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <label>Sexo</label>
        <select name="sexo" required>
            <option value="">Seleccione</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>

        <label>Nacionalidad</label>
        <input type="text" name="nacionalidad" required>

        <label>Ruta</label>
        <input type="text" name="ruta" required>

        <label>Departamento</label>
        <input type="text" name="departamento" required>

        <label>Estado civil</label>
        <select name="estado_civil" required>
            <option value="">Seleccione</option>
            <option value="Soltero">Soltero</option>
            <option value="Casado">Casado</option>
            <option value="Divorciado">Divorciado</option>
            <option value="Viudo">Viudo</option>
            <option value="Union libre">Union libre</option>
        </select>

        <label>Correo</label>
        <input type="email" name="correo" required>

        <label>Celular</label>
        <input type="text" name="celular" required>

        <h2>Perfil laboral</h2>

        <label>Codigo de empleado</label>
        <input type="text" name="codigo_empleado" required>

        <label>Ocupacion</label>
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

        <label>Salario</label>
        <input type="number" step="0.01" name="salario" required>

        <label>Fecha de inicio</label>
        <input type="date" name="fecha_inicio" required>

        <label>Fecha fin</label>
        <input type="date" name="fecha_fin">

        <label>Activo</label>
        <select name="activo" required>
            <option value="Si">Si</option>
            <option value="No">No</option>
        </select>

        <label>Motivo de baja</label>
        <textarea name="motivo_baja"></textarea>

        <button type="submit">Guardar colaborador</button>

    </form>
</div>

</body>
</html>