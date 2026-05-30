<?php

// require 'app.php'

function incluirTemplates($nombre): void {
    // echo TEMPLATES_URL."$nombre.php";
    include __DIR__ . "/templates/$nombre.php";
}

define('BASE_URL', '/landipageRestaurante/');

function auth() {
    session_start();

    if (!isset($_SESSION['login'])) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit;
    }
}
