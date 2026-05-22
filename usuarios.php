<?php
session_start();
 

if (!isset($_SESSION['usuario_id'])) {
 
    header("Location: ../index.php?login=obrigatorio");
 
    exit;
}
 
/* SOMENTE ADMIN */
 
if ($_SESSION['usuario_nivel'] != 'Administrador') {
 
    header("Location: dashboard.php?erro=acesso");
 
    exit;
}
 
include("../assets/config/conexao.php");
 
$item = $_GET['item'] ?? 'lista';
 
$mensagem = $_GET['msg'] ?? '';
$tipo = $_GET['tipo'] ?? '';

$old = $_SESSION['old'] ?? [];

unset($_SESSION['old']);
 
 
/* =========================================
   CADASTRAR
========================================= */
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
 
    $nome = trim($_POST['usuNome']);
    $email = trim($_POST['usuEmail']);
    $senhaTexto = trim($_POST['usuSenha']);
    $nivel = trim($_POST['usuNivel']);
    $status = trim($_POST['usuStatus']);
 
    /* VALIDAÇÕES */
 
    if (empty($nome)) {
 
        header(
            "Location: usuarios.php?item=cadastro&active=usuarios&tipo=erro&msg=" .
            urlencode("Informe o nome do usuário")
        );
 
        exit;
    }
 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 
        header(
            "Location: usuarios.php?item=cadastro&active=usuarios&tipo=erro&msg=" .
            urlencode("E-mail inválido")
        );
 
        exit;
    }
 
    if (strlen($senhaTexto) < 6) {
 
        header(
            "Location: usuarios.php?item=cadastro&active=usuarios&tipo=erro&msg=" .
            urlencode("A senha deve ter no mínimo 6 caracteres")
        );
 
        exit;
    }
 
    /* VERIFICAR E-MAIL DUPLICADO */
 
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
 
    if ($resultVerifica->num_rows > 0) {
 

            $_SESSION['old'] = $_POST;

        header(
            "Location: usuarios.php?item=cadastro&active=usuarios&tipo=erro&msg=" .
            urlencode("Já existe um usuário com este e-mail")
        );
 
        exit;
    }
 
    /* VERIFICAR NOME DUPLICADO */
 
$sqlVerificaNome = "
SELECT usuCodigo
FROM usuarios
WHERE usuNome = ?
";
 
$stmtVerificaNome = $conexao->prepare($sqlVerificaNome);
 
$stmtVerificaNome->bind_param(
    "s",
    $nome
);
 
$stmtVerificaNome->execute();
 
$resultVerificaNome = $stmtVerificaNome->get_result();
 
if ($resultVerificaNome->num_rows > 0) {
 
    header(
        "Location: usuarios.php?item=cadastro&active=usuarios&tipo=erro&msg=" .
        urlencode("Já existe um usuário com este nome")
    );
 
    exit;
}
 
    $senha = password_hash(
        $senhaTexto,
        PASSWORD_DEFAULT
    );
 
  $sql = "
INSERT INTO usuarios
(
    usuNome,
    usuEmail,
    usuSenha,
    usuNivel,
    usuStatus,
    usuDataCadastro
)

VALUES
(
    ?, ?, ?, ?, ?, NOW()
)
";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "sssss",
        $nome,
        $email,
        $senha,
        $nivel,
        $status
    );
 
    $stmt->execute();
 
  unset($_SESSION['old']);


    header(
        "Location: usuarios.php?item=lista&active=usuarios&tipo=sucesso&msg=" .
        urlencode("Usuário cadastrado com sucesso!")
    );
 
    exit;
}
 
 
/* =========================================
   EDITAR
========================================= */
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar'])) {
 
    $codigo = intval($_POST['usuCodigo']);
 
    $nome = trim($_POST['usuNome']);
 
    $email = trim($_POST['usuEmail']);
 
    $nivel = trim($_POST['usuNivel']);
 
    $status = trim($_POST['usuStatus']);
 
    /* VALIDAÇÕES */
 
    if (empty($nome)) {
 
        header(
            "Location: usuarios.php?item=editar&id=$codigo&active=usuarios&tipo=erro&msg=" .
            urlencode("Informe o nome do usuário")
        );
 
        exit;
    }
 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 
        header(
            "Location: usuarios.php?item=editar&id=$codigo&active=usuarios&tipo=erro&msg=" .
            urlencode("E-mail inválido")
        );
 
        exit;
    }
 
    /* VERIFICAR E-MAIL DUPLICADO */
 
    $sqlVerifica = "
    SELECT usuCodigo
    FROM usuarios
    WHERE usuEmail = ?
    AND usuCodigo != ?
    ";
 
    $stmtVerifica = $conexao->prepare($sqlVerifica);
 
    $stmtVerifica->bind_param(
        "si",
        $email,
        $codigo
    );
 
    $stmtVerifica->execute();
 
    $resultVerifica = $stmtVerifica->get_result();
 
    if ($resultVerifica->num_rows > 0) {
 
        header(
            "Location: usuarios.php?item=editar&id=$codigo&active=usuarios&tipo=erro&msg=" .
            urlencode("Já existe outro usuário com este e-mail")
        );
 
        exit;
    }
 
      /* VERIFICAR NOME DUPLICADO */
 
$sqlVerificaNome = "
SELECT usuCodigo
FROM usuarios
WHERE usuNome = ?
AND usuCodigo != ?
";
 
$stmtVerificaNome = $conexao->prepare($sqlVerificaNome);
 
$stmtVerificaNome->bind_param(
    "si",
    $nome,
    $codigo
);
 
$stmtVerificaNome->execute();
 
$resultVerificaNome = $stmtVerificaNome->get_result();
 
if ($resultVerificaNome->num_rows > 0) {
 
    header(
        "Location: usuarios.php?item=editar&id=$codigo&active=usuarios&tipo=erro&msg=" .
        urlencode("Já existe outro usuário com este nome")
    );
 
    exit;
}
   
    /* ALTERAR COM SENHA */
 
    if (!empty($_POST['usuSenha'])) {
 
        if (strlen($_POST['usuSenha']) < 6) {
 
            header(
                "Location: usuarios.php?item=editar&id=$codigo&active=usuarios&tipo=erro&msg=" .
                urlencode("A senha deve ter no mínimo 6 caracteres")
            );
 
            exit;
        }
 
        $senha = password_hash(
            $_POST['usuSenha'],
            PASSWORD_DEFAULT
        );
 
        $sql = "
        UPDATE usuarios SET
 
            usuNome = ?,
            usuEmail = ?,
            usuSenha = ?,
            usuNivel = ?,
            usuStatus = ?
 
        WHERE usuCodigo = ?
        ";
 
        $stmt = $conexao->prepare($sql);
 
        $stmt->bind_param(
            "sssssi",
            $nome,
            $email,
            $senha,
            $nivel,
            $status,
            $codigo
        );
 
    } else {
 
        $sql = "
        UPDATE usuarios SET
 
            usuNome = ?,
            usuEmail = ?,
            usuNivel = ?,
            usuStatus = ?
 
        WHERE usuCodigo = ?
        ";
 
        $stmt = $conexao->prepare($sql);
 
        $stmt->bind_param(
            "ssssi",
            $nome,
            $email,
            $nivel,
            $status,
            $codigo
        );
    }
 
    $stmt->execute();
 
    unset($_SESSION['old']);
    
    header(
        "Location: usuarios.php?item=lista&active=usuarios&tipo=sucesso&msg=" .
        urlencode("Usuário atualizado com sucesso!")
    );
 
    exit;
}
 
 
/* =========================================
   EXCLUIR
========================================= */
 
if ($item == 'excluir' && isset($_GET['id'])) {
 
    $id = intval($_GET['id']);
 
    $sql = "
    DELETE FROM usuarios
    WHERE usuCodigo = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param("i", $id);
 
    $stmt->execute();
 
   unset($_SESSION['old']);

    header(
    "Location: usuarios.php?item=lista&active=usuarios&tipo=sucesso&msg=" .
    urlencode("Usuario Removido com sucesso!")
   );
 
    exit;
}
 
/* =========================================
   EDITANDO
========================================= */
 
$usuarioEditar = null;
 
if ($item == 'editar' && isset($_GET['id'])) {
 
    $id = intval($_GET['id']);
 
    $sql = "
    SELECT *
    FROM usuarios
    WHERE usuCodigo = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param("i", $id);
 
    $stmt->execute();
 
    $resultEdit = $stmt->get_result();
 
    $usuarioEditar = $resultEdit->fetch_assoc();
}
 
/* =========================================
   LISTAGEM
========================================= */
 
$sqlUsuarios = "
 
SELECT *
 
FROM usuarios
 
WHERE 1=1
 
";
 
if (!empty($_GET['filtroNome'])) {
 
    $nome = $_GET['filtroNome'];
 
    $sqlUsuarios .= "
    AND usuNome LIKE '%$nome%'
    ";
}
 
if (!empty($_GET['filtroEmail'])) {
 
    $email = $_GET['filtroEmail'];
 
    $sqlUsuarios .= "
    AND usuEmail LIKE '%$email%'
    ";
}
 
if (!empty($_GET['filtroNivel'])) {
 
    $nivel = $_GET['filtroNivel'];
 
    $sqlUsuarios .= "
    AND usuNivel = '$nivel'
    ";
}
 
if (!empty($_GET['filtroStatus'])) {
 
    $status = $_GET['filtroStatus'];
 
    $sqlUsuarios .= "
    AND usuStatus = '$status'
    ";
}
 
$sqlUsuarios .= "
 
ORDER BY usuNome ASC
 
";
 
$resultUsuarios = $conexao->query($sqlUsuarios);
 
if (!$resultUsuarios) {
 
    die("Erro SQL: " . $conexao->error);
}
 
$totalUsuarios = $resultUsuarios->num_rows;
 
?>
 
<!doctype html>
<html lang="pt-br">
 
<head>
 
<meta charset="UTF-8">
 
<meta name="viewport"
      content="width=device-width, initial-scale=1">
 
<title>Usuários</title>
 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">
 
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
      rel="stylesheet">
 
<link rel="stylesheet"
      href="../assets/css/style.css">
 
<script>
 
(() => {
 
    const tema = localStorage.getItem("tema") || "light";
 
    document.documentElement.setAttribute("data-bs-theme", tema);
 
})();
 
</script>
 
</head>
 
<body>
 
<?php include("components/header.php"); ?>
 
<main class="flex-grow-1">
 
<div class="container-fluid">
 
<div class="row g-0">
 
<?php include("components/menu.php"); ?>
 
<section class="col-12 col-md-9 col-lg-10 p-3 p-md-4 app-content">
 
<!-- ========================================= -->
<!-- TOPO -->
<!-- ========================================= -->
 
<div class="d-flex justify-content-between align-items-center mb-4">
 
<div>
 
<h4 class="mb-0">
 
<i class="bi bi-people"></i>
Usuários
 
</h4>
 
<small class="text-muted">
 
Total: <?= $totalUsuarios; ?> usuários
 
</small>
 
</div>
 
<a href="usuarios.php?item=cadastro&active=usuarios"
   class="btn app-btn-primary">
 
<i class="bi bi-plus-circle"></i>
Novo Usuário
 
</a>
 
</div>
 
<?php if (!empty($mensagem)) : ?>
 
<div class="alert <?= $tipo == 'sucesso'
? 'alert-success'
: 'alert-danger'; ?> alert-dismissible fade show">
 
<i class="bi <?= $tipo == 'sucesso'
? 'bi-check-circle'
: 'bi-exclamation-triangle'; ?>"></i>
 
<?= htmlspecialchars($mensagem); ?>
 
<button type="button"
        class="btn-close"
        data-bs-dismiss="alert"></button>
 
</div>
 
<?php endif; ?>
 

<!-- ========================================= -->
<!-- FORMULÁRIO -->
<!-- ========================================= -->

<?php if($item == 'cadastro' || $item == 'editar') : ?>

<div class="app-card p-4 mb-4">

<h5 class="mb-4">

<?= ($item == 'cadastro')
? 'Cadastrar Usuário'
: 'Editar Usuário'; ?>

</h5>

<form method="POST">

<?php if($item == 'editar') : ?>

<input type="hidden"
       name="usuCodigo"
       value="<?= $usuarioEditar['usuCodigo']; ?>">

<?php endif; ?>

<div class="row g-3">

<!-- NOME -->

<div class="col-md-6">

<label class="form-label">

Nome

</label>

<input type="text"
       name="usuNome"
       class="form-control"
       required

value="<?= htmlspecialchars($old['usuNome'] ?? $usuarioEditar['usuNome'] ?? ''); ?>">

</div>

<!-- EMAIL -->

<div class="col-md-6">

<label class="form-label">

E-mail

</label>

<input type="email"
       name="usuEmail"
       class="form-control"
       required

value="<?= htmlspecialchars($old['usuEmail'] ?? $usuarioEditar['usuEmail'] ?? ''); ?>">

</div>

<!-- SENHA -->

<div class="col-md-6">

<label class="form-label">

Senha

</label>

<input type="password"
       name="usuSenha"
       class="form-control"

<?= ($item == 'cadastro') ? 'required' : ''; ?>>

<?php if($item == 'editar') : ?>

<small class="text-muted">

Preencha apenas para alterar a senha

</small>

<?php endif; ?>

</div>

<!-- NÍVEL -->

<div class="col-md-3">

<label class="form-label">

Nível

</label>

<select name="usuNivel"
        class="form-select"
        required>

<option value="Administrador"

<?= (($old['usuNivel']
?? $usuarioEditar['usuNivel']
?? '') == 'Administrador')

? 'selected'
: ''; ?>>

Administrador

</option>

<option value="Coordenador"

<?= (($old['usuNivel']
?? $usuarioEditar['usuNivel']
?? '') == 'Coordenador')

? 'selected'
: ''; ?>>

Coordenador

</option>

<option value="Professor"

<?= (($old['usuNivel']
?? $usuarioEditar['usuNivel']
?? '') == 'Professor')

? 'selected'
: ''; ?>>

Professor

</option>

<option value="Usuario"

<?= (($old['usuNivel']
?? $usuarioEditar['usuNivel']
?? '') == 'Usuario')

? 'selected'
: ''; ?>>

Usuario

</option>

</select>

</div>

<!-- STATUS -->

<div class="col-md-3">

<label class="form-label">

Status

</label>

<select name="usuStatus"
        class="form-select"
        required>

<option value="Ativo"

<?= (($old['usuStatus']
?? $usuarioEditar['usuStatus']
?? '') == 'Ativo')

? 'selected'
: ''; ?>>

Ativo

</option>

<option value="Inativo"

<?= (($old['usuStatus']
?? $usuarioEditar['usuStatus']
?? '') == 'Inativo')

? 'selected'
: ''; ?>>

Inativo

</option>

</select>

</div>

</div>

<!-- BOTÕES -->

<div class="mt-4 d-flex gap-2">

<button type="submit"

name="<?= ($item == 'cadastro')
? 'cadastrar'
: 'editar'; ?>"

class="btn app-btn-primary">

<i class="bi bi-save"></i>

Salvar

</button>

<a href="usuarios.php?item=lista&active=usuarios"
   class="btn btn-secondary">

Cancelar

</a>

</div>

</form>

</div>

<?php endif; ?>


<?php if ($item == 'lista') : ?>
 
<!-- FILTROS -->
 
<div class="app-card p-3 mb-3">
 
<form method="GET">
 
<input type="hidden"
       name="item"
       value="lista">
 
<input type="hidden"
       name="active"
       value="usuarios">
 
<div class="row g-3">
 
<!-- NOME -->
 
<div class="col-md-3">
 
<label class="form-label">
 
Usuário
 
</label>
 
<input type="text"
       name="filtroNome"
       class="form-control"
       placeholder="Nome do usuário"
 
value="<?= $_GET['filtroNome'] ?? ''; ?>">
 
</div>
 
<!-- EMAIL -->
 
<div class="col-md-3">
 
<label class="form-label">
 
Email
 
</label>
 
<input type="text"
       name="filtroEmail"
       class="form-control"
       placeholder="Email"
 
value="<?= $_GET['filtroEmail'] ?? ''; ?>">
 
</div>
 
<!-- NÍVEL -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Nível
 
</label>
 
<select name="filtroNivel"
        class="form-select">
 
<option value="">
 
Todos
 
</option>
 
<option value="Administrador">
 
Administrador
 
</option>
 
<option value="Coordenador">
 
Coordenador
 
</option>
 
<option value="Usuário">
 
Usuário
 
</option>
 
</select>
 
</div>
 
<!-- STATUS -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Status
 
</label>
 
<select name="filtroStatus"
        class="form-select">
 
<option value="">
 
Todos
 
</option>
 
<option value="Ativo">
 
Ativo
 
</option>
 
<option value="Inativo">
 
Inativo
 
</option>
 
</select>
 
</div>
 
<!-- BOTÕES -->
 
<div class="col-md-2 d-flex align-items-end gap-2">
 
<button class="btn app-btn-primary w-100">
 
<i class="bi bi-search"></i>
 
</button>
 
<a href="usuarios.php?item=lista&active=usuarios"
   class="btn btn-secondary">
 
<i class="bi bi-x-lg"></i>
 
</a>
 
</div>
 
</div>
 
</form>
 
</div>
 
<?php endif; ?>
 
<!-- ========================================= -->
<!-- TABELA -->
<!-- ========================================= -->
 
<?php if($item == 'lista') : ?>
 
<div class="app-card p-3">
 
<div class="table-responsive">
 
<table class="table align-middle">
 
<thead>
 
<tr>
 
<th>Nome</th>
<th>E-mail</th>
<th>Nível</th>
<th>Status</th>
<th>Cadastro</th>
<th class="text-end">Ações</th>
 
</tr>
 
</thead>
 
<tbody>
 
<?php if($totalUsuarios > 0) : ?>
 
<?php while($usuario = $resultUsuarios->fetch_assoc()) : ?>
 
<tr>
 
<!-- NOME -->
 
<td>
 
<div class="fw-bold">
 
<?= htmlspecialchars($usuario['usuNome']); ?>
 
</div>
 
<small class="text-muted">
 
#<?= $usuario['usuCodigo']; ?>
 
</small>
 
</td>
 
<!-- EMAIL -->
 
<td>
 
<?= htmlspecialchars($usuario['usuEmail']); ?>
 
</td>
 
<!-- NÍVEL -->
 
<td>
 
<span class="badge bg-primary-subtle text-primary">
 
<?= $usuario['usuNivel']; ?>
 
</span>
 
</td>
 
<!-- STATUS -->
 
<td>
 
<?php
 
$classe = ($usuario['usuStatus'] == 'Ativo')
? 'bg-success'
: 'bg-secondary';
 
?>
 
<span class="badge <?= $classe; ?>">
 
<?= $usuario['usuStatus']; ?>
 
</span>
 
</td>
 
<!-- DATA -->
 
<td>
 
<?= date(
'd/m/Y',
strtotime($usuario['usuDataCadastro'])
); ?>
 
</td>
 
<!-- AÇÕES -->
 
<td class="text-end">
 
<a href="usuarios.php?item=editar&id=<?= $usuario['usuCodigo']; ?>&active=usuarios"
   class="btn btn-sm btn-outline-primary">
 
<i class="bi bi-pencil"></i>
 
</a>
 
<a href="usuarios.php?item=excluir&id=<?= $usuario['usuCodigo']; ?>&active=usuarios"
   class="btn btn-sm btn-outline-danger"
 
onclick="return confirm('Excluir usuário?')">
 
<i class="bi bi-trash"></i>
 
</a>
 
</td>
 
</tr>
 
<?php endwhile; ?>
 
<?php else : ?>
 
<tr>
 
<td colspan="6"
    class="text-center text-muted p-4">
 
Nenhum usuário cadastrado
 
</td>
 
</tr>
 
<?php endif; ?>
 
</tbody>
 
</table>
 
</div>
 
</div>
 
<?php endif; ?>
 
</section>
 
</div>
 
</div>
 
</main>
 
<?php include("components/footer.php"); ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
 
</html>