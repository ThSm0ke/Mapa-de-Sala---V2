 
<?php
 
session_start();
 
if (!isset($_SESSION['usuario_id'])) {
 
    header("Location: index.php");
 
    exit;
}
 
include("../assets/config/conexao.php");
 
$item = $_GET['item'] ?? 'lista';
 
$msg = $_GET['msg'] ?? '';
 
$tipoMsg = $_GET['tipo'] ?? '';


/* =========================================
   OLD INPUTS
========================================= */

$old = $_SESSION['old'] ?? [];

unset($_SESSION['old']);


$cursoEditar = null;
 
 
/* =========================================
   CADASTRAR
========================================= */
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
 
    $nome = trim($_POST['turNome']);
 
    $ano = intval($_POST['turAno']);
 
    $curso = intval($_POST['curCod']);
 
    $periodo = intval($_POST['perCodigo']);
 
    /* =========================
       VALIDAÇÕES
    ========================= */
 
    if (strlen($nome) < 3) {
 
      $_SESSION['old'] = $_POST;

        header(
"Location: turmas.php?item=cadastro&active=turmas&msg=Nome da turma muito curto&tipo=erro"
        );
 
        exit;
    }
 
    $anoAtual = date('Y');
 
    if ($ano < $anoAtual || $ano > ($anoAtual + 10)) {
 
    $_SESSION['old'] = $_POST;

        header(
"Location: turmas.php?item=cadastro&active=turmas&msg=Ano inválido&tipo=erro"
        );
 
        exit;
    }
 
    /* =========================
       VERIFICA DUPLICIDADE
    ========================= */
 
    $sqlVerifica = "
    SELECT turCod
    FROM turmas
    WHERE turNome = ?
    ";
 
    $stmtVerifica = $conexao->prepare($sqlVerifica);
 
    $stmtVerifica->bind_param(
        "s",
        $nome
    );
 
    $stmtVerifica->execute();
 
    $resultVerifica = $stmtVerifica->get_result();
 
    if ($resultVerifica->num_rows > 0) {
 
      $_SESSION['old'] = $_POST;

        header(
"Location: turmas.php?item=cadastro&active=turmas&msg=Já existe uma turma com esse nome&tipo=erro"
        );
 
        exit;
    }
 
    /* =========================
       CADASTRA
    ========================= */
 
    $sql = "
    INSERT INTO turmas
    (
        turNome,
        turAno,
        curCod,
        perCodigo
    )
 
    VALUES
    (
        ?, ?, ?, ?
    )
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "siii",
        $nome,
        $ano,
        $curso,
        $periodo
    );
 
    $stmt->execute();
 
    header(
"Location: turmas.php?item=lista&active=turmas&msg=Turma cadastrada com sucesso&tipo=sucesso"
    );
 
    exit;
}
 
/* =========================================
   CADASTRAR CURSO
========================================= */
 
if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['cadastrarCurso'])
) {
 
    $curNome = trim($_POST['curNome']);
 
    $sql = "
    INSERT INTO cursos
    (
        curNome
    )
 
    VALUES
    (
        ?
    )
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "s",
        $curNome
    );
 
    $stmt->execute();
 
    header(
        "Location: turmas.php?item=cadastro&active=turmas&msg=Curso cadastrado com sucesso&tipo=sucesso"
    );
 
    exit;
}
 
/* =========================================
   EDITAR
========================================= */
 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar'])) {
 
    $codigo = intval($_POST['turCod']);
 
    $nome = trim($_POST['turNome']);
 
    $ano = intval($_POST['turAno']);
 
    $curso = intval($_POST['curCod']);
 
    $periodo = intval($_POST['perCodigo']);
 
    /* =========================
       VALIDAÇÕES
    ========================= */
 
    if (strlen($nome) < 3) {
 
      $_SESSION['old'] = $_POST;

        header(
"Location: turmas.php?item=editar&id=$codigo&active=turmas&msg=Nome da turma muito curto&tipo=erro"
        );
 
        exit;
    }
 
   
    /* =========================
       VERIFICA DUPLICIDADE
    ========================= */
 
    $sqlVerifica = "
    SELECT turCod
    FROM turmas
    WHERE turNome = ?
    AND turCod != ?
    ";
 
    $stmtVerifica = $conexao->prepare($sqlVerifica);
 
    $stmtVerifica->bind_param(
        "si",
        $nome,
        $codigo
    );
 
    $stmtVerifica->execute();
 
    $resultVerifica = $stmtVerifica->get_result();
 
    if ($resultVerifica->num_rows > 0) {
 
      $_SESSION['old'] = $_POST;

        header(
"Location: turmas.php?item=editar&id=$codigo&active=turmas&msg=Já existe uma turma com esse nome&tipo=erro"
        );
 
        exit;
    }
 
    /* =========================
       ATUALIZA
    ========================= */
 
    $sql = "
    UPDATE turmas SET
 
        turNome = ?,
        turAno = ?,
        curCod = ?,
        perCodigo = ?
 
    WHERE turCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "siiii",
        $nome,
        $ano,
        $curso,
        $periodo,
        $codigo
    );
 
    $stmt->execute();
 
    header(
"Location: turmas.php?item=lista&active=turmas&msg=Turma atualizada com sucesso&tipo=sucesso"
    );
 
    exit;
}
 
/* =========================================
   EDITAR CURSO
========================================= */
 
if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['editarCursoSalvar'])
) {
 
    $curCod = intval($_POST['curCod']);
 
    $curNome = trim($_POST['curNome']);
 
    $sql = "
    UPDATE cursos SET
 
        curNome = ?
 
    WHERE curCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "si",
        $curNome,
        $curCod
    );
 
    $stmt->execute();
 
    header(
        "Location: turmas.php?item=cadastro&active=turmas&msg=Curso atualizado com sucesso&tipo=sucesso"
    );
 
    exit;
}
 
/* =========================================
   EXCLUIR
========================================= */
 
if ($item == 'excluir' && isset($_GET['id'])) {
 
    $id = intval($_GET['id']);
 
    $sql = "
    DELETE FROM turmas
    WHERE turCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param("i", $id);
 
    $stmt->execute();
 
  header(
"Location: turmas.php?item=lista&active=turmas&msg=Turma removida com sucesso&tipo=sucesso"
);
 
    exit;
}
 
/* =========================================
   EXCLUIR CURSO
========================================= */
 
if (isset($_GET['excluirCurso'])) {
 
    $curCod = intval($_GET['excluirCurso']);
 
    $sql = "
    DELETE FROM cursos
    WHERE curCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "i",
        $curCod
    );
 
    $stmt->execute();
 
    header(
        "Location: turmas.php?item=cadastro&active=turmas&msg=Curso removido com sucesso&tipo=sucesso"
    );
 
    exit;
}
 
/* =========================================
   EDITANDO
========================================= */
 
$turmaEditar = null;
 
if ($item == 'editar' && isset($_GET['id'])) {
 
    $id = intval($_GET['id']);
 
    $sql = "
    SELECT *
    FROM turmas
    WHERE turCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param("i", $id);
 
    $stmt->execute();
 
    $resultEdit = $stmt->get_result();
 
    $turmaEditar = $resultEdit->fetch_assoc();
}
 
/* =========================================
   EDITANDO CURSO
========================================= */
 
if (isset($_GET['editarCurso'])) {
 
    $curCod = intval($_GET['editarCurso']);
 
    $sql = "
    SELECT *
    FROM cursos
    WHERE curCod = ?
    ";
 
    $stmt = $conexao->prepare($sql);
 
    $stmt->bind_param(
        "i",
        $curCod
    );
 
    $stmt->execute();
 
    $resultCursoEdit = $stmt->get_result();
 
    $cursoEditar = $resultCursoEdit->fetch_assoc();
}
 
/* =========================================
   CURSOS
========================================= */
 
$sqlCursos = "
SELECT *
FROM cursos
ORDER BY curNome ASC
";
 
$resultCursos = $conexao->query($sqlCursos);
 
/* =========================================
   PERÍODOS
========================================= */
 
$sqlPeriodos = "
SELECT *
FROM periodo
ORDER BY perNome ASC
";
 
$resultPeriodos = $conexao->query($sqlPeriodos);
 
/* =========================================
   LISTAGEM
========================================= */
 
 
$sqlTurmas = "
 
SELECT
 
    turmas.*,
 
    cursos.curNome,
 
    periodo.perNome
 
FROM turmas
 
LEFT JOIN cursos
ON turmas.curCod = cursos.curCod
 
LEFT JOIN periodo
ON turmas.perCodigo = periodo.perCodigo
 
WHERE 1=1
 
";
 
if (!empty($_GET['filtroTurma'])) {
 
    $turma = $_GET['filtroTurma'];
 
    $sqlTurmas .= "
    AND turmas.turNome LIKE '%$turma%'
    ";
}
 
if (!empty($_GET['filtroCurso'])) {
 
    $curso = intval($_GET['filtroCurso']);
 
    $sqlTurmas .= "
    AND turmas.curCod = $curso
    ";
}
 
if (!empty($_GET['filtroAno'])) {
 
    $ano = $_GET['filtroAno'];
 
    $sqlTurmas .= "
    AND turmas.turAno LIKE '%$ano%'
    ";
}
 
if (!empty($_GET['filtroPeriodo'])) {
 
    $periodo = $_GET['filtroPeriodo'];
 
    $sqlTurmas .= "
    AND turmas.perCodigo = '$periodo'
    ";
}
 
$sqlTurmas .= "
 
ORDER BY turmas.turNome ASC
 
";
 
$resultTurmas = $conexao->query($sqlTurmas);
 
if (!$resultTurmas) {
 
    die("Erro SQL: " . $conexao->error);
}
 
$totalTurmas = $resultTurmas->num_rows;
 
 
 
?>
 
<!doctype html>
 
<html lang="pt-br">
 
<head>
 
<meta charset="UTF-8">
 
<meta name="viewport"
      content="width=device-width, initial-scale=1">
 
<title>Turmas</title>
 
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
 
<!-- TOPO -->
 
<div class="d-flex justify-content-between align-items-center mb-4">
 
<div>
 
<h4 class="mb-0">
 
<i class="bi bi-people"></i>
 
Turmas
 
</h4>
 
<small class="text-muted">
 
Total: <?= $totalTurmas; ?> turmas
 
</small>
 
</div>
 
<a href="turmas.php?item=cadastro&active=turmas"
   class="btn app-btn-primary">
 
<i class="bi bi-plus-circle"></i>
 
Nova Turma
 
</a>
 
</div>
 
<!-- ========================================= -->
<!-- MENSAGENS -->
<!-- ========================================= -->
 
<?php if(!empty($msg)) : ?>
 
<div class="alert <?= ($tipoMsg == 'sucesso')
? 'alert-success'
: 'alert-danger'; ?>
 
alert-dismissible fade show">
 
<i class="bi <?= ($tipoMsg == 'sucesso')
? 'bi-check-circle'
: 'bi-exclamation-triangle'; ?>"></i>
 
<?= htmlspecialchars($msg); ?>
 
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
? 'Cadastrar Turma'
: 'Editar Turma'; ?>
 
</h5>
 
<form method="POST">
 
<?php if($item == 'editar') : ?>
 
<input type="hidden"
       name="turCod"
       value="<?= $turmaEditar['turCod']; ?>">
 
<?php endif; ?>
 
<div class="row g-3">
 
<!-- TURMA -->
 
<div class="col-md-6">
 
<label class="form-label">
 
Turma
 
</label>
 
<input type="text"
       name="turNome"
       class="form-control"
       required
 
value="<?= htmlspecialchars($old['turNome'] ?? $turmaEditar['turNome'] ?? ''); ?>">
 
</div>
 
<!-- ANO -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Ano
 
</label>
 
<input type="number"
       name="turAno"
       class="form-control"
       required
 
value="<?=  htmlspecialchars($old['turAno'] ?? $turmaEditar['turAno'] ?? date('Y')); ?>">
 
</div>
 
<!-- CURSO -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Curso
 
</label>
 
<select name="curCod"
        class="form-select"
        required>
 
<option value="">
 
Selecione
 
</option>
 
<?php while($curso = $resultCursos->fetch_assoc()) : ?>
 
<option value="<?= $curso['curCod']; ?>"
 
<?=   (($old['curCod']
?? $turmaEditar['curCod']
?? '') == $curso['curCod'])

? 'selected'
: '';  ?>>
 
<?= htmlspecialchars($curso['curNome']); ?>
 
</option>
 
<?php endwhile; ?>
 
</select>
 
</div>
 
<!-- PERÍODO -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Período
 
</label>
 
 
<select name="perCodigo"
        class="form-select"
        required>
 
<option value="">
 
Todos
 
</option>
 
<?php
 
$sqlPeriodoFiltro = "
SELECT *
FROM periodo
ORDER BY perNome ASC
";
 
$resultPeriodoFiltro = $conexao->query($sqlPeriodoFiltro);
 
while($periodoFiltro = $resultPeriodoFiltro->fetch_assoc()) :
 
?>
 
<option value="<?= $periodoFiltro['perCodigo']; ?>"
 
<?=  (($old['perCodigo']
?? $turmaEditar['perCodigo']
?? '') == $periodoFiltro['perCodigo'])

? 'selected'
: ''; ?>>
 
<?= htmlspecialchars($periodoFiltro['perNome']); ?>
 
</option>
 
<?php endwhile; ?>
 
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
 
<a href="turmas.php?item=lista&active=turmas"
   class="btn btn-secondary">
 
Cancelar
 
</a>
 
<button
    type="button"
    class="btn btn-sm btn-outline-primary mt-2"
    data-bs-toggle="modal"
    data-bs-target="#modalCurso">
 
<i class="bi bi-plus-circle"></i>
 
Novo Curso
 
</button>
 
</div>
 
 
 
</form>
 
</div>
 
<?php endif; ?>
 
<!-- FILTROS -->
 
<?php if($item == 'lista') : ?>
 
 
<div class="app-card p-3 mb-3">
 
<form method="GET">
 
<input type="hidden"
       name="item"
       value="lista">
 
<input type="hidden"
       name="active"
       value="turmas">
 
<div class="row g-3">
 
<!-- TURMA -->
 
<div class="col-md-3">
 
<label class="form-label">
 
Turma
 
</label>
 
<input type="text"
       name="filtroTurma"
       class="form-control"
       placeholder="Nome da turma"
 
value="<?= $_GET['filtroTurma'] ?? ''; ?>">
 
</div>
 
<!-- CURSO -->
 
<div class="col-md-3">
 
<label class="form-label">
 
Curso
 
</label>
 
<select name="filtroCurso"
        class="form-select">
 
<option value="">
 
Todos
 
</option>
 
<?php
 
$sqlCursosFiltro = "
SELECT *
FROM cursos
ORDER BY curNome ASC
";
 
$resultCursosFiltro = $conexao->query($sqlCursosFiltro);
 
while($cursoFiltro = $resultCursosFiltro->fetch_assoc()) :
 
?>
 
<option value="<?= $cursoFiltro['curCod']; ?>"
 
<?= (($_GET['filtroCurso'] ?? '') == $cursoFiltro['curCod'])
? 'selected'
: ''; ?>>
 
<?= htmlspecialchars($cursoFiltro['curNome']); ?>
 
</option>
 
<?php endwhile; ?>
 
</select>
 
</div>
 
<!-- ANO -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Ano
 
</label>
 
<input type="text"
       name="filtroAno"
       class="form-control"
       placeholder="2025"
 
value="<?= $_GET['filtroAno'] ?? ''; ?>">
 
</div>
 
<!-- PERÍODO -->
 
<div class="col-md-2">
 
<label class="form-label">
 
Período
 
</label>
 
<select name="filtroPeriodo"
        class="form-select">
 
<option value="">
 
Todos
 
</option>
 
<option value="Manhã">
 
Manhã
 
</option>
 
<option value="Tarde">
 
Tarde
 
</option>
 
<option value="Noite">
 
Noite
 
</option>
 
</select>
 
 
</div>
 
<!-- BOTÕES -->
 
<div class="col-md-2 d-flex align-items-end gap-2">
 
<button class="btn app-btn-primary w-100">
 
<i class="bi bi-search"></i>
 
</button>
 
<a href="turmas.php?item=lista&active=turmas"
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
 
<th>Turma</th>
<th>Ano</th>
<th>Curso</th>
<th>Período</th>
<th class="text-end">Ações</th>
 
</tr>
 
</thead>
 
<tbody>
 
<?php if($totalTurmas > 0) : ?>
 
<?php while($turma = $resultTurmas->fetch_assoc()) : ?>
 
<tr>
 
<!-- TURMA -->
 
<td>
 
<div class="fw-bold">
 
<?= htmlspecialchars($turma['turNome']); ?>
 
</div>
 
<small class="text-muted">
 
#<?= $turma['turCod']; ?>
 
</small>
 
</td>
 
<!-- ANO -->
 
<td>
 
<span class="badge bg-primary">
 
<?= $turma['turAno']; ?>
 
</span>
 
</td>
 
<!-- CURSO -->
 
<td>
 
<?= htmlspecialchars($turma['curNome']); ?>
 
</td>
 
<!-- PERÍODO -->
 
<td>
 
<span class="badge bg-info-subtle text-info">
 
<?= $turma['perNome']; ?>
 
</span>
 
</td>
 
<!-- AÇÕES -->
 
<td class="text-end">
 
<a href="turmas.php?item=editar&id=<?= $turma['turCod']; ?>&active=turmas"
   class="btn btn-sm btn-outline-primary">
 
<i class="bi bi-pencil"></i>
 
</a>
 
<a href="turmas.php?item=excluir&id=<?= $turma['turCod']; ?>&active=turmas"
   class="btn btn-sm btn-outline-danger"
 
onclick="return confirm('Excluir turma?')">
 
<i class="bi bi-trash"></i>
 
</a>
 
</td>
 
</tr>
 
<?php endwhile; ?>
 
<?php else : ?>
 
<tr>
 
<td colspan="5"
    class="text-center text-muted p-4">
 
Nenhuma turma cadastrada
 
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
 
 
<!-- MODAL CURSO -->
 
<div class="modal fade"
     id="modalCurso"
     tabindex="-1">
 
<div class="modal-dialog">
 
<div class="modal-content">
 
<div class="modal-header">
 
<h5 class="modal-title">
 
<i class="bi bi-book"></i>
 
Gerenciar Cursos
 
</h5>
 
<button type="button"
        class="btn-close"
        data-bs-dismiss="modal"></button>
 
</div>
 
<div class="modal-body">
 
<form method="POST">
 
<?php if($cursoEditar) : ?>
 
<input type="hidden"
       name="curCod"
       value="<?= $cursoEditar['curCod']; ?>">
 
<?php endif; ?>
 
<div class="mb-3">
 
<label class="form-label">
 
Curso
 
</label>
 
<input type="text"
       name="curNome"
       class="form-control"
       required
 
value="<?= $cursoEditar['curNome'] ?? ''; ?>">
 
</div>
 
<button type="submit"
 
name="<?= $cursoEditar
? 'editarCursoSalvar'
: 'cadastrarCurso'; ?>"
 
class="btn app-btn-primary">
 
<i class="bi bi-save"></i>
 
<?= $cursoEditar
? 'Salvar Alterações'
: 'Cadastrar Curso'; ?>
 
</button>
 
<?php if($cursoEditar) : ?>
 
<a href="turmas.php?item=cadastro&active=turmas"
   class="btn btn-secondary">
 
Cancelar
 
</a>
 
<?php endif; ?>
 
</form>
 
<hr>
 
<?php
 
$sqlListaCursos = "
 
SELECT *
 
FROM cursos
 
ORDER BY curNome ASC
 
";
 
$resultListaCursos = $conexao->query($sqlListaCursos);
 
?>
 
<div class="list-group">
 
<?php while($cursoItem = $resultListaCursos->fetch_assoc()) : ?>
 
<div class="list-group-item d-flex justify-content-between align-items-center">
 
<div>
 
<div class="fw-semibold">
 
<?= htmlspecialchars($cursoItem['curNome']); ?>
 
</div>
 
<small class="text-muted">
 
#<?= $cursoItem['curCod']; ?>
 
</small>
 
</div>
 
<div class="d-flex gap-2">
 
<!-- EDITAR -->
 
<a href="turmas.php?item=cadastro&active=turmas&editarCurso=<?= $cursoItem['curCod']; ?>"
   class="btn btn-sm btn-outline-primary">
 
<i class="bi bi-pencil"></i>
 
</a>
 
<!-- EXCLUIR -->
 
<a href="turmas.php?item=cadastro&active=turmas&excluirCurso=<?= $cursoItem['curCod']; ?>"
   class="btn btn-sm btn-outline-danger"
 
onclick="return confirm('Excluir curso?')">
 
<i class="bi bi-trash"></i>
 
</a>
 
</div>
 
</div>
 
<?php endwhile; ?>
 
</div>
 
</div>
 
</div>
 
</div>
 
</div>
 
 
<?php if($cursoEditar) : ?>
 
<script>
 
document.addEventListener('DOMContentLoaded', function () {
 
    let modalCurso = new bootstrap.Modal(
        document.getElementById('modalCurso')
    );
 
    modalCurso.show();
 
});
 
</script>
 
<?php endif; ?>
 
 
</body>
 
</html>
 

 
 