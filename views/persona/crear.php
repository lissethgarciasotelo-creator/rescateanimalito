<?php
require_once 'models/Persona.php';
$persona = new Persona();
$mensaje = '';

// Procesar el formulario
if (isset($_POST['registrar'])) {
    $datos = [
        'nombres'   => $_POST['nombres'],
        'apellidos' => $_POST['apellidos'],
        'correo'    => $_POST['correo'],
        'telefono'  => $_POST['telefono']
    ];

    $id = $persona->registrar($datos);
    if ($id > 0) {
        $mensaje = "Rescatista registrado correctamente con ID: $id";
    } else {
        $mensaje = "Error al registrar el rescatista.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Rescatista</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Arial', sans-serif; background-color: #f6e7c1; color: #5a3d1c; }
h1 { color: #835608; margin-bottom: 30px; text-align: center; }
form { background-color: #fffaf0; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
label { font-weight: bold; }
button { background-color: #cc8e23; border: none; border-radius: 25px; padding: 10px 25px; font-weight: bold; color: white; }
button:hover { background-color: #d8709f; }
.alert { margin-top: 20px; }
</style>
</head>
<body>

<div class="container my-5">
    <h1>Registrar Nuevo Rescatista</h1>

    <?php if ($mensaje): ?>
        <div class="alert alert-info"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="nombres">Nombres:</label>
            <input type="text" class="form-control" id="nombres" name="nombres" required>
        </div>
        <div class="mb-3">
            <label for="apellidos">Apellidos:</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
        </div>
        <div class="mb-3">
            <label for="correo">Correo:</label>
            <input type="email" class="form-control" id="correo" name="correo" required>
        </div>
        <div class="mb-3">
            <label for="telefono">Teléfono:</label>
            <input type="text" class="form-control" id="telefono" name="telefono">
        </div>
        <button type="submit" name="registrar">Registrar Rescatista</button>
    </form>
</div>

</body>
</html>
