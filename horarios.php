<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {

    header("Location: index.php");

    exit;
}

include("../assets/config/conexao.php");

$item = $_GET['item'] ?? 'lista';

$mensagem = $_GET['msg'] ?? '';
$tipo = $_GET['tipo'] ?? '';


$formData = $_SESSION['formData'] ?? [
    'turCod' => '',
    'salCod' => '',
    'docCodigo' => '',
    'horDia' => '',
    'perCodigo' => ''
];

unset($_SESSION['formData']);



/* =========================================
   CADASTRAR
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['cadastrar'])
) {

    $turma = intval($_POST['turCod']);
    $sala = intval($_POST['salCod']);
    $docente = intval($_POST['docCodigo']);
    // $dia = trim($_POST['horDia']);
    $dia = DATE('Y-m-d', strtotime($_POST['horDia']));
    $periodo = intval($_POST['perCodigo']);

    /* =========================================
       VERIFICA PERÍODO DA TURMA
    ========================================= */

    $sqlTurma = "
    SELECT perCodigo
    FROM turmas
    WHERE turCod = ?
    ";

    $stmtTurma = $conexao->prepare($sqlTurma);

    $stmtTurma->bind_param("i", $turma);

    $stmtTurma->execute();

    $resultTurma = $stmtTurma->get_result();

    $dadosTurma = $resultTurma->fetch_assoc();

    if ($dadosTurma['perCodigo'] != $periodo) {

        $_SESSION['formData'] = $_POST;

        header(
            "Location: horarios.php?item=cadastro&active=horarios&tipo=erro&msg=" .
                urlencode("O período selecionado não pertence à turma.")
        );

        exit;
    }

    /* =========================================
       VERIFICA STATUS DA SALA
    ========================================= */

    $sqlSala = "
    SELECT salStatus
    FROM sala
    WHERE salCod = ?
    ";

    $stmtSala = $conexao->prepare($sqlSala);

    $stmtSala->bind_param("i", $sala);

    $stmtSala->execute();

    $resultSala = $stmtSala->get_result();

    $dadosSala = $resultSala->fetch_assoc();

    if ($dadosSala['salStatus'] != 'Disponível') {

        $_SESSION['formData'] = $_POST;

        header(
            "Location: horarios.php?item=cadastro&active=horarios&tipo=erro&msg=" .
                urlencode("A sala não está disponível.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE SALA
    ========================================= */


    // echo $dia . "<br>";
    // echo $periodo . "<br>";
    // echo $sala . "<br>";
    // exit;



    // $sqlSalaConflito = "
    // SELECT horCod
    // FROM horarios
    // WHERE DATE (horDia) = ?
    // AND perCodigo = ?
    // AND salCod = ?
    // ";


    $sqlSalaConflito = "
SELECT horCod
FROM horarios
WHERE DATE(horDia) = ?
AND perCodigo = ?
AND salCod = ?
";






    $stmtSalaConflito = $conexao->prepare($sqlSalaConflito);

    $stmtSalaConflito->bind_param(
        "sii",
        $dia,
        $periodo,
        $sala
    );

    $stmtSalaConflito->execute();

    if ($stmtSalaConflito->get_result()->num_rows > 0) {

          $_SESSION['formData'] = $_POST;

        header(
            "Location: horarios.php?item=cadastro&active=horarios&tipo=erro&msg=" .
                urlencode("Sala já ocupada neste período.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE DOCENTE
    ========================================= */

    $sqlDocente = "
    SELECT horCod
    FROM horarios
    WHERE horDia = ?
    AND perCodigo = ?
    AND docCodigo = ?
    ";

    $stmtDocente = $conexao->prepare($sqlDocente);

    $stmtDocente->bind_param(
        "sii",
        $dia,
        $periodo,
        $docente
    );

    $stmtDocente->execute();

    if ($stmtDocente->get_result()->num_rows > 0) {

        $_SESSION['formData'] = $_POST;

        header(
            "Location: horarios.php?item=cadastro&active=horarios&tipo=erro&msg=" .
                urlencode("Docente já possui horário neste período.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE TURMA
    ========================================= */

    $sqlTurmaConflito = "
    SELECT horCod
    FROM horarios
    WHERE horDia = ?
    AND perCodigo = ?
    AND turCod = ?
    ";

    $stmtTurmaConflito = $conexao->prepare($sqlTurmaConflito);

    $stmtTurmaConflito->bind_param(
        "sii",
        $dia,
        $periodo,
        $turma
    );

    $stmtTurmaConflito->execute();

    if ($stmtTurmaConflito->get_result()->num_rows > 0) {

        $_SESSION['formData'] = $_POST;

        header(
            "Location: horarios.php?item=cadastro&active=horarios&tipo=erro&msg=" .
                urlencode("Turma já possui horário neste período.")
        );

        exit;
    }

    /* =========================================
       CADASTRAR
    ========================================= */

    $sql = "
    INSERT INTO horarios
    (
        turCod,
        salCod,
        docCodigo,
        horDia,
        perCodigo
    )
 
    VALUES
    (
        ?, ?, ?, ?, ?
    )
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iissi",
        $turma,
        $sala,
        $docente,
        $dia,
        $periodo
    );

    $stmt->execute();

    header(
        "Location: horarios.php?item=lista&active=horarios&tipo=sucesso&msg=" .
            urlencode("Horário cadastrado com sucesso!")
    );

    exit;
}


/* =========================================
   EDITAR
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['editar'])
) {

    $codigo = intval($_POST['horCod']);

    $turma = intval($_POST['turCod']);

    $sala = intval($_POST['salCod']);

    $docente = intval($_POST['docCodigo']);

    $dia = trim($_POST['horDia']);

    $periodo = intval($_POST['perCodigo']);

    /* =========================================
       VERIFICA PERÍODO DA TURMA
    ========================================= */

    $sqlTurma = "
    SELECT perCodigo
    FROM turmas
    WHERE turCod = ?
    ";

    $stmtTurma = $conexao->prepare($sqlTurma);

    $stmtTurma->bind_param(
        "i",
        $turma
    );

    $stmtTurma->execute();

    $dadosTurma = $stmtTurma
        ->get_result()
        ->fetch_assoc();

    if ($dadosTurma['perCodigo'] != $periodo) {

        header(
            "Location: horarios.php?item=editar&id=$codigo&active=horarios&tipo=erro&msg=" .
                urlencode("O período não pertence à turma.")
        );

        exit;
    }

    /* =========================================
       STATUS DA SALA
    ========================================= */

    $sqlSala = "
    SELECT salStatus
    FROM sala
    WHERE salCod = ?
    ";

    $stmtSala = $conexao->prepare($sqlSala);

    $stmtSala->bind_param(
        "i",
        $sala
    );

    $stmtSala->execute();

    $dadosSala = $stmtSala
        ->get_result()
        ->fetch_assoc();

    if ($dadosSala['salStatus'] != 'Disponível') {

        header(
            "Location: horarios.php?item=editar&id=$codigo&active=horarios&tipo=erro&msg=" .
                urlencode("Sala indisponível.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE SALA
    ========================================= */

    // $sqlSalaConflito = "
    // SELECT horCod
    // FROM horarios
    // WHERE horDia = ?
    // AND perCodigo = ?
    // AND salCod = ?
    // AND horCod != ?
    // ";

    $sqlSalaConflito = "
SELECT horCod
FROM horarios
WHERE DATE(horDia) = ?
AND perCodigo = ?
AND salCod = ?
AND horCod != ?
";




    $stmtSalaConflito = $conexao->prepare($sqlSalaConflito);

    $stmtSalaConflito->bind_param(
        "siii",
        $dia,
        $periodo,
        $sala,
        $codigo
    );

    $stmtSalaConflito->execute();

    if ($stmtSalaConflito->get_result()->num_rows > 0) {

        header(
            "Location: horarios.php?item=editar&id=$codigo&active=horarios&tipo=erro&msg=" .
                urlencode("Sala já ocupada.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE DOCENTE
    ========================================= */

    $sqlDocenteConflito = "
    SELECT horCod
    FROM horarios
    WHERE horDia = ?
    AND perCodigo = ?
    AND docCodigo = ?
    AND horCod != ?
    ";

    $stmtDocenteConflito = $conexao->prepare($sqlDocenteConflito);

    $stmtDocenteConflito->bind_param(
        "siii",
        $dia,
        $periodo,
        $docente,
        $codigo
    );

    $stmtDocenteConflito->execute();

    if ($stmtDocenteConflito->get_result()->num_rows > 0) {

        header(
            "Location: horarios.php?item=editar&id=$codigo&active=horarios&tipo=erro&msg=" .
                urlencode("Docente já possui horário.")
        );

        exit;
    }

    /* =========================================
       CONFLITO DE TURMA
    ========================================= */

    $sqlTurmaConflito = "
    SELECT horCod
    FROM horarios
    WHERE horDia = ?
    AND perCodigo = ?
    AND turCod = ?
    AND horCod != ?
    ";

    $stmtTurmaConflito = $conexao->prepare($sqlTurmaConflito);

    $stmtTurmaConflito->bind_param(
        "siii",
        $dia,
        $periodo,
        $turma,
        $codigo
    );

    $stmtTurmaConflito->execute();

    if ($stmtTurmaConflito->get_result()->num_rows > 0) {

        header(
            "Location: horarios.php?item=editar&id=$codigo&active=horarios&tipo=erro&msg=" .
                urlencode("Turma já possui horário.")
        );

        exit;
    }

    /* =========================================
       UPDATE
    ========================================= */

    $sql = "
    UPDATE horarios SET
 
        turCod = ?,
        salCod = ?,
        docCodigo = ?,
        horDia = ?,
        perCodigo = ?
 
    WHERE horCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iiisii",
        $turma,
        $sala,
        $docente,
        $dia,
        $periodo,
        $codigo
    );

    $stmt->execute();

    header(
        "Location: horarios.php?item=lista&active=horarios&tipo=sucesso&msg=" .
            urlencode("Horário atualizado com sucesso!")
    );

    exit;
}


/* =========================================
   EXCLUIR
========================================= */

if (
    $item == 'excluir'
    && isset($_GET['id'])
) {

    $id = intval($_GET['id']);

    $sql = "
    DELETE FROM horarios
    WHERE horCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header(
        "Location: horarios.php?item=lista&active=horarios&tipo=sucesso&msg=" .
            urlencode("Horário excluído com sucesso!")
    );

    exit;
}

/* =========================================
   EDITANDO
========================================= */

$horarioEditar = null;

if (
    $item == 'editar'
    && isset($_GET['id'])
) {

    $id = intval($_GET['id']);

    $sql = "
    SELECT *
    FROM horarios
    WHERE horCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $resultEdit = $stmt->get_result();

    $horarioEditar = $resultEdit->fetch_assoc();
}

/* =========================================
   TURMAS
========================================= */

$sqlTurmas = "
SELECT *
FROM turmas
ORDER BY turNome ASC
";

$resultTurmas = $conexao->query($sqlTurmas);

/* =========================================
   SALAS
========================================= */

$sqlSalas = "
SELECT *
FROM sala
ORDER BY salNumero ASC
";

$resultSalas = $conexao->query($sqlSalas);

/* =========================================
   DOCENTES
========================================= */

$sqlDocentes = "
SELECT *
FROM docentes
ORDER BY docNome ASC
";

$resultDocentes = $conexao->query($sqlDocentes);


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

$sqlHorarios = "
 
SELECT
 
    horarios.*,
 
    turmas.turNome,
 
    sala.salNumero,
 
    docentes.docNome,
 
   periodo.perNome
 
 
 
 
FROM horarios
 
LEFT JOIN turmas
ON horarios.turCod = turmas.turCod
 
LEFT JOIN sala
ON horarios.salCod = sala.salCod
 
LEFT JOIN docentes
ON horarios.docCodigo = docentes.docCodigo
 
 
LEFT JOIN periodo
ON horarios.perCodigo = periodo.perCodigo
 

WHERE 1=1
 
";

/* =========================================
   FILTROS
========================================= */

if (!empty($_GET['filtroTurma'])) {

    $turma = intval($_GET['filtroTurma']);

    $sqlHorarios .= "
    AND horarios.turCod = $turma
    ";
}

if (!empty($_GET['filtroSala'])) {

    $sala = intval($_GET['filtroSala']);

    $sqlHorarios .= "
    AND horarios.salCod = $sala
    ";
}

if (!empty($_GET['filtroProfessor'])) {

    $professor = intval($_GET['filtroProfessor']);

    $sqlHorarios .= "
    AND horarios.docCodigo = $professor
    ";
}

if (!empty($_GET['filtroDia'])) {

    $dia = $_GET['filtroDia'];

    $sqlHorarios .= "
    AND horarios.horDia = '$dia'
    ";
}

/* =========================================
   ORDENAÇÃO
========================================= */

$sqlHorarios .= "
 
ORDER BY
 
    horarios.horDia ASC
 
";

/* =========================================
   EXECUTA
========================================= */

$resultHorarios = $conexao->query($sqlHorarios);

if (!$resultHorarios) {

    die("Erro SQL: " . $conexao->error);
}

$totalHorarios = $resultHorarios->num_rows;

?>

<!doctype html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Horários</title>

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

                                <i class="bi bi-calendar-week"></i>

                                Horários

                            </h4>

                            <small class="text-muted">

                                Total: <?= $totalHorarios; ?> horários

                            </small>

                        </div>

                        <a href="horarios.php?item=cadastro&active=horarios"
                            class="btn app-btn-primary">

                            <i class="bi bi-plus-circle"></i>

                            Novo Horário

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

                    <?php if ($item == 'cadastro' || $item == 'editar') : ?>

                        <div class="app-card p-4 mb-4">

                            <h5 class="mb-4">

                                <?= ($item == 'cadastro')
                                    ? 'Cadastrar Horário'
                                    : 'Editar Horário'; ?>

                            </h5>

                            <form method="POST">

                                <?php if ($item == 'editar') : ?>

                                    <input type="hidden"
                                        name="horCod"
                                        value="<?= $horarioEditar['horCod']; ?>">

                                <?php endif; ?>

                                <div class="row g-3">

                                    <!-- TURMA -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Turma

                                        </label>

                                        <select name="turCod"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Selecione

                                            </option>

                                            <?php while ($turma = $resultTurmas->fetch_assoc()) : ?>

                                                <option value="<?= $turma['turCod']; ?>"

                                                    <?= (($horarioEditar['turCod'] ?? $formData['turCod'] ?? '') == $turma['turCod'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($turma['turNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- SALA -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Sala

                                        </label>

                                        <select name="salCod"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Selecione

                                            </option>

                                            <?php while ($sala = $resultSalas->fetch_assoc()) : ?>

                                                <option value="<?= $sala['salCod']; ?>"

                                                    <?= (($horarioEditar['salCod'] ?? $formData['salCod'] ?? '') == $sala['salCod'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    Sala <?= htmlspecialchars($sala['salNumero']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- DOCENTE -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Professor

                                        </label>

                                        <select name="docCodigo"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Selecione

                                            </option>

                                            <?php while ($docente = $resultDocentes->fetch_assoc()) : ?>

                                                <option value="<?= $docente['docCodigo']; ?>"

                                                    <?= (($horarioEditar['docCodigo'] ?? $formData['docCodigo'] ?? '') == $docente['docCodigo'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($docente['docNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- DIA -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Dia

                                        </label>


                                        <input type="date"
                                            name="horDia"
                                            class="form-control"
                                            required

                                            value="<?= $horarioEditar['horDia'] ?? $formData['horDia'] ?? ''; ?>">

                                    </div>

                                    <!-- PERÍODO -->

                                    <div class="col-md-4">

                                        <label class="form-label">
                                            Período
                                        </label>

                                        <select name="perCodigo"
                                            class="form-select"
                                            required>

                                            <option value="">
                                                Selecione
                                            </option>

                                            <?php while ($periodo = $resultPeriodos->fetch_assoc()) : ?>

                                                <option value="<?= $periodo['perCodigo']; ?>"

                                                    <?= (($horarioEditar['perCodigo'] ?? $formData['perCodigo'] ?? '') == $periodo['perCodigo'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($periodo['perNome']); ?>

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

                                    <a href="horarios.php?item=lista&active=horarios"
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
                                    value="horarios">

                                <div class="row g-3">

                                    <!-- TURMA -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Turma

                                        </label>

                                        <select name="filtroTurma"
                                            class="form-select">

                                            <option value="">

                                                Todas

                                            </option>

                                            <?php

                                            $sqlTurmasFiltro = "
SELECT *
FROM turmas
ORDER BY turNome ASC
";

                                            $resultTurmasFiltro = $conexao->query($sqlTurmasFiltro);

                                            while ($turmaFiltro = $resultTurmasFiltro->fetch_assoc()) :

                                            ?>

                                                <option value="<?= $turmaFiltro['turCod']; ?>"

                                                    <?= (($_GET['filtroTurma'] ?? '') == $turmaFiltro['turCod'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($turmaFiltro['turNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- SALA -->

                                    <div class="col-md-2">

                                        <label class="form-label">

                                            Sala

                                        </label>

                                        <select name="filtroSala"
                                            class="form-select">

                                            <option value="">

                                                Todas

                                            </option>

                                            <?php

                                            $sqlSalasFiltro = "
SELECT *
FROM sala
ORDER BY salNumero ASC
";

                                            $resultSalasFiltro = $conexao->query($sqlSalasFiltro);

                                            while ($salaFiltro = $resultSalasFiltro->fetch_assoc()) :

                                            ?>

                                                <option value="<?= $salaFiltro['salCod']; ?>"

                                                    <?= (($_GET['filtroSala'] ?? '') == $salaFiltro['salCod'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    Sala <?= htmlspecialchars($salaFiltro['salNumero']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- PROFESSOR -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Professor

                                        </label>

                                        <select name="filtroProfessor"
                                            class="form-select">

                                            <option value="">

                                                Todos

                                            </option>

                                            <?php

                                            $sqlDocFiltro = "
SELECT *
FROM docentes
ORDER BY docNome ASC
";

                                            $resultDocFiltro = $conexao->query($sqlDocFiltro);

                                            while ($docFiltro = $resultDocFiltro->fetch_assoc()) :

                                            ?>

                                                <option value="<?= $docFiltro['docCodigo']; ?>"

                                                    <?= (($_GET['filtroProfessor'] ?? '') == $docFiltro['docCodigo'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($docFiltro['docNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- DIA -->

                                    <div class="col-md-2">

                                        <label class="form-label">

                                            Dia

                                        </label>

                                        <input type="date"
                                            name="filtroDia"
                                            class="form-control"

                                            value="<?= $_GET['filtroDia'] ?? ''; ?>">

                                    </div>

                                    <!-- BOTÕES -->

                                    <div class="col-md-2 d-flex align-items-end gap-2">

                                        <button class="btn app-btn-primary w-100">

                                            <i class="bi bi-search"></i>

                                        </button>

                                        <a href="horarios.php?item=lista&active=horarios"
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

                    <?php if ($item == 'lista') : ?>

                        <div class="app-card p-3">

                            <div class="table-responsive">

                                <table class="table align-middle">

                                    <thead>

                                        <tr>

                                            <th>Turma</th>
                                            <th>Sala</th>
                                            <th>Professor</th>
                                            <th>Dia</th>
                                            <th>Período</th>
                                            <th class="text-end">Ações</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php if ($totalHorarios > 0) : ?>

                                            <?php while ($horario = $resultHorarios->fetch_assoc()) : ?>

                                                <tr>

                                                    <!-- TURMA -->

                                                    <td>

                                                        <div class="fw-bold">

                                                            <?= htmlspecialchars($horario['turNome']); ?>

                                                        </div>

                                                    </td>

                                                    <!-- SALA -->

                                                    <td>

                                                        <span class="badge bg-primary">

                                                            Sala <?= htmlspecialchars($horario['salNumero']); ?>

                                                        </span>

                                                    </td>

                                                    <!-- DOCENTE -->

                                                    <td>

                                                        <?= htmlspecialchars($horario['docNome']); ?>

                                                    </td>

                                                    <!-- DIA -->

                                                    <td>

                                                        <?php

                                                        $classeDia = 'bg-secondary';

                                                        if (date('N', strtotime($horario['horDia'])) == 1) {
                                                            $classeDia = 'bg-primary';
                                                        } elseif (date('N', strtotime($horario['horDia'])) == 2) {
                                                            $classeDia = 'bg-success';
                                                        } elseif (date('N', strtotime($horario['horDia'])) == 3) {
                                                            $classeDia = 'bg-danger';
                                                        } elseif (date('N', strtotime($horario['horDia'])) == 4) {
                                                            $classeDia = 'bg-warning text-dark';
                                                        } elseif (date('N', strtotime($horario['horDia'])) == 5) {
                                                            $classeDia = 'bg-info text-dark';
                                                        }

                                                        ?>

                                                        <span class="badge <?= $classeDia; ?>">

                                                            <?= date('d/m/Y', strtotime($horario['horDia'])); ?>

                                                        </span>

                                                    </td>


                                                    <!-- DIA PERIODO-->

                                                    <td>

                                                        <span class="badge bg-dark">

                                                            <?= htmlspecialchars($horario['perNome']); ?>

                                                        </span>

                                                    </td>


                                                    <!-- AÇÕES -->

                                                    <td class="text-end">

                                                        <a href="horarios.php?item=editar&id=<?= $horario['horCod']; ?>&active=horarios"
                                                            class="btn btn-sm btn-outline-primary">

                                                            <i class="bi bi-pencil"></i>

                                                        </a>

                                                        <a href="horarios.php?item=excluir&id=<?= $horario['horCod']; ?>&active=horarios"
                                                            class="btn btn-sm btn-outline-danger"

                                                            onclick="return confirm('Excluir horário?')">

                                                            <i class="bi bi-trash"></i>

                                                        </a>

                                                    </td>

                                                </tr>

                                            <?php endwhile; ?>

                                        <?php else : ?>

                                            <tr>

                                                <td colspan="7"
                                                    class="text-center text-muted p-4">

                                                    Nenhum horário cadastrado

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