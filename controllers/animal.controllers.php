<?php

require_once '../models/Animal.php';

$animal = new Animal();

// Respuesta en JSON
header("Content-Type: application/json; charset=utf-8");

if (isset($_POST['operacion'])) {

    switch ($_POST['operacion']) {

        // LISTAR ANIMALES (para catálogo)
        case 'listar':
            echo json_encode($animal->listar());
            break;

        // REGISTRAR ANIMAL RESCATADO
        case 'registrar':
            $datos = [
                'nombre'        => $_POST['nombre'],
                'especie'       => $_POST['especie'],
                'edad'          => $_POST['edad'],
                'sexo'          => $_POST['sexo'],
                'descripcion'   => $_POST['descripcion'],
                'estado'        => 'Disponible'
            ];
            $id = $animal->registrar($datos);
            echo json_encode(["idanimal" => $id]);
            break;

        // BUSCAR POR ID
        case 'buscarPorId':
            echo json_encode($animal->buscarPorId($_POST['idanimal']));
            break;

        // BUSCAR POR ESPECIE
        case 'buscarPorEspecie':
            echo json_encode($animal->buscarPorEspecie($_POST['especie']));
            break;

        // ELIMINAR ANIMAL
        case 'eliminar':
            echo json_encode([
                "filas" => $animal->eliminar($_POST['idanimal'])
            ]);
            break;
    }
}



