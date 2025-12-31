<?php 
require_once 'Conexion.php';

class Animal extends Conexion {
    private $conexion;

    public function __construct() {
        $this->conexion = parent::getConexion();
    }

    // LISTAR ANIMALES
    public function listar(): array {
        try {
            $sql = "
            SELECT 
                animal.idanimal,
                persona.nombres AS Rescatista,
                animal.nombre,
                animal.especie,
                animal.sexo,
                animal.descripcion,
                animal.estado
            FROM animal AS animal
            INNER JOIN persona AS persona
                ON animal.idpersona = persona.idpersona
            ORDER BY animal.idanimal DESC";

            $consulta = $this->conexion->prepare($sql);   
            $consulta->execute();
            return $consulta->fetchAll(PDO::FETCH_ASSOC);

        } catch(Exception $e) {
            return [];
        }
    }

    // REGISTRAR ANIMAL
    public function registrar($registro=[]): int {
        try {
            $sql = "
            INSERT INTO animal
            (idpersona, nombre, especie, edad, sexo, descripcion, estado, created)
            VALUES (?, ?, ?, ?, ?, ?, 'Disponible', NOW())
            ";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                $registro['idpersona'],
                $registro['nombre'],
                $registro['especie'],
                $registro['edad'],
                $registro['sexo'],
                $registro['descripcion']
            ]);

            return $this->conexion->lastInsertId();
        } catch(Exception $e) {
            return -1;
        }
    }

    // ELIMINAR ANIMAL
    public function eliminar($id): int {
        try {
            $sql = "DELETE FROM animal WHERE idanimal = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$id]);
            return $consulta->rowCount();
        } catch(Exception $e) {
            return -1;
        }
    }

    // ACTUALIZAR ANIMAL
    public function actualizar($registro=[]): int {
        try {
            $sql = "
            UPDATE animal SET
                idpersona  = ?, 
                nombre     = ?,
                especie    = ?,
                edad       = ?,
                sexo       = ?,
                descripcion= ?,
                estado     = ?,
                updated    = NOW()
            WHERE idanimal = ?
            ";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([
                $registro['idpersona'],
                $registro['nombre'],
                $registro['especie'],
                $registro['edad'],
                $registro['sexo'],
                $registro['descripcion'],
                $registro['estado'],
                $registro['idanimal']
            ]);
            return $consulta->rowCount();
        } catch(Exception $e) {
            return -1;
        }
    }

    // BUSCAR POR ID
    public function buscarPorId($id): array {
        try {
            $sql = "SELECT * FROM animal WHERE idanimal = ?";
            $consulta = $this->conexion->prepare($sql);   
            $consulta->execute([$id]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            die($e->getMessage());
        }
    }

    // BUSCAR POR ESPECIE
    public function buscarPorEspecie($especie) {
        try {
            $sql = "SELECT * FROM animal WHERE especie = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$especie]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            die($e->getMessage());
        }
    }

    // BUSCAR POR ESTADO
    public function buscarPorEstado($estado) {
        try {
            $sql = "SELECT * FROM animal WHERE estado = ?";
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$estado]);
            return $consulta->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            die($e->getMessage());
        }
    }
}
