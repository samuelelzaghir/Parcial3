<?php

class mod_db
{
    private $conexion;

    public function __construct()
    {
        // datos de conexion a la base de datos
        $sql_host = "localhost";
        $sql_name = "Parcial3";
        $sql_user = "root";
        $sql_pass = "sAEm85,.";

        $dsn = "mysql:host=$sql_host;dbname=$sql_name;charset=utf8";

        try {
            $this->conexion = new PDO($dsn, $sql_user, $sql_pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexion: " . $e->getMessage();
            exit;
        }
    }

    // retorna la conexion para usarla en otros archivos
    public function getConexion()
    {
        return $this->conexion;
    }

    // cerrar conexion
    public function disconnect()
    {
        $this->conexion = null;
    }

    // insertar datos
    public function insertSeguro($tabla, $data)
    {
        $columnas = implode(", ", array_keys($data));
        $valores = ":" . implode(", :", array_keys($data));

        $sql = "INSERT INTO $tabla ($columnas) VALUES ($valores)";

        try {
            $stmt = $this->conexion->prepare($sql);

            foreach ($data as $campo => $valor) {
                $stmt->bindValue(":$campo", $valor);
            }

            $stmt->execute();
            return true;

        } catch (PDOException $e) {
            echo "Error al insertar: " . $e->getMessage();
            return false;
        }
    }

    // modificar datos de forma segura
    public function updateSeguro($tabla, $data, $condiciones)
    {
        $set = [];

        foreach ($data as $campo => $valor) {
            $set[] = "$campo = :$campo";
        }

        $setSQL = implode(", ", $set);

        $where = [];

        foreach ($condiciones as $campo => $valor) {
            $where[] = "$campo = :cond_$campo";
        }

        $whereSQL = implode(" AND ", $where);

        $sql = "UPDATE $tabla SET $setSQL WHERE $whereSQL";

        try {
            $stmt = $this->conexion->prepare($sql);

            foreach ($data as $campo => $valor) {
                $stmt->bindValue(":$campo", $valor);
            }

            foreach ($condiciones as $campo => $valor) {
                $stmt->bindValue(":cond_$campo", $valor);
            }

            return $stmt->execute();

        } catch (PDOException $e) {
            echo "Error al modificar: " . $e->getMessage();
            return false;
        }
    }

    // consultar varios registros y devolverlos como arreglo
    public function Arreglos($consulta)
    {
        try {
            $stmt = $this->conexion->query($consulta);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "Error en la consulta: " . $e->getMessage();
            return [];
        }
    }

    // consultar un solo registro
    public function object($consulta)
    {
        try {
            $stmt = $this->conexion->query($consulta);
            return $stmt->fetch(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            echo "Error en la consulta: " . $e->getMessage();
            return null;
        }
    }

    // ultimo id insertado
    public function insert_id()
    {
        return $this->conexion->lastInsertId();
    }
}
?>