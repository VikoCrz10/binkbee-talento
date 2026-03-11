<?php
include 'data_services.php';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>BinkBe Talento</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <header>
        <div class="logo">
            <img src="img/BinkBee.png" alt="BinkBe Logo">
        </div>
        <nav class="menu">
            <a href="#">Producto</a>
            <a href="#">Planes</a>
            <a href="#">B-Card</a>
            <a href="#">Nosotros</a>
            <a href="#">Nuestro Talento</a>
        </nav>

        <div class="btn">
            <button class="Login">Iniciar Sesión</button>
            <button class="Register">REGÍSTRATE</button>
            <button class="Language">ENG</button>

        </div>
    </header>

    <section class="hero">

        <div class="hero-content">

            <h1>Encuentra al <span>talento ideal</span></h1>

            <p>
                Conecta con profesionales verificados en diseño,
                desarrollo y marketing para impulsar tu negocio.
            </p>
            

            <div class="hero-search">

                <input type="text" id="searchInput" placeholder="Buscar Talento...">
            </div>


            <div class="filters">
            <button data-filter="Todos">Todos</button>
            <button data-filter="Diseño">Diseño</button>
            <button data-filter="Desarrollo">Desarrollo</button>
            <button data-filter="Marketing">Marketing</button>
        </div>

        </div>

    </section>

  

    <section class="grid" id="servicesGrid">

        <?php foreach ($services as $service): ?>

            <article class="card" data-name="<?= strtolower($service['nombre']) ?>"
                data-category="<?= $service['especialidad'] ?>">

                <img class="profile" src="<?= $service['imagen_url'] ?>">

                <h3><?= $service['nombre'] ?></h3>

                <p class="category"><?= $service['especialidad'] ?></p>

                <p class="rating">⭐ <?= $service['rating'] ?></p>

                <span class="<?= $service['disponible'] ? 'available' : 'busy' ?>">
                    <?= $service['disponible'] ? 'Disponible' : 'Ocupado' ?>
                </span>

                <button class="favorite" data-id="<?= $service['id'] ?>">❤</button>

            </article>

        <?php endforeach; ?>

    </section>

    <script src="js/app.js"></script>

</body>

</html>