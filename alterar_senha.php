<?php

session_start();

$senhaAlterada = false;

if (!isset($_SESSION['usuario_id'])) {

    header("Location: ../index.php");
    exit;
}

include("../assets/config/conexao.php");

$msg = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $senhaAtual =
        trim($_POST['senhaAtual']);

    $novaSenha =
        trim($_POST['novaSenha']);

    $confirmarSenha =
        trim($_POST['confirmarSenha']);

    $usuarioId =
        $_SESSION['usuario_id'];

    // =====================================
    // BUSCA USUÁRIO
    // =====================================

    $sql = "
    SELECT *
    FROM administrador
    WHERE admCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $usuarioId
    );

    $stmt->execute();

    $resultado =
        $stmt->get_result();

    $usuario =
        $resultado->fetch_assoc();

    // =====================================
    // SENHA ATUAL ERRADA
    // =====================================

    if (!password_verify(
        $senhaAtual,
        $usuario['admSenha']
    )) {

        $msg = "Senha atual incorreta";
        $tipo = "erro";
    }

    // =====================================
    // CONFIRMAÇÃO DIFERENTE
    // =====================================

    elseif ($novaSenha != $confirmarSenha) {

        $msg = "As senhas não coincidem";
        $tipo = "erro";
    }

    // =====================================
    // ATUALIZA SENHA
    // =====================================

    else {

        $novaSenhaHash =
            password_hash(
                $novaSenha,
                PASSWORD_DEFAULT
            );

        $sqlUpdate = "
        UPDATE administrador
        SET admSenha = ?
        WHERE admCodigo = ?
        ";

        $stmtUpdate =
            $conexao->prepare($sqlUpdate);

        $stmtUpdate->bind_param(
            "si",
            $novaSenhaHash,
            $usuarioId
        );

        $stmtUpdate->execute();

        $msg = "Senha alterada com sucesso";
        $tipo = "sucesso";

        $senhaAlterada = true;
    }
}

?>

<!doctype html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Alterar Senha</title>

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

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include("components/header.php"); ?>

<main class="container py-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="app-card p-4">

<!-- TOPO -->
<div class="d-flex align-items-center justify-content-between mb-4">

    <h4 class="mb-0">
        <i class="bi bi-shield-lock"></i>
        Alterar Senha
    </h4>

</div>

<!-- ALERTA -->
<?php if (!empty($msg)) : ?>

<div class="alert <?= ($tipo == 'sucesso')
? 'alert-success'
: 'alert-danger'; ?>">

<?= $msg; ?>

</div>

<?php endif; ?>

<form method="POST">

<!-- SENHA ATUAL -->
<div class="mb-3">

<label class="form-label">
Senha atual
</label>

<input
type="password"
name="senhaAtual"
class="form-control"
required>

</div>

<!-- NOVA SENHA -->
<div class="mb-3">

<label class="form-label">
Nova senha
</label>

<input
type="password"
name="novaSenha"
class="form-control"
required>

</div>

<!-- CONFIRMAR -->
<div class="mb-4">

<label class="form-label">
Confirmar nova senha
</label>

<input
type="password"
name="confirmarSenha"
class="form-control"
required>

</div>

<!-- BOTÕES -->
<div class="d-flex gap-2">

<button
type="submit"
class="btn app-btn-primary">

<i class="bi bi-save"></i>
Salvar

</button>

<?php if($senhaAlterada) : ?>

<a href="configuracao.php?active=configuracao"
   class="btn btn-outline-primary">

    <i class="bi bi-arrow-left"></i>
    Voltar

</a>

<?php endif; ?>

<a
href="configuracao.php?active=configuracao"
class="btn btn-secondary">

Cancelar

</a>

</div>

</form>

</div>

</div>

</div>

</main>

<?php include("components/footer.php"); ?>

<script src="../assets/js/acessibilidade.js"></script>

</body>
</html>
