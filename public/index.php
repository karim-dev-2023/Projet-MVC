<?php
session_start();

$controller = $_GET['controller'] ?? 'User';
$action     = $_GET['action'] ?? 'connexion';

$controllerFile = __DIR__ . '/../app/Controller/' . $controller . 'Controller.php';

if (!file_exists($controllerFile)) {
    die("Controller introuvable");
}

require_once $controllerFile;

$className = $controller . 'Controller';
$instance = new $className();

if (!method_exists($instance, $action)) {
    die("Méthode introuvable");
}

$instance->$action();
