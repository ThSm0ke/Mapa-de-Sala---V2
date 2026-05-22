<?php
 
session_start();

if (!isset($_SESSION['usuario_id'])) {
 
    header("Location: index.php");
 
    exit;
}
 
include("../assets/config/conexao.php");
/* =========================================
   FILTRO DATA
========================================= */

$dataFiltro = $_GET['data'] ?? '';
 
/* =========================================
   KPIs
========================================= */

/* TOTAL SALAS */

$sqlTotalSalas = "
SELECT COUNT(*) AS total
FROM sala
";

$resultTotalSalas = $conexao->query($sqlTotalSalas);

$totalSalas = $resultTotalSalas->fetch_assoc()['total'];

/* SALAS EM USO */

/* SALAS EM USO */

$sqlUso = "
SELECT COUNT(DISTINCT salCod) AS total
FROM horarios
WHERE 1=1
";

/* FILTRO DATA */

if (!empty($dataFiltro)) {

    $sqlUso .= "
    AND horDia = ?
    ";
}

$stmtUso = $conexao->prepare($sqlUso);

/* COM DATA */

if (!empty($dataFiltro)) {

    $stmtUso->bind_param(
        "s",
        $dataFiltro
    );
}

$stmtUso->execute();

$resultUso = $stmtUso->get_result();

$totalUso = $resultUso->fetch_assoc()['total'];

/* MANUTENÇÃO */

$sqlManut = "
SELECT COUNT(*) AS total
FROM sala
WHERE salStatus = 'Manutenção'
";

$resultManut = $conexao->query($sqlManut);

$totalManut = $resultManut->fetch_assoc()['total'];

/* SALAS LIVRES */

$totalLivres = $totalSalas - $totalUso - $totalManut;

/* EVITA NÚMERO NEGATIVO */

if ($totalLivres < 0) {

    $totalLivres = 0;
}
 
/* =========================================
   FILTRO PERÍODO
========================================= */
 
$periodo = $_GET['periodo'] ?? '';

/* =========================================
   PRÓXIMAS AULAS
========================================= */

$sqlAgenda = "

SELECT

    horarios.horDia,
    sala.salNumero,
    sala.salStatus,
    turmas.turNome,
    docentes.docNome,
    periodo.perNome

FROM horarios

LEFT JOIN sala
ON horarios.salCod = sala.salCod

LEFT JOIN turmas
ON horarios.turCod = turmas.turCod

LEFT JOIN docentes
ON horarios.docCodigo = docentes.docCodigo

LEFT JOIN periodo
ON horarios.perCodigo = periodo.perCodigo

WHERE 1=1

";

/* FILTRO DATA */

if (!empty($dataFiltro)) {

    $sqlAgenda .= "
    AND horarios.horDia = ?
    ";
}

/* FILTRO PERÍODO */

if (!empty($periodo)) {

    $sqlAgenda .= "
    AND periodo.perNome = ?
    ";
}

$sqlAgenda .= "

ORDER BY periodo.perNome ASC

";

$stmtAgenda = $conexao->prepare($sqlAgenda);

/* DATA + PERÍODO */

if (!empty($dataFiltro) && !empty($periodo)) {

    $stmtAgenda->bind_param(
        "ss",
        $dataFiltro,
        $periodo
    );

/* SOMENTE DATA */

} elseif (!empty($dataFiltro)) {

    $stmtAgenda->bind_param(
        "s",
        $dataFiltro
    );

/* SOMENTE PERÍODO */

} elseif (!empty($periodo)) {

    $stmtAgenda->bind_param(
        "s",
        $periodo
    );
}

$stmtAgenda->execute();

$resultAgenda = $stmtAgenda->get_result();
 
?>
 
<!doctype html>
<html lang="pt-br">
 
<head>
 
<meta charset="UTF-8">
 
<meta name="viewport"
      content="width=device-width, initial-scale=1">
 
<title>Dashboard</title>
 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">
 
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
      rel="stylesheet">
 
<link rel="stylesheet"
      href="/mapa_de_sala/assets/css/style.css">
 
<script>
 
(function () {
 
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
 
Dashboard
 
</h4>
 
<div class="small text-muted">
 
Visão geral do sistema acadêmico
 
</div>
 
</div>
 
</div>
 
<!-- ========================================= -->
<!-- KPIs -->
<!-- ========================================= -->
 
<div class="row g-3 mb-4">
 
<!-- TOTAL -->
 
<div class="col-md-3">
 
<div class="app-card p-3">
 
<div class="d-flex justify-content-between align-items-center">
 
<div>
 
<div class="small text-muted">
 
Total de salas
 
</div>
 
<div class="fs-3 fw-bold">
 
<?= $totalSalas; ?>
 
</div>
 
</div>
 
<div class="fs-1 text-primary">
 
<i class="bi bi-door-open"></i>
 
</div>
 
</div>
 
</div>
 
</div>
 
<!-- LIVRES -->
 
<div class="col-md-3">
 
<div class="app-card p-3">
 
<div class="d-flex justify-content-between align-items-center">
 
<div>
 
<div class="small text-muted">
 
Salas Livres
 
</div>
 
<div class="fs-3 fw-bold">
 
<?= $totalLivres; ?>
 
</div>
 
</div>
 
<div class="fs-1 text-success">
 
<i class="bi bi-check-circle"></i>
 
</div>
 
</div>
 
</div>
 
</div>
 
<!-- EM USO -->
 
<div class="col-md-3">
 
<div class="app-card p-3">
 
<div class="d-flex justify-content-between align-items-center">
 
<div>
 
<div class="small text-muted">
 Salas em Uso
 
</div>
 
<div class="fs-3 fw-bold">
 
<?= $totalUso; ?>
 
</div>
 
</div>
 
<div class="fs-1 text-warning">
 
<i class="bi bi-calendar-check"></i>
 
</div>
 
</div>
 
</div>
 
</div>
 
<!-- MANUTENÇÃO -->
 
<div class="col-md-3">
 
<div class="app-card p-3">
 
<div class="d-flex justify-content-between align-items-center">
 
<div>
 
<div class="small text-muted">
 
Salas em Manutenção
 
</div>
 
<div class="fs-3 fw-bold">

<?= $totalManut; ?>

</div>

</div>
 
<div class="fs-1 text-danger">
 
<i class="bi bi-tools"></i>
 
</div>
 
</div>
 
</div>
 
</div>
 
</div>
 
<!-- ========================================= -->
<!-- FILTROS -->
<!-- ========================================= -->
 
<div class="app-card p-3 mb-4">
 
<form method="GET"
      class="row g-3 align-items-end">
 
<input type="hidden"
       name="active"
       value="dashboard">
 
<div class="col-md-4">
 
<label class="form-label">
 
Data
 
</label>
 
<input type="date"
       name="data"
       class="form-control"
       value="<?= $dataFiltro; ?>">
 
</div>
 
<div class="col-md-4">
 
<label class="form-label">
 
Período
 
</label>
 
<select name="periodo"
        class="form-select">
 
<option value="">
 
Todos
 
</option>
 
<option value="Manhã"
<?= ($periodo == 'Manhã') ? 'selected' : ''; ?>>
 
Manhã
 
</option>
 
<option value="Tarde"
<?= ($periodo == 'Tarde') ? 'selected' : ''; ?>>
 
Tarde
 
</option>
 
<option value="Noite"
<?= ($periodo == 'Noite') ? 'selected' : ''; ?>>
 
Noite
 
</option>
 
</select>
 
</div>
 
<div class="col-md-4">
 
<button type="submit"
        class="btn app-btn-primary w-100">
 
<i class="bi bi-funnel"></i>
Filtrar
 
</button>
 
</div>
 
</form>
 
</div>
 
<!-- ========================================= -->
<!-- AGENDA -->
<!-- ========================================= -->
 
<div class="app-card p-3">
 
<h5 class="mb-3">
 
<i class="bi bi-calendar-week"></i>
Agenda de aulas
 
</h5>
 
<div class="table-responsive">
 
<table class="table align-middle">
 
<thead>
 
<tr>
 
<th>Turma</th>
<th>Professor</th>
<th>Sala</th>
<th>Período</th>
<th>Status Sala</th>
 
 
</tr>
 
</thead>
 
<tbody>
 
<?php if($resultAgenda->num_rows > 0) : ?>
 
<?php while($aula = $resultAgenda->fetch_assoc()) : ?>
 
<tr>
 
<td>
 
<span class="fw-bold">
 
<?= htmlspecialchars($aula['turNome']); ?>
 
</span>
 
</td>
 
<td>
 
<?= htmlspecialchars($aula['docNome']); ?>
 
</td>
 
<td>
 
<span class="badge bg-primary-subtle text-primary">
 
Sala <?= htmlspecialchars($aula['salNumero']); ?>
 
</span>
 
</td>
 
 <td>

<?= htmlspecialchars($aula['perNome']); ?>

</td>
 
<td>

<?php

/* =========================================
   STATUS VISUAL DA SALA
========================================= */

if ($aula['salStatus'] == 'Manutenção') {

    $statusTexto = 'Manutenção';

    $statusClasse = 'bg-danger';

} else {

    $statusTexto = 'Em uso';

    $statusClasse = 'bg-warning text-dark';
}

?>

<span class="badge <?= $statusClasse; ?>">

    <?= $statusTexto; ?>

</span>

</td>
 
 
 
 
<?php endwhile; ?>
 
<?php else : ?>
 
<tr>
 
<td colspan="5"
    class="text-center text-muted p-4">
 
Nenhuma aula encontrada
 
</td>
 
</tr>
 
<?php endif; ?>
 
</tbody>
 
</table>
 
</div>
 
</div>
 
</section>
 
</div>
 
</div>
 
</main>
 
<?php include("components/footer.php"); ?>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>