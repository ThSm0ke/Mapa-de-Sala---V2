<?php
session_start();
 
// REMOVE TODAS AS SESSÕES
session_unset();
session_destroy();
 
// REMOVE COOKIE SE EXISTIR
setcookie(
    "lembrar_email",
    "",
    time() - 3600,
    "/"
);
 
// REDIRECIONA
header("Location: index.php?msg=Logout realizado&tipo=sucesso");
exit;
?>