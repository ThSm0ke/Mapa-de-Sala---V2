<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: /mapa_de_sala/index.php?login=obrigatorio");
    exit;
}
?>