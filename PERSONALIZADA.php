<?php
// Capa de Procesos: Lógica para obtener datos del servicio
$nombre = "GOKU";
// Usamos una API pública de prueba (7-Timer) que no requiere registro para esta práctica inicial
$apiUrl = "https://dragonball-api.com/api/characters";

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

$personaje = $data['items'][0];

/*
echo "<pre>";
print_r($data);
echo "</pre>";
exit;
*/

// Capa de Acceso: Presentación de los datos al usuario
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="">
    <title>DRAGON BALL || API</title>
</head>

<body>

    <header>
        <nav class="navbar">
          <div class="container-fluid d-flex align-items-center">
              <span class="navbar-brand text-black">
                <img src="imagenes\image.png"
                alt="Imagen no encontrada"
                width="200"
                height="90"
                class="me-2">
                <b>Dragon Ball API</b>
              </span>
          </div>
        </nav>
    </header>

    <main>

        <div class="card mb-3 mx-auto" style="max-width: 500px;">
            <div class="row g-0"> 
                <div class="col-md-4" style="display: flex; align-items: center;">
                    <img src="<?= $personaje['image'] ?>" class="img-fluid rounded-start">
                </div>
                <div class="col-md-8">
                    <div class="card-body text-center">
                        <h1 class="card-title mb-5"><strong> <?php echo $nombre; ?></strong></h1>
                        <p><strong>Ki:</strong> <?= $personaje['ki'] ?></p>
                        <p><strong>Ki Máximo:</strong> <?= $personaje['maxKi'] ?></p>
                        <p><strong>Raza:</strong> <?= $personaje['race'] ?></p>
                        <p><strong>Género:</strong> <?= $personaje['gender'] ?></p>
                    </div>
                </div>
            </div>
        </div>
       
    </main>

    <footer>   
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>