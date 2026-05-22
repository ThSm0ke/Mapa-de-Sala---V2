<?php

$conexao = new mysqli(
    "localhost",
    "root",
    "1234",
    "mapa_de_sala"
);

if ($conexao->connect_error) {

    die("Erro conexão: " . $conexao->connect_error);
}

/* =========================================
   UTF8
========================================= */

$conexao->set_charset("utf8mb4");

$conexao->query("
SET NAMES utf8mb4
COLLATE utf8mb4_general_ci
");