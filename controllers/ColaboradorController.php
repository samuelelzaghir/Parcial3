<?php

require_once "models/ColaboradorModel.php";

class ColaboradorController
{
    public function guardar()
    {
        // se verifica si llegaron datos del formulario
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $modelo = new ColaboradorModel();

            // datos personales
            $documento = trim($_POST["documento"]);
            $nombre = trim($_POST["nombre"]);
            $apellido = trim($_POST["apellido"]);
            $edad = $_POST["edad"];
            $tipo_sangre = $_POST["tipo_sangre"];
            $sexo = $_POST["sexo"];
            $nacionalidad = trim($_POST["nacionalidad"]);
            $ruta = trim($_POST["ruta"]);
            $departamento = trim($_POST["departamento"]);
            $estado_civil = $_POST["estado_civil"];
            $correo = trim($_POST["correo"]);
            $celular = trim($_POST["celular"]);

            // datos laborales
            $codigo_empleado = trim($_POST["codigo_empleado"]);
            $ocupacion = trim($_POST["ocupacion"]);
            $planilla = $_POST["planilla"];
            $tipo_empleado = $_POST["tipo_empleado"];
            $salario = $_POST["salario"];
            $fecha_inicio = $_POST["fecha_inicio"];
            $fecha_fin = $_POST["fecha_fin"];
            $activo = $_POST["activo"];
            $motivo_baja = trim($_POST["motivo_baja"]);

            // validaciones basicas
            if ($nombre == "" || $apellido == "" || $correo == "") {
                echo "Debe llenar los campos obligatorios";
                exit;
            }

            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                echo "El correo no es valido";
                exit;
            }

            if ($edad < 18) {
                echo "La edad debe ser mayor o igual a 18";
                exit;
            }

            if ($salario <= 0) {
                echo "El salario debe ser mayor a cero";
                exit;
            }

            // validacion sencilla para saber si esta activo o no
            if ($activo == "Si") {
                $fecha_fin = "";
                $motivo_baja = "";
            }

            if ($activo == "No") {
                if ($fecha_fin == "" || $motivo_baja == "") {
                    echo "Si el colaborador no esta activo debe poner fecha fin y motivo de baja";
                    exit;
                }
            }

            // limpiar algunas entradas para evitar caracteres raros
            $documento = htmlspecialchars($documento);
            $nombre = htmlspecialchars($nombre);
            $apellido = htmlspecialchars($apellido);
            $nacionalidad = htmlspecialchars($nacionalidad);
            $ruta = htmlspecialchars($ruta);
            $departamento = htmlspecialchars($departamento);
            $estado_civil = htmlspecialchars($estado_civil);
            $correo = htmlspecialchars($correo);
            $celular = htmlspecialchars($celular);
            $codigo_empleado = htmlspecialchars($codigo_empleado);
            $ocupacion = htmlspecialchars($ocupacion);
            $motivo_baja = htmlspecialchars($motivo_baja);

            // guardar datos personales del colaborador
            $datosColaborador = [
                "documento" => $documento,
                "nombre" => $nombre,
                "apellido" => $apellido,
                "edad" => $edad,
                "tipo_sangre" => $tipo_sangre,
                "sexo" => $sexo,
                "nacionalidad" => $nacionalidad,
                "ruta" => $ruta,
                "departamento" => $departamento,
                "estado_civil" => $estado_civil,
                "correo" => $correo,
                "celular" => $celular
            ];

            $guardado = $modelo->guardarColaborador($datosColaborador);

            if ($guardado) {

                // ultimo id del colaborador insertado
                $colaborador_id = $modelo->obtenerUltimoId();

                // se hace una firma digital sencilla con hash
                $textoFirma = $codigo_empleado . $ocupacion . $planilla . $tipo_empleado . $salario . $fecha_inicio;
                $firma_digital = hash("sha256", $textoFirma);

                if ($fecha_fin == "") {
                    $fecha_fin = null;
                }

                $datosPerfil = [
                    "colaborador_id" => $colaborador_id,
                    "codigo_empleado" => $codigo_empleado,
                    "ocupacion" => $ocupacion,
                    "planilla" => $planilla,
                    "tipo_empleado" => $tipo_empleado,
                    "salario" => $salario,
                    "fecha_inicio" => $fecha_inicio,
                    "fecha_fin" => $fecha_fin,
                    "activo" => $activo,
                    "motivo_baja" => $motivo_baja,
                    "firma_digital" => $firma_digital
                ];

                $modelo->guardarPerfilLaboral($datosPerfil);

                header("Location: index.php?accion=listar");
                exit;

            } else {
                echo "No se pudo guardar el colaborador";
            }
        }
    }

    public function guardarCargo()
    {
        // aqui se guarda un nuevo cargo para el colaborador
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $modelo = new ColaboradorModel();

            $colaborador_id = $_POST["colaborador_id"];
            $codigo_empleado = trim($_POST["codigo_empleado"]);
            $ocupacion = trim($_POST["ocupacion"]);
            $planilla = $_POST["planilla"];
            $tipo_empleado = $_POST["tipo_empleado"];
            $salario = $_POST["salario"];
            $fecha_inicio = $_POST["fecha_inicio"];

            // validaciones basicas del nuevo cargo
            if ($colaborador_id == "" || $codigo_empleado == "" || $ocupacion == "" || $salario == "" || $fecha_inicio == "") {
                echo "Debe llenar todos los datos del nuevo cargo";
                exit;
            }

            if ($salario <= 0) {
                echo "El salario debe ser mayor a cero";
                exit;
            }

            // limpiar datos para evitar caracteres estraños
            $codigo_empleado = htmlspecialchars($codigo_empleado);
            $ocupacion = htmlspecialchars($ocupacion);

            // primero se desactiva el cargo anterior
            $modelo->desactivarCargoAnterior($colaborador_id);

            // se genera firma digital para el nuevo cargo
            $textoFirma = $codigo_empleado . $ocupacion . $planilla . $tipo_empleado . $salario . $fecha_inicio;
            $firma_digital = hash("sha256", $textoFirma);

            // ahora se guarda el nuevo cargo como activo
            $datosNuevoCargo = [
                "colaborador_id" => $colaborador_id,
                "codigo_empleado" => $codigo_empleado,
                "ocupacion" => $ocupacion,
                "planilla" => $planilla,
                "tipo_empleado" => $tipo_empleado,
                "salario" => $salario,
                "fecha_inicio" => $fecha_inicio,
                "fecha_fin" => null,
                "activo" => "Si",
                "motivo_baja" => "",
                "firma_digital" => $firma_digital
            ];

            $guardado = $modelo->guardarPerfilLaboral($datosNuevoCargo);

            if ($guardado) {
                header("Location: index.php?accion=listar");
                exit;
            } else {
                echo "No se pudo guardar el nuevo cargo";
            }
        }
    }
}

?>