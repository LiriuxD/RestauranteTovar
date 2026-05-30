<?php
$scripts = ['app'];

require __DIR__ . '/include/config/database.php';
require __DIR__ . '/include/funciones.php';

$db = conectarDB();

$query = "SELECT * FROM platos";
$resultado = mysqli_query($db, $query);

incluirTemplates('header');
?>

  <!-- HERO -->
  <section class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>Sabores que enaTovar</h1>
      <p>Descubre la mejor comida al estilo de Moravia.</p>
      <a href="#menu" class="button">Ver menú</a>
    </div>
  </section>

  <!-- SECCIÓN PLATOS -->
  <section class="menu container" id="menu">
    <h2>Nuestros Platos</h2>

  <div class="cards">

    <?php while ($plato = mysqli_fetch_assoc($resultado)): ?>

      <div class="card">

        <img src="<?= BASE_URL . $plato['imagen']; ?>" alt="<?= $plato['nombre']; ?>">

        <div class="card-body">
          <h3><?= htmlspecialchars($plato['nombre']); ?></h3>
          <p><?= htmlspecialchars($plato['descripcion']); ?></p>
          <span>$<?= number_format($plato['valor'], 0); ?></span>
        </div>

      </div>

    <?php endwhile; ?>

  </div>

  </section>
  <!-- GALERÍA -->
  <section class="galeria container" id="galeria">
    <h2>Galería</h2>

    <div class="grid-galeria">
      <img src="assets/imagenes/img/image6.svg" alt="plato1">
      <img src="assets/imagenes/img/pollo.jpeg" alt="plato1">
      <img src="assets/imagenes/img/image8.svg" alt="plato1">
      <img src="assets/imagenes/img/image9.svg" alt="plato1">
      <img src="assets/imagenes/img/image10.svg" alt="plato1">
      <img src="assets/imagenes/img/image11.svg" alt="plato1">
      <img src="assets/imagenes/img/sopa.jpg" alt="plato1">
      <img src="assets/imagenes/img/image13.svg" alt="plato1">
      <img src="assets/imagenes/img/image14.svg" alt="plato1">
      <img src="assets/imagenes/img/sopa2.jpg" alt="plato1">
      <img src="assets/imagenes/img/image16.svg" alt="plato1">
      <img src="assets/imagenes/img/image17.svg" alt="plato1">

    </div>
  </section>

<?php
include 'include/templates/footer.php'
?>

  
  