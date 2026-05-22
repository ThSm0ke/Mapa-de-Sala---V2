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

$old = $_SESSION['old'] ?? [];

unset($_SESSION['old']);

$tipoSalaEditar = null;


/* =========================================
   CADASTRAR
========================================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {

    $numero = intval($_POST['salNumero']);

    $capacidade = intval($_POST['salCapacidade']);

    $tipo = intval($_POST['tipCod']);

    $status = $_POST['salStatus'];

    $observacoes = trim($_POST['salObservacoes']);

    $_SESSION['old'] = $_POST;


    /* =========================================
       VALIDAÇÕES
    ========================================= */

    // SALA ENTRE 1 E 20

    if ($numero < 1 || $numero > 20) {

        header(
            "Location: salas.php?item=cadastro&active=salas&msg=O número da sala deve ser entre 1 e 20&tipo=erro"
        );

        exit;
    }

    // CAPACIDADE MAIOR QUE 0

    if ($capacidade <= 0) {

        header(
            "Location: salas.php?item=cadastro&active=salas&msg=A capacidade deve ser maior que zero&tipo=erro"
        );

        exit;
    }

    // VERIFICA DUPLICIDADE

    $sqlVerifica = "
    SELECT salCod
    FROM sala
    WHERE salNumero = ?
    ";

    $stmtVerifica = $conexao->prepare($sqlVerifica);

    $stmtVerifica->bind_param(
        "i",
        $numero
    );

    $stmtVerifica->execute();

    $resultVerifica = $stmtVerifica->get_result();

    if ($resultVerifica->num_rows > 0) {

        header(
            "Location: salas.php?item=cadastro&active=salas&msg=Já existe uma sala com esse número&tipo=erro"
        );

        exit;
    }

    /* =========================================
       CADASTRA
    ========================================= */

    $sql = "
    INSERT INTO sala
    (
        salNumero,
        salCapacidade,
        tipCod,
        salStatus,
        salObservacoes
    )
 
    VALUES
    (
        ?, ?, ?, ?, ?
    )
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iiiss",
        $numero,
        $capacidade,
        $tipo,
        $status,
        $observacoes
    );

    $stmt->execute();

    unset($_SESSION['old']);

    header(
        "Location: salas.php?item=lista&active=salas&msg=Sala cadastrada com sucesso&tipo=sucesso"
    );

    exit;
}


/* =========================================
   CADASTRAR TIPO DE SALA
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['cadastrarTipo'])
) {

    $tipNome = trim($_POST['tipNome']);

    $sql = "
    INSERT INTO tipo_de_sala
    (
        tipNome
    )
 
    VALUES
    (
        ?
    )
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "s",
        $tipNome
    );

    $stmt->execute();

    header(
        "Location: salas.php?item=cadastro&active=salas&msg=Tipo De Sala Cadastrado com sucesso&tipo=sucesso"
    );

    exit;
}

/* =========================================
   EDITAR
========================================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar'])) {

    $codigo = intval($_POST['salCod']);

    $numero = intval($_POST['salNumero']);

    $capacidade = intval($_POST['salCapacidade']);

    $tipo = intval($_POST['tipCod']);

    $status = $_POST['salStatus'];

    $observacoes = trim($_POST['salObservacoes']);

    $_SESSION['old'] = $_POST;

    /* =========================================
       VALIDAÇÕES
    ========================================= */

    // SALA ENTRE 1 E 20

    if ($numero < 1 || $numero > 20) {

        header(
            "Location: salas.php?item=editar&id=$codigo&active=salas&msg=O número da sala deve ser entre 1 e 20&tipo=erro"
        );

        exit;
    }

    // CAPACIDADE MAIOR QUE 0

    if ($capacidade <= 0) {

        header(
            "Location: salas.php?item=editar&id=$codigo&active=salas&msg=A capacidade deve ser maior que zero&tipo=erro"
        );

        exit;
    }

    // VERIFICA DUPLICIDADE

    $sqlVerifica = "
    SELECT salCod
    FROM sala
    WHERE salNumero = ?
    AND salCod != ?
    ";

    $stmtVerifica = $conexao->prepare($sqlVerifica);

    $stmtVerifica->bind_param(
        "ii",
        $numero,
        $codigo
    );

    $stmtVerifica->execute();

    $resultVerifica = $stmtVerifica->get_result();

    if ($resultVerifica->num_rows > 0) {

        header(
            "Location: salas.php?item=editar&id=$codigo&active=salas&msg=Já existe uma sala com esse número&tipo=erro"
        );

        exit;
    }

    /* =========================================
       ATUALIZA
    ========================================= */

    $sql = "
    UPDATE sala SET
 
        salNumero = ?,
        salCapacidade = ?,
        tipCod = ?,
        salStatus = ?,
        salObservacoes = ?
 
    WHERE salCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "iiissi",
        $numero,
        $capacidade,
        $tipo,
        $status,
        $observacoes,
        $codigo
    );

    $stmt->execute();

    unset($_SESSION['old']);

    header(
        "Location: salas.php?item=lista&active=salas&msg=Sala atualizada com sucesso&tipo=sucesso"
    );

    exit;
}


/* =========================================
   EDITAR TIPO DE SALA
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['editarTipoSalvar'])
) {

    $tipCod = intval($_POST['tipCod']);

    $tipNome = trim($_POST['tipNome']);

    $sql = "
    UPDATE tipo_de_sala SET
 
        tipNome = ?
 
    WHERE tipCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "si",
        $tipNome,
        $tipCod
    );

    $stmt->execute();

    header(
        "Location: salas.php?item=cadastro&active=salas&msg=Tipo De Sala atualizado com sucesso&tipo=sucesso"
    );

    exit;
}

/* =========================================
   EXCLUIR
========================================= */

if ($item == 'excluir' && isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "
    DELETE FROM sala
    WHERE salCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header(
        "Location: salas.php?item=lista&active=salas&msg=Sala removida com sucesso&tipo=sucesso"
    );
    exit;
}

/* =========================================
   EXCLUIR TIPO DE SALA
========================================= */

if (isset($_GET['excluirTipo'])) {

    $tipCod = intval($_GET['excluirTipo']);

    $sql = "
    DELETE FROM tipo_de_sala
    WHERE tipCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $tipCod
    );

    $stmt->execute();

    header(
        "Location: salas.php?item=cadastro&active=salas&msg=Tipo De Sala removido com sucesso&tipo=sucesso"
    );

    exit;
}


/* =========================================
   EDITANDO
========================================= */

$salaEditar = null;

if ($item == 'editar' && isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "
    SELECT *
    FROM sala
    WHERE salCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $resultEdit = $stmt->get_result();

    $salaEditar = $resultEdit->fetch_assoc();
}

/* =========================================
   EDITANDO TIPO DE SALA
========================================= */

if (isset($_GET['editarTipo'])) {

    $tipCod = intval($_GET['editarTipo']);

    $sql = "
    SELECT *
    FROM tipo_de_sala
    WHERE tipCod = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $tipCod
    );

    $stmt->execute();

    $resultTipoEdit = $stmt->get_result();

    $tipoSalaEditar = $resultTipoEdit->fetch_assoc();
}


/* =========================================
   TIPOS DE SALA
========================================= */

$sqlTipos = "
SELECT *
FROM tipo_de_sala
ORDER BY tipNome ASC
";

$resultTipos = $conexao->query($sqlTipos);

/* =========================================
   LISTAGEM
========================================= */

$dataHoje = date('Y-m-d');

$sqlSalas = "

SELECT DISTINCT
 
    sala.*,
    tipo_de_sala.tipNome,

    CASE
        WHEN sala.salStatus = 'Manutenção'
            THEN 'Manutenção'

        WHEN horarios.salCod IS NOT NULL
            THEN 'Ocupada'

        ELSE 'Disponível'
    END AS statusAtual

FROM sala

LEFT JOIN tipo_de_sala
ON sala.tipCod = tipo_de_sala.tipCod

LEFT JOIN horarios
ON sala.salCod = horarios.salCod
AND horarios.horDia = '$dataHoje'

WHERE 1=1

";

/* FILTRO SALA */

if (!empty($_GET['filtroSala'])) {

    $numero = $_GET['filtroSala'];

    $sqlSalas .= "
    AND sala.salNumero LIKE '%$numero%'
    ";
}

/* FILTRO TIPO */

if (!empty($_GET['filtroTipo'])) {

    $tipo = intval($_GET['filtroTipo']);

    $sqlSalas .= "
    AND sala.tipCod = $tipo
    ";
}

/* FILTRO STATUS */

if (!empty($_GET['filtroStatus'])) {

    $status = $_GET['filtroStatus'];

    $sqlSalas .= "

    AND (

        CASE

            WHEN sala.salStatus = 'Manutenção'
                THEN 'Manutenção'

            WHEN horarios.salCod IS NOT NULL
                THEN 'Ocupada'

            ELSE 'Disponível'

        END

    ) = '$status'

    ";
}

$sqlSalas .= "

ORDER BY sala.salNumero ASC

";

$resultSalas = $conexao->query($sqlSalas);

if (!$resultSalas) {

    die("Erro SQL: " . $conexao->error);
}

$totalSalas = $resultSalas->num_rows;
?>

<!doctype html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Salas</title>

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

                                <i class="bi bi-door-open"></i>
                                Salas

                            </h4>

                            <small class="text-muted">

                                Total: <?= $totalSalas; ?> salas

                            </small>

                        </div>

                        <a href="salas.php?item=cadastro&active=salas"
                            class="btn app-btn-primary">

                            <i class="bi bi-plus-circle"></i>
                            Nova Sala

                        </a>

                    </div>


                    <?php if (!empty($msg)) : ?>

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

                    <?php if ($item == 'cadastro' || $item == 'editar') : ?>

                        <div class="app-card p-4 mb-4">

                            <h5 class="mb-4">

                                <?= ($item == 'cadastro')
                                    ? 'Cadastrar Sala'
                                    : 'Editar Sala'; ?>

                            </h5>

                            <form method="POST">

                                <?php if ($item == 'editar') : ?>

                                    <input type="hidden"
                                        name="salCod"
                                        value="<?= $salaEditar['salCod']; ?>">

                                <?php endif; ?>

                                <div class="row g-3">

                                    <!-- NÚMERO -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Número da Sala

                                        </label>

                                        <input type="number"
                                            min="1"
                                            max="20"
                                            name="salNumero"
                                            class="form-control"
                                            required

                                            value="<?= htmlspecialchars($old['salNumero'] ?? $salaEditar['salNumero'] ?? ''); ?>">

                                    </div>

                                    <!-- CAPACIDADE -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Capacidade

                                        </label>

                                        <input type="number"
                                            min="1"
                                            name="salCapacidade"
                                            class="form-control"
                                            required

                                            value="<?= htmlspecialchars($old['salCapacidade'] ?? $salaEditar['salCapacidade'] ?? ''); ?>">

                                    </div>

                                    <!-- TIPO -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Tipo

                                        </label>

                                        <select name="tipCod"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Selecione

                                            </option>

                                            <?php while ($tipo = $resultTipos->fetch_assoc()) : ?>

                                                <option value="<?= $tipo['tipCod']; ?>"

                                                    <?= (($old['tipCod']
                                                        ?? $salaEditar['tipCod']
                                                        ?? '') == $tipo['tipCod'])

                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($tipo['tipNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- STATUS -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Status

                                        </label>

                                        <select name="salStatus"
                                            class="form-select">


                                            <option value="Disponível"

                                                <?= (($old['salStatus']
                                                    ?? $salaEditar['salStatus']
                                                    ?? '') == 'Disponível')

                                                    ? 'selected'
                                                    : '';   ?>>

                                                Disponível

                                            </option>

                                            <!-- O STATUS DE SALA "OCUPADA" FOI REMOVIDO TEMPORARIAMENTE PARA TESTES -->

                                            <option value="Manutenção"

                                                <?= (($old['salStatus']
                                                    ?? $salaEditar['salStatus']
                                                    ?? '') == 'Manutenção')

                                                    ? 'selected'
                                                    : ''; ?>>

                                                Manutenção

                                            </option>


                                        </select>

                                    </div>

                                    <!-- OBSERVAÇÕES -->

                                    <div class="col-12">

                                        <label class="form-label">

                                            Observações

                                        </label>

                                        <textarea name="salObservacoes"
                                            class="form-control"
                                            rows="4"><?= htmlspecialchars($old['salObservacoes'] ?? $salaEditar['salObservacoes'] ?? '');    ?></textarea>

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

                                    <a href="salas.php?item=lista&active=salas"
                                        class="btn btn-secondary">

                                        Cancelar

                                    </a>

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTipoSala">

                                        <i class="bi bi-plus-circle"></i>

                                        Novo Tipo

                                    </button>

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
                                    value="salas">

                                <div class="row g-3">

                                    <!-- NÚMERO -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Sala

                                        </label>

                                        <input type="text"
                                            name="filtroSala"
                                            class="form-control"
                                            placeholder="Número da sala"

                                            value="<?= $_GET['filtroSala'] ?? ''; ?>">

                                    </div>

                                    <!-- TIPO -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Tipo

                                        </label>

                                        <select name="filtroTipo"
                                            class="form-select">

                                            <option value="">

                                                Todos

                                            </option>

                                            <?php

                                            $sqlTiposFiltro = "
SELECT *
FROM tipo_de_sala
ORDER BY tipNome ASC
";

                                            $resultTiposFiltro = $conexao->query($sqlTiposFiltro);

                                            while ($tipoFiltro = $resultTiposFiltro->fetch_assoc()) :

                                            ?>

                                                <option value="<?= $tipoFiltro['tipCod']; ?>"

                                                    <?= (($_GET['filtroTipo'] ?? '') == $tipoFiltro['tipCod'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($tipoFiltro['tipNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>

                                    <!-- STATUS -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Status

                                        </label>

                                        <select name="filtroStatus"
                                            class="form-select">

                                            <option value="">

                                                Todos

                                            </option>

                                            <option value="Disponível">

                                                Disponível

                                            </option>

                                            <option value="Ocupada">

                                                Ocupada

                                            </option>

                                            <option value="Manutenção">

                                                Manutenção

                                            </option>

                                        </select>

                                    </div>

                                    <!-- BOTÕES -->

                                    <div class="col-md-3 d-flex align-items-end gap-2">

                                        <button class="btn app-btn-primary w-100">

                                            <i class="bi bi-search"></i>

                                            Filtrar

                                        </button>

                                        <a href="salas.php?item=lista&active=salas"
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

                                            <th>Sala</th>
                                            <th>Capacidade</th>
                                            <th>Tipo</th>
                                            <th>Status</th>
                                            <th>Observações</th>
                                            <th class="text-end">Ações</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php if ($totalSalas > 0) : ?>

                                            <?php while ($sala = $resultSalas->fetch_assoc()) : ?>

                                                <tr>

                                                    <!-- SALA -->

                                                    <td>

                                                        <div class="fw-bold">

                                                            Sala <?= htmlspecialchars($sala['salNumero']); ?>

                                                        </div>

                                                        <small class="text-muted">

                                                            #<?= $sala['salCod']; ?>

                                                        </small>

                                                    </td>

                                                    <!-- CAPACIDADE -->

                                                    <td>

                                                        <?= $sala['salCapacidade']; ?> alunos

                                                    </td>

                                                    <!-- TIPO -->

                                                    <td>

                                                        <span class="badge bg-primary-subtle text-primary">

                                                            <?= htmlspecialchars($sala['tipNome']); ?>

                                                        </span>

                                                    </td>


                                                    <!-- STATUS -->

                                                    <td>

                                                        <?php

                                                        $status = trim($sala['statusAtual']);

                                                        $classe = 'bg-secondary text-white';

                                                        if ($status == 'Disponível') {

                                                            $classe = 'bg-success text-white';
                                                        } elseif ($status == 'Ocupada') {

                                                            $classe = 'bg-danger text-white';
                                                        } elseif ($status == 'Manutenção') {

                                                            $classe = 'bg-warning text-dark';
                                                        }

                                                        ?>


                                                        <span class="badge <?= $classe; ?>">

                                                            <?= $status; ?>

                                                        </span>


                                                    </td>

                                                    <!-- OBS -->

                                                    <td>

                                                        <?= !empty($sala['salObservacoes'])
                                                            ? htmlspecialchars($sala['salObservacoes'])
                                                            : '---'; ?>

                                                    </td>

                                                    <!-- AÇÕES -->

                                                    <td class="text-end">

                                                        <a href="salas.php?item=editar&id=<?= $sala['salCod']; ?>&active=salas"
                                                            class="btn btn-sm btn-outline-primary">

                                                            <i class="bi bi-pencil"></i>

                                                        </a>

                                                        <a href="salas.php?item=excluir&id=<?= $sala['salCod']; ?>&active=salas"
                                                            class="btn btn-sm btn-outline-danger"

                                                            onclick="return confirm('Excluir sala?')">

                                                            <i class="bi bi-trash"></i>

                                                        </a>

                                                    </td>

                                                </tr>

                                            <?php endwhile; ?>

                                        <?php else : ?>

                                            <tr>

                                                <td colspan="6"
                                                    class="text-center text-muted p-4">

                                                    Nenhuma sala cadastrada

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


    <!-- MODAL TIPO DE SALA -->

    <div class="modal fade"
        id="modalTipoSala"
        tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="bi bi-grid"></i>

                        Gerenciar Tipos de Sala

                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <form method="POST">

                        <?php if ($tipoSalaEditar) : ?>

                            <input type="hidden"
                                name="tipCod"
                                value="<?= $tipoSalaEditar['tipCod']; ?>">

                        <?php endif; ?>

                        <div class="mb-3">

                            <label class="form-label">

                                Tipo de Sala

                            </label>

                            <input type="text"
                                name="tipNome"
                                class="form-control"
                                required

                                value="<?= $tipoSalaEditar['tipNome'] ?? ''; ?>">

                        </div>

                        <button type="submit"

                            name="<?= $tipoSalaEditar
                                        ? 'editarTipoSalvar'
                                        : 'cadastrarTipo'; ?>"

                            class="btn app-btn-primary">

                            <i class="bi bi-save"></i>

                            <?= $tipoSalaEditar
                                ? 'Salvar Alterações'
                                : 'Cadastrar Tipo'; ?>

                        </button>

                        <?php if ($tipoSalaEditar) : ?>

                            <a href="salas.php?item=cadastro&active=salas"
                                class="btn btn-secondary">

                                Cancelar

                            </a>

                        <?php endif; ?>

                    </form>

                    <hr>

                    <?php

                    $sqlListaTipos = "
 
SELECT *
 
FROM tipo_de_sala
 
ORDER BY tipNome ASC
 
";

                    $resultListaTipos = $conexao->query($sqlListaTipos);

                    ?>

                    <div class="list-group">

                        <?php while ($tipoItem = $resultListaTipos->fetch_assoc()) : ?>

                            <div class="list-group-item d-flex justify-content-between align-items-center">

                                <div>

                                    <div class="fw-semibold">

                                        <?= htmlspecialchars($tipoItem['tipNome']); ?>

                                    </div>

                                    <small class="text-muted">

                                        #<?= $tipoItem['tipCod']; ?>

                                    </small>

                                </div>

                                <div class="d-flex gap-2">

                                    <!-- EDITAR -->

                                    <a href="salas.php?item=cadastro&active=salas&editarTipo=<?= $tipoItem['tipCod']; ?>"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <!-- EXCLUIR -->

                                    <a href="salas.php?item=cadastro&active=salas&excluirTipo=<?= $tipoItem['tipCod']; ?>"
                                        class="btn btn-sm btn-outline-danger"

                                        onclick="return confirm('Excluir tipo?')">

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


    <?php if ($tipoSalaEditar) : ?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                let modalTipo = new bootstrap.Modal(
                    document.getElementById('modalTipoSala')
                );

                modalTipo.show();

            });
        </script>

    <?php endif; ?>

</body>

</html>