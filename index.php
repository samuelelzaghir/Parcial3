<?php

// archivo principal del sistema
// aqui se maneja que pantalla se va a mostrar

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'formulario';

if ($accion == 'guardar') {
    require_once "controllers/ColaboradorController.php";
    $controlador = new ColaboradorController();
    $controlador->guardar();
}
else if ($accion == 'listar') {
    require_once "views/listar_colaboradores.php";
}
else if ($accion == 'activos') {
    require_once "views/colaboradores_activos.php";
}
else if ($accion == 'nuevoCargo') {
    require_once "views/nuevo_cargo.php";
}
else if ($accion == 'guardarCargo') {
    require_once "controllers/ColaboradorController.php";
    $controlador = new ColaboradorController();
    $controlador->guardarCargo();
}
else {
    require_once "views/formulario_colaborador.php";
}

?>