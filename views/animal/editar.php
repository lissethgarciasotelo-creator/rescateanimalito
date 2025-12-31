<?php
// edicion.php
if (!isset($_GET['idanimal'])) {
    die("Debe especificar el ID del animal.");
}
$idanimal = $_GET['idanimal'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Animal - Patitas de Amor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Editar Animal</h2>

    <form id="formEditar" class="row g-3">
        <input type="hidden" id="idanimal" value="<?php echo $idanimal; ?>">

        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="col-md-6">
            <label for="especie" class="form-label">Especie</label>
            <input type="text" class="form-control" id="especie" name="especie" required>
        </div>
        <div class="col-md-6">
            <label for="sexo" class="form-label">Sexo</label>
            <input type="text" class="form-control" id="sexo" name="sexo">
        </div>
        <div class="col-md-6">
            <label for="condicion" class="form-label">Condición</label>
            <input type="text" class="form-control" id="condicion" name="condicion">
        </div>
        <div class="col-md-6">
            <label for="fecharescate" class="form-label">Fecha de Rescate</label>
            <input type="date" class="form-control" id="fecharescate" name="fecharescate">
        </div>
        <div class="col-md-6">
            <label for="lugar" class="form-label">Lugar</label>
            <input type="text" class="form-control" id="lugar" name="lugar">
        </div>
        <div class="col-12">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
        </div>
        <div class="col-12 text-end">
            <button type="button" id="btnActualizar" class="btn btn-primary">Actualizar</button>
        </div>
    </form>

    <div id="mensaje" class="mt-3"></div>
</div>

<script>
const idanimal = document.getElementById('idanimal').value;

// Cargar datos existentes del animal
fetch('../controllers/animal.controllers.php', {
    method: 'POST',
    body: new URLSearchParams({
        operacion: 'buscarPorId',
        idanimal: idanimal
    })
})
.then(response => response.json())
.then(data => {
    if(data.length > 0){
        const animal = data[0];
        document.getElementById('nombre').value = animal.nombre;
        document.getElementById('especie').value = animal.especie;
        document.getElementById('sexo').value = animal.sexo;
        document.getElementById('condicion').value = animal.condicion;
        document.getElementById('fecharescate').value = animal.fecharescate;
        document.getElementById('lugar').value = animal.lugar;
        document.getElementById('observaciones').value = animal.observaciones;
    } else {
        document.getElementById('mensaje').innerHTML = '<div class="alert alert-warning">Animal no encontrado.</div>';
    }
});

// Actualizar datos
document.getElementById('btnActualizar').addEventListener('click', () => {
    const formData = new FormData();
    formData.append('operacion', 'actualizar');
    formData.append('idanimal', idanimal);
    formData.append('nombre', document.getElementById('nombre').value);
    formData.append('especie', document.getElementById('especie').value);
    formData.append('sexo', document.getElementById('sexo').value);
    formData.append('condicion', document.getElementById('condicion').value);
    formData.append('fecharescate', document.getElementById('fecharescate').value);
    formData.append('lugar', document.getElementById('lugar').value);
    formData.append('observaciones', document.getElementById('observaciones').value);

    fetch('../controllers/animal.controllers.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.filas > 0){
            document.getElementById('mensaje').innerHTML = '<div class="alert alert-success">Animal actualizado correctamente.</div>';
        } else {
            document.getElementById('mensaje').innerHTML = '<div class="alert alert-warning">No se realizaron cambios.</div>';
        }
    })
    .catch(error => {
        document.getElementById('mensaje').innerHTML = '<div class="alert alert-danger">Error al actualizar.</div>';
        console.error('Error:', error);
    });
});
</script>

</body>
</html>
