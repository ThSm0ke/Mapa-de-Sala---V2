<?php
session_start();

// =========================================
// VERIFICA LOGIN
// =========================================

if (!isset($_SESSION['usuario_id'])) {

    header("Location: ../index.php");
    exit;
}

// =========================================
// CONEXÃO
// =========================================

include("../assets/config/conexao.php");

// =========================================
// BUSCA USUÁRIO DINÂMICO
// =========================================

$usuarioId = $_SESSION['usuario_id'] ?? 0;

$tipoLogin = $_SESSION['tipo_login'] ?? 'usuario';

// DEFINE SQL
if ($tipoLogin == "administrador") {

    $sqlUsuario = "
        SELECT admUltimoLogin AS ultimoLogin
        FROM administrador
        WHERE admCodigo = ?
    ";

} else {

    $sqlUsuario = "
        SELECT usuUltimoLogin AS ultimoLogin
        FROM usuarios
        WHERE usuCodigo = ?
    ";
}

// PREPARA
$stmtUsuario = $conexao->prepare($sqlUsuario);

// VERIFICA
if ($stmtUsuario) {

    $stmtUsuario->bind_param(
        "i",
        $usuarioId
    );

    $stmtUsuario->execute();

    $resultUsuario = $stmtUsuario->get_result();

    $usuario = $resultUsuario->fetch_assoc();

} else {

    $usuario = null;

    echo "Erro SQL: " . $conexao->error;
}
$stmtUsuario = $conexao->prepare($sqlUsuario);

if ($stmtUsuario) {

    $stmtUsuario->bind_param(
        "i",
        $usuarioId
    );

    $stmtUsuario->execute();

    $resultUsuario = $stmtUsuario->get_result();

    $usuario = $resultUsuario->fetch_assoc();

} else {

    $usuario = null;
}
// =========================================
// TOTAL USUÁRIOS
// =========================================

$sqlUsuarios = "
SELECT COUNT(*) AS total
FROM usuarios
";

$resultUsuarios =
    $conexao->query($sqlUsuarios);

$totalUsuarios =
    $resultUsuarios
        ->fetch_assoc()['total'];

// =========================================
// TOTAL SALAS
// =========================================

$sqlSalas = "
SELECT COUNT(*) AS total
FROM sala
";

$resultSalas =
    $conexao->query($sqlSalas);

$totalSalas =
    $resultSalas
        ->fetch_assoc()['total'];

?>

<!doctype html>
<html lang="pt-br">

<head>

<meta charset="UTF-8" />

<meta name="viewport"
      content="width=device-width, initial-scale=1" />

<title>Configurações - Sistema</title>

<!-- DARK MODE -->
<script>
(function () {

    const tema =
        localStorage.getItem("tema") || "light";

    document.documentElement.setAttribute(
        "data-bs-theme",
        tema
    );

})();
</script>

<!-- Bootstrap -->
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet"
/>

<!-- Icons -->
<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
rel="stylesheet"
/>

<!-- CSS -->
<link
rel="stylesheet"
href="/mapa_de_sala/assets/css/style.css"
>

</head>

<body id="bodySistema">

<?php include("components/header.php"); ?>

<main class="flex-grow-1">

<div class="container-fluid">

<div class="row g-0">

<?php include("components/menu.php"); ?>

<!-- CONTEÚDO -->
<section class="col-12 col-md-9 col-lg-10 p-3 p-md-4 app-content">

<h4 class="mb-4">

<i class="bi bi-gear"></i>
Configurações do Sistema

</h4>

<div class="row g-4">

<!-- TEMA -->
<div class="col-md-6">

<div class="app-card p-4 h-100">
    <h5>

<i class="bi bi-moon-stars"></i>
Tema

</h5>

<p class="text-muted">

Escolha entre claro ou escuro

</p>

<div class="form-check form-switch">

<input
class="form-check-input"
type="checkbox"
id="themeSwitch"
>

<label class="form-check-label">

Modo Escuro

</label>

</div>

</div>

</div>

<!-- ACESSIBILIDADE -->
<div class="col-md-6">

<div class="app-card p-3">

<h5>

<i class="bi bi-universal-access"></i>
Acessibilidade

</h5>

<p class="text-muted">

Ajustes visuais do sistema

</p>

<!-- FONTE -->
<div class="form-check form-switch mb-2">

<input
class="form-check-input"
type="checkbox"
id="fonteGrande"
>

<label class="form-check-label">

Fonte maior

</label>

</div>

<!-- CONTRASTE -->
<div class="form-check form-switch mb-2">

<input
class="form-check-input"
type="checkbox"
id="altoContraste"
>

<label class="form-check-label">

Alto contraste

</label>

</div>

<!-- ANIMAÇÕES -->
<div class="form-check form-switch">

<input
class="form-check-input"
type="checkbox"
id="reduzirAnimacoes"
>

<label class="form-check-label">

Reduzir animações

</label>

</div>

</div>

</div>

<!-- SISTEMA -->
<div class="col-md-6">

<div class="app-card p-3">

<h5>

<i class="bi bi-cpu"></i>
Sistema

</h5>

<!-- VERSÃO -->
<div class="mb-3">

<div class="small text-muted">
Versão do sistema
</div>

<div class="fw-semibold">
v1.0.0
</div>

</div>

<!-- STATUS BANCO -->
<div class="mb-3">

    <div class="small text-muted">
        Status do banco
    </div>

    <?php

    $statusBanco = false;

    if ($conexao) {

        $statusBanco = $conexao->ping();
    }

    if ($statusBanco) {

        echo '
        <div class="d-flex align-items-center gap-2">

            <span class="badge bg-success">
                Online
            </span>

            <small class="text-success">
                Conectado ao MySQL
            </small>

        </div>
        ';

    } else {

        echo '
        <div class="d-flex align-items-center gap-2">

            <span class="badge bg-danger">
                Offline
            </span>

            <small class="text-danger">
                Falha na conexão
            </small>

        </div>
        ';
    }

    ?>

</div>

<!-- ÚLTIMA ATUALIZAÇÃO -->
<div class="mb-3">

<div class="small text-muted">
Última atualização
</div>

<div>
14/05/2026
</div>

</div>

<!-- USUÁRIOS -->
<div class="mb-3">

<div class="small text-muted">
Usuários cadastrados
</div>

<div class="fs-5 fw-bold">

<?= $totalUsuarios; ?>

</div>

</div>

<!-- SALAS -->
<div class="mb-3">

<div class="small text-muted">
Salas cadastradas
</div>

<div class="fs-5 fw-bold">

<?= $totalSalas; ?>

</div>

</div>

<!-- PHP + HORÁRIO -->
<div class="row">

<!-- PHP -->
<div class="col-6">

<div class="small text-muted">
Versão do PHP
</div>

<div>

<?= phpversion(); ?>

</div>

</div>

<!-- HORÁRIO -->
<div class="col-6">

<div class="small text-muted">
Horário servidor
</div>

<div>

<div id="relogioServidor"> --:--:-- </div>

</div>

</div>

</div>

</div>

</div>

<!-- CONTA & SEGURANÇA -->
<div class="col-md-6">

    <div class="app-card p-3">

        <h5>
            <i class="bi bi-shield-check"></i>
            Conta & Segurança
        </h5>

    <!-- TIPO DE CONTA -->
    <div class="mb-3">

        <div class="small text-muted">
            Tipo de conta
        </div>

        <div class="fw-semibold">

            <i class="bi bi-person-badge"></i>

        <?= $_SESSION['usuario_nivel']; ?>

    </div>

</div>

<!-- STATUS -->
<div class="mb-3">

<div class="small text-muted">
Status da sessão
</div>

<span class="badge bg-success">
Online
</span>

</div>

<!-- ÚLTIMO LOGIN -->
<div class="mb-3">

<div class="small text-muted">
Último acesso
</div>

<div>

<i class="bi bi-clock-history"></i>

<?php

if (
    !empty($usuario)
    && !empty($usuario['ultimoLogin'])
) {

    echo date(
        'd/m/Y \à\s H:i',
        strtotime($usuario['ultimoLogin'])
    );

} else {

    echo "Primeiro acesso";
}

?>

</div>

</div>

<!-- NAVEGADOR -->
<div class="mb-4">

<div class="small text-muted">
Navegador / dispositivo
</div>

<div class="text-break">

<?= $_SERVER['HTTP_USER_AGENT']; ?>

</div>

</div>

<!-- BOTÕES -->
<a
href="alterar_senha.php"
class="btn app-btn-primary w-100 mb-2"
>

<i class="bi bi-key"></i>

Alterar senha

</a>

<a
href="../logout.php"
class="btn btn-outline-danger w-100"
>

<i class="bi bi-box-arrow-right"></i>

Encerrar sessão

</a>

</div>

</div>

</div>

</section>

</div>

</div>

</main>

<?php include("components/footer.php"); ?>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- =========================================
 TEMA
========================================= -->
<script>

const themeSwitch =
    document.getElementById("themeSwitch");

const temaAtual =
    localStorage.getItem("tema") || "light";

if (temaAtual === "dark") {

    themeSwitch.checked = true;
}

themeSwitch.addEventListener("change", () => {

    const novoTema =
        themeSwitch.checked
            ? "dark"
            : "light";

    document.documentElement.setAttribute(
        "data-bs-theme",
        novoTema
    );

    localStorage.setItem(
        "tema",
        novoTema
    );
});

</script>

<!-- =========================================
     ACESSIBILIDADE
========================================= -->
<script>

// ELEMENTOS
const fonteGrande =
    document.getElementById("fonteGrande");

const altoContraste =
    document.getElementById("altoContraste");

const reduzirAnimacoes =
    document.getElementById("reduzirAnimacoes");

// CARREGAR
if (localStorage.getItem("fonteGrande") === "true") {

    document.body.classList.add("fonte-grande");
    fonteGrande.checked = true;
}

if (localStorage.getItem("altoContraste") === "true") {

    document.body.classList.add("alto-contraste");
    altoContraste.checked = true;
}

if (localStorage.getItem("reduzirAnimacoes") === "true") {

    document.body.classList.add("reduzir-animacoes");
    reduzirAnimacoes.checked = true;
}

// EVENTOS
fonteGrande.addEventListener("change", () => {

    document.body.classList.toggle(
        "fonte-grande"
    );

    localStorage.setItem(
        "fonteGrande",
        fonteGrande.checked
    );
});

altoContraste.addEventListener("change", () => {

    document.body.classList.toggle(
        "alto-contraste"
    );

    localStorage.setItem(
        "altoContraste",
        altoContraste.checked
    );
});

reduzirAnimacoes.addEventListener("change", () => {

    document.body.classList.toggle(
        "reduzir-animacoes"
    );

    localStorage.setItem(
        "reduzirAnimacoes",
        reduzirAnimacoes.checked
    );
});

</script>

<script src="../assets/js/acessibilidade.js"></script>

<!-- ===== TESTE -> HORÁRIO DO SERVIDOR ===== -->
<script>

// =========================================
// RELÓGIO DO SISTEMA
// =========================================

function atualizarRelogio() {

    const agora = new Date();

    const horas =
        String(agora.getHours())
            .padStart(2, '0');

    const minutos =
        String(agora.getMinutes())
            .padStart(2, '0');

    const segundos =
        String(agora.getSeconds())
            .padStart(2, '0');

    document.getElementById(
        "relogioServidor"
    ).innerHTML =

        `${horas}:${minutos}:${segundos}`;
}

// EXECUTA
atualizarRelogio();

// ATUALIZA A CADA 1s
setInterval(
    atualizarRelogio,
    1000
);

</script>


</body>
</html>
