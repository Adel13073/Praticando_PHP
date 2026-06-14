<?php
require_once __DIR__ . '/controllers/ExerciciosController.php';

$controller = new exercicioscontroller();
$controller->processar();

$resultados = $controller->resultados;

require __DIR__ . '/views/exercicios.php';