<?php
require_once 'models/Persona.php';
$persona = new Persona();
$mensaje = '';

// Verificar que llega el idpersona
if (!isset($_GET['idpersona'])) {
    die("ID del rescatista no especificado.");
}

$idpersona = $_GET['idpersona'];

// Obtener datos actuales del rescatista
$rescatista = $persona->buscarPorId($idpersona);
if (!$rescatista) {
    die("Rescatista no encontrado.");
}
$rescatista = $rescatista[0]; // traer primer registro

// Procesar formulario de actualización
if (isset($_POST['actualizar'])) {
    $datos = [
        'idpersona' => $idpersona,
        'nombres'   => $_POST['nombres'],
        'apellidos' => $_POST['apellidos'],
        'correo'    => $_POST['correo'],
        'telefono'  => $_POST['telefono']
    ];

    $filas = $persona->actualizar($datos);
    if ($filas > 0) {
        $mensaje = "Rescatista actualizado correctamente.";
        // Refrescar datos
        $rescatista = $persona->buscarPorId($idpersona)[0];
    } else {
        $mensaje = "No se realizaron cambios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Rescatista</title>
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
    <h1>Editar Rescatista</h1>

    <?php if ($mensaje): ?>
        <div class="alert alert-info"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="nombres">Nombres:</label>
            <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo htmlspecialchars($rescatista['nombres']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="apellidos">Apellidos:</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($rescatista['apellidos']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="correo">Correo:</label>
            <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($rescatista['correo']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="telefono">Teléfono:</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($rescatista['telefono']); ?>">
        </div>
        <button type="submit" name="actualizar">Actualizar Rescatista</button>
    </form>
</div>

</body>
</html>
