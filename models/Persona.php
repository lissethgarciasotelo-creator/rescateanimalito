<?php
require_once 'Conexion.php';

class Persona extends Conexion {
    private $conexion;

    public function __construct() {
        $this->conexion = parent::getConexion();
    }

    // LISTAR PERSONAS
    public function listar(): array {
        try {
            $sql = "SELECT * FROM persona ORDER BY idpersona DESC";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }

    // REGISTRAR PERSONA
    public function registrar($datos=[]): int {
        try {
            $sql = "
            INSERT INTO persona (nombres, apellidos, correo, telefono, created)
            VALUES (?, ?, ?, ?, NOW())
            ";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                $datos['nombres'],
                $datos['apellidos'],
                $datos['correo'],
                $datos['telefono']
            ]);
            return $this->conexion->lastInsertId();
        } catch(Exception $e) {
            return -1;
        }
    }

    // ACTUALIZAR PERSONA
    public function actualizar($datos=[]): int {
        try {
            $sql = "
            UPDATE persona SET
                nombres  = ?,
                apellidos= ?,
                correo   = ?,
                telefono = ?,
                updated  = NOW()
            WHERE idpersona = ?
            ";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                $datos['nombres'],
                $datos['apellidos'],
                $datos['correo'],
                $datos['telefono'],
                $datos['idpersona']
            ]);
            return $consulta->rowCount();
        } catch(Exception $e) {
            return -1;
        }
    }

    // ELIMINAR PERSONA
    public function eliminar($id): int {
        try {
            $sql = "DELETE FROM persona WHERE idpersona = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$id]);
            return $consulta->rowCount();
        } catch(Exception $e) {
            return -1;
        }
    }

    // BUSCAR POR ID
    public function buscarPorId($id): array {
        try {
            $sql = "SELECT * FROM persona WHERE idpersona = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$id]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            die($e->getMessage());
        }
    }

    // BUSCAR POR CORREO
    public function buscarPorCorreo($correo): array {
        try {
            $sql = "SELECT * FROM persona WHERE correo = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$correo]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            die($e->getMessage());
        }
    }
}
