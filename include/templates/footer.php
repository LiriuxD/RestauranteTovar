<!-- FOOTER -->
  <footer class="container footer">
    <div class="container footer-content">

      <div>
        <h3>Donde Tovar</h3>
        <p>Comida casera con sabor auténtico.</p>
      </div>

      <div>
        <h4>Enlaces</h4>
        <a href="index.php">Inicio</a>
        <a href="index.php#menu">Menú</a>
        <a href="index.php#galeria">Galeria</a>
        <a href="contacto.php">Contacto</a>
      </div>

      <div>
        <h4>Contacto</h4>
        <p>📍 Moravia, Colombia</p>
        <p>📞 +57 305 413 2195</p>
      </div>

    </div>

    <div class="footer-bottom">
      <p>© <?php echo date('Y')?> Donde Tovar - Todos los derechos reservados</p>
    </div>
  </footer>

  <?php if(isset($scripts) && is_array($scripts)): ?>
    <?php foreach($scripts as $script): ?>
        <script src="<?php echo BASE_URL . "assets/js/$script.js"; ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>

