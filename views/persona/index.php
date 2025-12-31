<?php
require_once 'models/Persona.php';
$persona = new Persona();

// Procesar eliminación si llega idpersona por GET
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $filas = $persona->eliminar($id);
    $mensaje = ($filas > 0) ? "Rescatista eliminado correctamente." : "No se pudo eliminar.";
}

// Listar todos los rescatistas
$personas = $persona->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Rescatistas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Arial', sans-serif; background-color: #f6e7c1; color: #5a3d1c; }
h1 { color: #835608; text-align: center; margin: 30px 0; }
table { background-color: #fffaf0; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
th, td { text-align: center; vertical-align: middle; }
a.btn { margin: 2px; }
.alert { margin: 20px auto; max-width: 800px; }
</style>
</head>
<body>

<div class="container my-5">
    <h1>Lista de Rescatistas</h1>

    <?php if (isset($mensaje)): ?>
        <div class="alert alert-info"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <a href="crear.php" class="btn btn-success mb-3">Agregar Nuevo Rescatista</a>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personas as $p): ?>
            <tr>
                <td><?php echo $p['idpersona']; ?></td>
                <td><?php echo htmlspecialchars($p['nombres']); ?></td>
                <td><?php echo htmlspecialchars($p['apellidos']); ?></td>
                <td><?php echo htmlspecialchars($p['correo']); ?></td>
                <td><?php echo htmlspecialchars($p['telefono']); ?></td>
                <td>
                    <a href="editar.php?idpersona=<?php echo $p['idpersona']; ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="index.php?eliminar=<?php echo $p['idpersona']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Desea eliminar este rescatista?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($personas) === 0): ?>
            <tr>
                <td colspan="6">No hay rescatistas registrados.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
