<?php
 
include("assets/config/conexao.php");
 
/* =========================================
   RECEBER DADOS
========================================= */
 
$nome = trim($_POST['usuNome']);
 
$email = trim($_POST['usuEmail']);
 
$senha = password_hash(
    $_POST['usuSenha'],
    PASSWORD_DEFAULT
);
 
/* =========================================
   VERIFICAR EMAIL
========================================= */
 
$sqlVerifica = "
SELECT usuCodigo
FROM usuarios
WHERE usuEmail = ?
";
 
$stmtVerifica = $conexao->prepare($sqlVerifica);
 
$stmtVerifica->bind_param(
    "s",
    $email
);
 
$stmtVerifica->execute();
 
$resultVerifica = $stmtVerifica->get_result();
 
/* =========================================
   EMAIL JÁ EXISTE
========================================= */
 
if ($resultVerifica->num_rows > 0) {
 
    header(
        "Location: index.php?tipo=erro&msg=E-mail já cadastrado"
    );
 
    exit;
}
 
/* =========================================
   CADASTRAR USUÁRIO
========================================= */
 
$sql = "
INSERT INTO usuarios
(
    usuNome,
    usuEmail,
    usuSenha,
    usuNivel,
    usuStatus
)
 
VALUES
(
    ?, ?, ?, 'Usuario', 'Ativo'
)
";
 
$stmt = $conexao->prepare($sql);
 
$stmt->bind_param(
    "sss",
    $nome,
    $email,
    $senha
);
 
$stmt->execute();
 
/* =========================================
   REDIRECIONAR
========================================= */
 
header(
    "Location: index.php?tipo=sucesso&msg=Conta criada com sucesso"
);
 
exit;
 
?>