<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Animal - Patitas de Amor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Buscar Animal</h2>

    <!-- FORMULARIO DE BÚSQUEDA -->
    <form id="formBuscar" class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="idanimal" class="form-label">Buscar por ID</label>
            <input type="number" class="form-control" id="idanimal" name="idanimal" placeholder="ID del animal">
        </div>
        <div class="col-md-6">
            <label for="especie" class="form-label">Buscar por Especie</label>
            <input type="text" class="form-control" id="especie" name="especie" placeholder="Gato, Perro, etc.">
        </div>
        <div class="col-12 text-end">
            <button type="button" id="btnBuscar" class="btn btn-primary">Buscar</button>
        </div>
    </form>

    <!-- RESULTADOS -->
    <div id="resultados"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('btnBuscar').addEventListener('click', function() {
    const idanimal = document.getElementById('idanimal').value;
    const especie = document.getElementById('especie').value;

    let formData = new FormData();
    
    if(idanimal) {
        formData.append('operacion', 'buscarPorId');
        formData.append('idanimal', idanimal);
    } else if(especie) {
        formData.append('operacion', 'buscarPorEspecie');
        formData.append('especie', especie);
    } else {
        alert("Ingrese ID o especie para buscar");
        return;
    }

    fetch('../controllers/animal.controllers.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        let html = '';

        if(data.length > 0){
            html += '<table class="table table-bordered">';
            html += '<thead><tr><th>ID</th><th>Rescatista</th><th>Nombre</th><th>Especie</th><th>Sexo</th><th>Condición</th><th>Fecha Rescate</th><th>Lugar</th><th>Observaciones</th></tr></thead>';
            html += '<tbody>';
            data.forEach(animal => {
                html += `<tr>
                    <td>${animal.idanimal}</td>
                    <td>${animal.Rescatista}</td>
                    <td>${animal.nombre}</td>
                    <td>${animal.especie}</td>
                    <td>${animal.sexo}</td>
                    <td>${animal.condicion}</td>
                    <td>${animal.fecharescate}</td>
                    <td>${animal.lugar}</td>
                    <td>${animal.observaciones}</td>
                </tr>`;
            });
            html += '</tbody></table>';
        } else {
            html = '<div class="alert alert-warning">No se encontraron resultados.</div>';
        }

        document.getElementById('resultados').innerHTML = html;
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('resultados').innerHTML = '<div class="alert alert-danger">Error al buscar animales</div>';
    });
});
</script>
</body>
</html>
