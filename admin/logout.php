<?php
session_start();
$_SESSION = [];
session_destroy();

header("Location: login.php");


// Modificamos el header, agregamos en el ultimo enlace de nav
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<?php if (!empty($_SESSION['login'])): ?>

<!-- 🔐 Usuario logueado -->
<span class="nav-user">👤 <?= $_SESSION['usuario']; ?></span>

<a href="<?= BASE_URL; ?>admin/logout.php" class="btn-salir">
🚪 Salir
</a>

<?php else: ?>

<!-- 🔓 Usuario no logueado -->
<a href="<?= BASE_URL; ?>admin/login.php">
Iniciar sesión
</a>

<?php endif; ?>
