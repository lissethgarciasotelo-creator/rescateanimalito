<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Animal - Patitas de Amor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Registrar Nuevo Animal</h2>

    <form action="../controllers/animal.controllers.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="operacion" value="registrar">

        <div class="mb-3">
            <label for="idpersona" class="form-label">ID del Rescatista</label>
            <input type="number" class="form-control" id="idpersona" name="idpersona" required>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Animal</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>

        <div class="mb-3">
            <label for="especie" class="form-label">Especie</label>
            <input type="text" class="form-control" id="especie" name="especie" required>
        </div>

        <div class="mb-3">
            <label for="sexo" class="form-label">Sexo</label>
            <select class="form-select" id="sexo" name="sexo" required>
                <option value="">Seleccione</option>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="condicion" class="form-label">Condición</label>
            <input type="text" class="form-control" id="condicion" name="condicion" required>
        </div>

        <div class="mb-3">
            <label for="fecharescate" class="form-label">Fecha de Rescate</label>
            <input type="date" class="form-control" id="fecharescate" name="fecharescate" required>
        </div>

        <div class="mb-3">
            <label for="lugar" class="form-label">Lugar de Rescate</label>
            <input type="text" class="form-control" id="lugar" name="lugar" required>
        </div>

        <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto del Animal (opcional)</label>
            <input type="file" class="form-control" id="foto" name="foto">
        </div>

        <button type="submit" class="btn btn-primary">Registrar Animal</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

