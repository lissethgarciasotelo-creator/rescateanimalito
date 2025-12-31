<?php

require_once '../models/Persona.php';

$persona = new Persona();

// Respuesta en formato JSON
header("Content-Type: application/json; charset=utf-8");

if (isset($_POST['operacion'])) {

    switch ($_POST['operacion']) {

        // LISTAR PERSONAS
        case 'listar':
            echo json_encode($persona->listar());
            break;

        // REGISTRAR PERSONA
        case 'registrar':
            $datos = [
                'nombres'   => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'correo'    => $_POST['correo'],
                'telefono'  => $_POST['telefono'],
            ];
            $id = $persona->registrar($datos);
            echo json_encode(["idpersona" => $id]);
            break;

        // ACTUALIZAR PERSONA
        case 'actualizar':
            $datos = [
                'idpersona' => $_POST['idpersona'],
                'nombres'   => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'correo'    => $_POST['correo'],
                'telefono'  => $_POST['telefono'],
            ];
            $filas = $persona->actualizar($datos);
            echo json_encode(["filas" => $filas]);
            break;

        // ELIMINAR PERSONA
        case 'eliminar':
            echo json_encode([
                "filas" => $persona->eliminar($_POST['idpersona'])
            ]);
            break;

        // BUSCAR POR ID
        case 'buscarPorId':
            echo json_encode(
                $persona->buscarPorId($_POST['idpersona'])
            );
            break;

        // BUSCAR POR CORREO
        case 'buscarPorCorreo':
            echo json_encode(
                $persona->buscarPorCorreo($_POST['correo'])
            );
            break;
    }
}
