<?php
require_once 'models/Animal.php';
$animal = new Animal();
$lista_animales = $animal->listar(); // Trae todos los animales activos
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patitas de Amor - Catálogo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<style>
    body { font-family: 'Arial', sans-serif; background-color: #f6e7c1; color: #5a3d1c; }
    h1, h2 { color: #835608; }
    .card { border-radius: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); margin-bottom: 2rem; background-color: #fffaf0; }
    .card img { border-top-left-radius: 20px; border-top-right-radius: 20px; }
    .btn-primary { background-color: #cc8e23; border: none; border-radius: 25px; padding: 8px 20px; font-weight: 600; }
    .btn-primary:hover { background-color: #d8709f; transform: scale(1.05); }
</style>
</head>
<body>

<div class="container my-4">
    <div class="text-center mb-4">
        <h1>Catálogo de Mascotas</h1>
        <p>Amigos fieles de nuestro rescate animalitos</p>
    </div>

    <div class="row justify-content-center">
        <?php foreach($lista_animales as $animal_item): ?>
        <div class="col-md-4 col-lg-3">
            <div class="card">
                <?php if(!empty($animal_item['foto'])): ?>
                    <!-- Mostramos la imagen guardada en /images -->
                    <img src="images/<?php echo $animal_item['foto']; ?>" class="card-img-top img-fluid" alt="<?php echo $animal_item['nombre']; ?>">
                <?php else: ?>
                    <!-- Si no hay imagen, mostramos default -->
                    <img src="images/default.png" class="card-img-top img-fluid" alt="Sin imagen">
                <?php endif; ?>
                <div class="card-body text-center">
                    <h5 class="card-title"><?php echo $animal_item['nombre']; ?></h5>
                    <p class="card-text"><?php echo $animal_item['especie']; ?> | <?php echo $animal_item['sexo']; ?></p>
                    <p class="card-text"><?php echo $animal_item['condicion']; ?></p>
                    <!-- Botón de adoptar (opcional) -->
                    <a href="adoptar.php?idanimal=<?php echo $animal_item['idanimal']; ?>" class="btn btn-primary">Adoptar</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
