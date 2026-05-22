<?php
session_start();

/* LIMPAR SESSÃO ANTIGA */
session_unset();
session_destroy();

session_start();

require_once __DIR__ . '/assets/config/conexao.php';

/* =========================================
   RECEBER DADOS
========================================= */

$email = trim($_POST['email'] ?? '');

$senha = trim($_POST['senha'] ?? '');

/* =========================================
   VALIDAR CAMPOS
========================================= */

if (empty($email) || empty($senha)) {

    header(
        'Location: index.php?tipo=erro&msg=' .
        urlencode('Preencha todos os campos.')
    );

    exit;
}

/* =========================================
   BUSCAR ADMINISTRADOR
========================================= */

$sqlAdmin = "
SELECT *

FROM administrador

WHERE admEmail = ?

LIMIT 1
";

$stmtAdmin = $conexao->prepare($sqlAdmin);

if (!$stmtAdmin) {

    die("Erro SQL ADMIN: " . $conexao->error);
}

$stmtAdmin->bind_param("s", $email);

$stmtAdmin->execute();

$resultAdmin = $stmtAdmin->get_result();

$admin = $resultAdmin->fetch_assoc();

/* =========================================
   LOGIN ADMINISTRADOR
========================================= */

if($admin && password_verify($senha, $admin['admSenha'])) {

    if (password_verify($senha, $admin['admSenha'])) {

    /* ATUALIZA ÚLTIMO LOGIN ADMIN */

$sqlUpdate = "
UPDATE administrador
SET admUltimoLogin = NOW()
WHERE admCodigo = ?
";

$stmtUpdate = $conexao->prepare($sqlUpdate);

$stmtUpdate->bind_param(
    "i",
    $admin['admCodigo']
);

$stmtUpdate->execute();

        $_SESSION['usuario_id'] = $admin['admCodigo'];

        $_SESSION['usuario_nome'] = $admin['admNome'];

        $_SESSION['usuario_email'] = $admin['admEmail'];

        $_SESSION['usuario_nivel'] = $admin['admNivel'] ?? 'Administrador';

        $_SESSION['tipo_login'] = 'administrador';

        header(
            'Location: html/dashboard.php?active=dashboard'
        );

        exit;

    } 
}

/* =========================================
   BUSCAR USUÁRIO
========================================= */

$sqlUsuario = "
SELECT *

FROM usuarios

WHERE usuEmail = ?

LIMIT 1
";

$stmtUsuario = $conexao->prepare($sqlUsuario);

if (!$stmtUsuario) {

    die("Erro SQL USUARIO: " . $conexao->error);
}

$stmtUsuario->bind_param("s", $email);

$stmtUsuario->execute();

$resultUsuario = $stmtUsuario->get_result();

$usuario = $resultUsuario->fetch_assoc();

/* =========================================
   LOGIN USUÁRIO
========================================= */

if ($usuario) {

    /* STATUS */

    if ($usuario['usuStatus'] != 'Ativo') {

        header(
            'Location: index.php?tipo=erro&msg=' .
            urlencode('Usuário inativo.')
        );

        exit;
    }

    /* SENHA */

    if (password_verify($senha, $usuario['usuSenha'])) {

    /* ATUALIZA ÚLTIMO LOGIN USUÁRIO */

$sqlUpdate = "
UPDATE usuarios
SET usuUltimoLogin = NOW()
WHERE usuCodigo = ?
";

$stmtUpdate = $conexao->prepare($sqlUpdate);

$stmtUpdate->bind_param(
    "i",
    $usuario['usuCodigo']
);

$stmtUpdate->execute();

        $_SESSION['usuario_id'] = $usuario['usuCodigo'];

        $_SESSION['usuario_nome'] = $usuario['usuNome'];

        $_SESSION['usuario_email'] = $usuario['usuEmail'];

        $_SESSION['usuario_nivel'] = $usuario['usuNivel'];

        $_SESSION['tipo_login'] = 'usuario';

        header(
            'Location: html/dashboard.php?active=dashboard'
        );

        exit;

    } else {

        header(
            'Location: index.php?tipo=erro&msg=' .
            urlencode('Senha incorreta.')
        );

        exit;
    }
}

/* =========================================
   NÃO ENCONTRADO
========================================= */

header(
    'Location: index.php?tipo=erro&msg=' .
    urlencode('Usuário não encontrado.')
);

exit;

?>

