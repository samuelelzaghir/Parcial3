<?php

require_once "clases/myConexionPDO.php";

class ColaboradorModel
{
    private $db;

    public function __construct()
    {
        // conexion con la base de datos
        $this->db = new mod_db();
    }

    public function guardarColaborador($datos)
    {
        // guarda los datos personales del colaborador
        return $this->db->insertSeguro("colaboradores", $datos);
    }

    public function obtenerUltimoId()
    {
        // obtiene el ultimo id registrado
        return $this->db->insert_id();
    }

    public function guardarPerfilLaboral($datos)
    {
        // guarda el perfil laboral del colaborador
        return $this->db->insertSeguro("perfiles_laborales", $datos);
    }

    public function desactivarCargoAnterior($colaborador_id)
    {
        // desactiva el cargo que estaba activo antes
        $datosActualizar = [
            "activo" => "No",
            "fecha_fin" => date("Y-m-d"),
            "motivo_baja" => "Cambio de cargo"
        ];

        $condiciones = [
            "colaborador_id" => $colaborador_id,
            "activo" => "Si"
        ];

        return $this->db->updateSeguro("perfiles_laborales", $datosActualizar, $condiciones);
    }
}

?>