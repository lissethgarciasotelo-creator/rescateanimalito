<?php
require_once 'models/Persona.php';
$persona = new Persona();

// Inicializamos variable de búsqueda
$criterio = '';
$resultados = [];

if (isset($_GET['buscar']) && !empty(trim($_GET['buscar']))) {
    $criterio = trim($_GET['buscar']);
    
    // Intentaremos buscar por nombre, apellido o correo
    $resultados = $persona->buscarPorCorreo($criterio); // Buscar por correo
    if (empty($resultados)) {
        // Buscar por nombre o apellido
        $lista_completa = $persona->listar();
        foreach($lista_completa as $p) {
            if (stripos($p['nombres'], $criterio) !== false || stripos($p['apellidos'], $criterio) !== false) {
                $resultados[] = $p;
            }
        }
    }
} else {
    // Si no hay búsqueda, mostramos todos
    $resultados = $persona->listar();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buscar Rescatistas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Arial', sans-serif; background-color: #f6e7c1; color: #5a3d1c; }
h1 { color: #835608; margin-bottom: 30px; }
table { background-color: #fffaf0; border-radius: 15px; }
th, td { padding: 12px; text-align: center; }
th { background-color: #cc8e23; color: #fff; }
</style>
</head>
<body>

<div class="container my-5">
    <div class="text-center mb-4">
        <h1>Buscar Rescatistas</h1>
    </div>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Ingresa nombre, apellido o correo" value="<?php echo htmlspecialchars($criterio); ?>">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($resultados)): ?>
                    <?php foreach($resultados as $rescatista): ?>
                    <tr>
                        <td><?php echo $rescatista['idpersona']; ?></td>
                        <td><?php echo $rescatista['nombres']; ?></td>
                        <td><?php echo $rescatista['apellidos']; ?></td>
                        <td><?php echo $rescatista['correo']; ?></td>
                        <td><?php echo $rescatista['telefono']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No se encontraron resultados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
