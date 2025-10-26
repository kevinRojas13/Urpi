<?php

require_once "../../config/app.php";
require_once "../views/inc/session_start.php";
require_once "../../autoload.php";

use app\controllers\creditosController;

if(!isset($_POST['modulo_credito'])){
    session_destroy();
    header("Location: ".APP_URL."login/");
    exit();
}

$ins = new creditosController();

if($_POST['modulo_credito'] === "crear"){
    header('Content-Type: application/json; charset=utf-8');
    echo $ins->crearCreditoControlador();
    exit();
}

if($_POST['modulo_credito'] === "verCronograma"){
    $credito_id = $_POST['credito_id'] ?? 0;
    $cronograma = $ins->verCronogramaControlador($credito_id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($cronograma);
    exit();
}

// Si llega aquí, desconectar sesión
session_destroy();
header("Location: ".APP_URL."login/");
exit();