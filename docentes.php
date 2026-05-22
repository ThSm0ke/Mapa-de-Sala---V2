<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {

    header("Location: index.php");

    exit;
}

include("../assets/config/conexao.php");

$item = $_GET['item'] ?? 'lista';

$msg = $_GET['msg'] ?? '';

$tipo = $_GET['tipo'] ?? '';


$old = $_SESSION['old'] ?? [];

unset($_SESSION['old']);


$areaEditar = null;




// /* =========================================
//    OLD INPUTS
// ========================================= */

// $old = [];

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//     $old = $_POST;
// }


/* =========================================
   CADASTRAR
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['cadastrar'])
) {

    // SALVA OS DADOS TEMPORARIAMENTE
    $_SESSION['old'] = $_POST;

    $nome = trim($_POST['docNome']);
    $nome = preg_replace('/\s+/', ' ', $nome);

    $horas = intval($_POST['docHoras']);

    $area = intval($_POST['areCodigo']);

    /* =========================================
       VALIDAÇÕES
    ========================================= */

    if (empty($nome)) {

        header(
            "Location: docentes.php?item=cadastro&active=docentes&msg=Informe o nome do docente&tipo=erro"
        );

        exit;
    }

    if ($horas < 1 || $horas > 60) {

        header(
            "Location: docentes.php?item=cadastro&active=docentes&msg=A carga horária deve estar entre 1 e 60 horas&tipo=erro"
        );

        exit;
    }

    if ($area <= 0) {

        header(
            "Location: docentes.php?item=cadastro&active=docentes&msg=Selecione uma área&tipo=erro"
        );

        exit;
    }

    /* =========================================
       VERIFICA DUPLICIDADE
    ========================================= */

    $sqlVerifica = "
    SELECT docCodigo
    FROM docentes
    WHERE docNome = ?
    ";

    $stmtVerifica = $conexao->prepare($sqlVerifica);

    $stmtVerifica->bind_param(
        "s",
        $nome
    );

    $stmtVerifica->execute();

    $resultVerifica = $stmtVerifica->get_result();

    if ($resultVerifica->num_rows > 0) {

        header(
            "Location: docentes.php?item=cadastro&active=docentes&msg=Já existe um docente com esse nome&tipo=erro"
        );

        exit;
    }

    /* =========================================
       CADASTRAR
    ========================================= */

    $sql = "
    INSERT INTO docentes
    (
        docNome,
        docHoras,
        areCodigo
    )
    VALUES
    (
        ?, ?, ?
    )
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "sii",
        $nome,
        $horas,
        $area
    );

    if ($stmt->execute()) {

        // LIMPA OS DADOS APÓS SUCESSO
        unset($_SESSION['old']);

        header(
            "Location: docentes.php?item=lista&active=docentes&msg=Docente cadastrado com sucesso&tipo=sucesso"
        );

        exit;

    } else {

        header(
            "Location: docentes.php?item=cadastro&active=docentes&msg=Erro ao cadastrar docente&tipo=erro"
        );

        exit;
    }
}


/* =========================================
   EDITAR
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['editar'])
) {

    $_SESSION['old'] = $_POST;

    $codigo = intval($_POST['docCodigo']);

    $nome = trim($_POST['docNome']);
    $nome = preg_replace('/\s+/', ' ', $nome);

    $horas = intval($_POST['docHoras']);

    $area = intval($_POST['areCodigo']);

    /* =========================================
       VALIDAÇÕES
    ========================================= */

    if (empty($nome)) {

        header(
            "Location: docentes.php?item=editar&id=$codigo&active=docentes&msg=Informe o nome do docente&tipo=erro"
        );

        exit;
    }

    if ($horas < 1 || $horas > 60) {

        header(
            "Location: docentes.php?item=editar&id=$codigo&active=docentes&msg=A carga horária deve estar entre 1 e 60 horas&tipo=erro"
        );

        exit;
    }

    if ($area <= 0) {

        header(
            "Location: docentes.php?item=editar&id=$codigo&active=docentes&msg=Selecione uma área&tipo=erro"
        );

        exit;
    }

    /* =========================================
       VERIFICA DUPLICIDADE
    ========================================= */

    $sqlVerifica = "
    SELECT docCodigo
    FROM docentes
    WHERE docNome = ?
    AND docCodigo != ?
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

        header(
            "Location: docentes.php?item=editar&id=$codigo&active=docentes&msg=Já existe um docente com esse nome&tipo=erro"
        );

        exit;
    }

    /* =========================================
       ATUALIZAR
    ========================================= */

    $sql = "
    UPDATE docentes SET
 
        docNome = ?,
        docHoras = ?,
        areCodigo = ?
 
    WHERE docCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "siii",
        $nome,
        $horas,
        $area,
        $codigo
    );

    if ($stmt->execute()) {

        unset($_SESSION['old']);

        header(
            "Location: docentes.php?item=lista&active=docentes&msg=Docente atualizado com sucesso&tipo=sucesso"
        );

        exit;

    } else {

        header(
            "Location: docentes.php?item=editar&id=$codigo&active=docentes&msg=Erro ao atualizar docente&tipo=erro"
        );

        exit;
    }
}



/* =========================================
   EDITANDO ÁREA
========================================= */

if (isset($_GET['editarArea'])) {

    $idArea = intval($_GET['editarArea']);

    $sql = "
    SELECT *
    FROM area
    WHERE areCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $idArea
    );

    $stmt->execute();

    $resultAreaEdit = $stmt->get_result();

    $areaEditar = $resultAreaEdit->fetch_assoc();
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
    DELETE FROM docentes
    WHERE docCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header(
        "Location: docentes.php?item=lista&active=docentes&msg=Docente removido com sucesso&tipo=sucesso"
    );

    exit;
}

/* =========================================
    EDITANDO
    ========================================= */

$docenteEditar = null;

if (
    $item == 'editar'
    && isset($_GET['id'])
) {

    $id = intval($_GET['id']);

    $sql = "
    SELECT *
    FROM docentes
    WHERE docCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $resultEdit = $stmt->get_result();

    $docenteEditar = $resultEdit->fetch_assoc();
}

/* =========================================
   ÁREAS
========================================= */

$sqlAreas = "
SELECT *
FROM area
ORDER BY areNome ASC
";

$resultAreas = $conexao->query($sqlAreas);

/* =========================================
   LISTAGEM
========================================= */

$sqlDocentes = "
 
SELECT
 
    docentes.*,
 
    area.areNome
 
FROM docentes
 
LEFT JOIN area
ON docentes.areCodigo = area.areCodigo
 
WHERE 1=1
 
";

if (!empty($_GET['filtroNome'])) {

    $nome = $_GET['filtroNome'];

    $sqlDocentes .= "
    AND docentes.docNome LIKE '%$nome%'
    ";
}

if (!empty($_GET['filtroArea'])) {

    $area = intval($_GET['filtroArea']);

    $sqlDocentes .= "
    AND docentes.areCodigo = $area
    ";
}

if (!empty($_GET['filtroHoras'])) {

    $horas = intval($_GET['filtroHoras']);

    $sqlDocentes .= "
    AND docentes.docHoras >= $horas
    ";
}

$sqlDocentes .= "
 
ORDER BY docentes.docNome ASC
 
";

$resultDocentes = $conexao->query($sqlDocentes);

if (!$resultDocentes) {

    die("Erro SQL: " . $conexao->error);
}

$totalDocentes = $resultDocentes->num_rows;


/* =========================================
   CADASTRAR ÁREA
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['cadastrarArea'])
) {

    $nomeArea = trim($_POST['areNome']);

    $sql = "
    INSERT INTO area
    (
        areNome
    )
 
    VALUES
    (
        ?
    )
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "s",
        $nomeArea
    );

    $stmt->execute();

    header(
        "Location: docentes.php?item=cadastro&active=docentes&msg=Área cadastrada com sucesso&tipo=sucesso"
    );

    exit;
}


/* =========================================
   EDITAR ÁREA
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] == 'POST'
    && isset($_POST['editarAreaSalvar'])
) {

    $codigoArea = intval($_POST['areCodigo']);

    $nomeArea = trim($_POST['areNome']);

    $sql = "
    UPDATE area SET
 
        areNome = ?
 
    WHERE areCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "si",
        $nomeArea,
        $codigoArea
    );

    $stmt->execute();

    header(
        "Location: docentes.php?item=cadastro&active=docentes&msg=Área atualizada com sucesso&tipo=sucesso"
    );

    exit;
}



/* =========================================
   EDITANDO ÁREA
========================================= */

if (isset($_GET['editarArea'])) {

    $idArea = intval($_GET['editarArea']);

    $sql = "
    SELECT *
    FROM area
    WHERE areCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $idArea
    );

    $stmt->execute();

    $resultAreaEdit = $stmt->get_result();

    $areaEditar = $resultAreaEdit->fetch_assoc();
}




/* =========================================
   EXCLUIR ÁREA
========================================= */

if (isset($_GET['excluirArea'])) {

    $idArea = intval($_GET['excluirArea']);

    $sql = "
    DELETE FROM area
    WHERE areCodigo = ?
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "i",
        $idArea
    );

    $stmt->execute();

    header(
        "Location: docentes.php?item=cadastro&active=docentes&msg=Área removida com sucesso&tipo=sucesso"
    );

    exit;
}


?>

<!doctype html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Docentes</title>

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

                                <i class="bi bi-mortarboard"></i>

                                Docentes

                            </h4>

                            <small class="text-muted">

                                Total: <?= $totalDocentes; ?> docentes

                            </small>

                        </div>

                        <a href="docentes.php?item=cadastro&active=docentes"
                            class="btn app-btn-primary">

                            <i class="bi bi-plus-circle"></i>

                            Novo Docente

                        </a>

                    </div>


                    <?php if (!empty($msg)) : ?>

                        <div class="alert <?= ($tipo == 'sucesso')
                                                ? 'alert-success'
                                                : 'alert-danger'; ?> alert-dismissible fade show mb-4">

                            <i class="bi <?= ($tipo == 'sucesso')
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
                                    ? 'Cadastrar Docente'
                                    : 'Editar Docente'; ?>

                            </h5>

                            <form method="POST">

                                <?php if ($item == 'editar') : ?>

                                    <input type="hidden"
                                        name="docCodigo"
                                        value="<?= $docenteEditar['docCodigo']; ?>">

                                <?php endif; ?>

                                <div class="row g-3">

                                    <!-- DOCENTE -->

                                    <div class="col-md-6">

                                        <label class="form-label">

                                            Docente

                                        </label>

                                        <input type="text"
                                            name="docNome"
                                            class="form-control"
                                            required

                                            value="<?= htmlspecialchars($old['docNome'] ?? $docenteEditar['docNome'] ?? ''); ?>">

                                    </div>

                                    <!-- CARGA HORÁRIA -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Carga Horária

                                        </label>

                                        <input type="number"
                                            name="docHoras"
                                            min="1"
                                            max="60"
                                            class="form-control"
                                            required

                                            value="<?= htmlspecialchars($old['docHoras'] ?? $docenteEditar['docHoras'] ?? ''); ?>">

                                    </div>

                                    <!-- ÁREA -->

                                    <div class="col-md-3">

                                        <label class="form-label">

                                            Área

                                        </label>

                                        <select name="areCodigo"
                                            class="form-select"
                                            required>

                                            <option value="">

                                                Selecione

                                            </option>

                                            <?php while ($area = $resultAreas->fetch_assoc()) : ?>

                                                <option value="<?= $area['areCodigo']; ?>"

                                                    <?= (($old['areCodigo']
                                                        ?? $docenteEditar['areCodigo']
                                                        ?? '') == $area['areCodigo'])

                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($area['areNome']); ?>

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

                                    <a href="docentes.php?item=lista&active=docentes"
                                        class="btn btn-secondary">

                                        Cancelar

                                    </a>

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalArea">

                                        <i class="bi bi-plus-circle"></i>

                                        Nova Área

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
                                    value="docentes">

                                <div class="row g-3">

                                    <!-- NOME -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Docente

                                        </label>

                                        <input type="text"
                                            name="filtroNome"
                                            class="form-control"
                                            placeholder="Nome do docente"

                                            value="<?= $_GET['filtroNome'] ?? ''; ?>">

                                    </div>

                                    <!-- ÁREA -->

                                    <div class="col-md-4">

                                        <label class="form-label">

                                            Área

                                        </label>

                                        <select name="filtroArea"
                                            class="form-select">

                                            <option value="">

                                                Todas

                                            </option>

                                            <?php

                                            $sqlAreasFiltro = "
SELECT *
FROM area
ORDER BY areNome ASC
";

                                            $resultAreasFiltro = $conexao->query($sqlAreasFiltro);

                                            while ($areaFiltro = $resultAreasFiltro->fetch_assoc()) :

                                            ?>

                                                <option value="<?= $areaFiltro['areCodigo']; ?>"

                                                    <?= (($_GET['filtroArea'] ?? '') == $areaFiltro['areCodigo'])
                                                        ? 'selected'
                                                        : ''; ?>>

                                                    <?= htmlspecialchars($areaFiltro['areNome']); ?>

                                                </option>

                                            <?php endwhile; ?>

                                        </select>

                                    </div>



                                    <!-- CARGA -->

                                    <div class="col-md-2">

                                        <label class="form-label">

                                            Carga mínima

                                        </label>

                                        <input type="number"
                                            name="filtroHoras"
                                            class="form-control"

                                            value="<?= $_GET['filtroHoras'] ?? ''; ?>">

                                    </div>

                                    <!-- BOTÕES -->

                                    <div class="col-md-2 d-flex align-items-end gap-2">

                                        <button class="btn app-btn-primary w-100">

                                            <i class="bi bi-search"></i>

                                        </button>

                                        <a href="docentes.php?item=lista&active=docentes"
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

                                            <th>Docente</th>
                                            <th>Carga Horária</th>
                                            <th>Área</th>
                                            <th class="text-end">Ações</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php if ($totalDocentes > 0) : ?>

                                            <?php while ($docente = $resultDocentes->fetch_assoc()) : ?>

                                                <tr>

                                                    <!-- DOCENTE -->

                                                    <td>

                                                        <div class="fw-bold">

                                                            <?= htmlspecialchars($docente['docNome']); ?>

                                                        </div>

                                                        <small class="text-muted">

                                                            #<?= $docente['docCodigo']; ?>

                                                        </small>

                                                    </td>

                                                    <!-- CARGA HORÁRIA -->

                                                    <td>

                                                        <span class="badge bg-primary">

                                                            <?= $docente['docHoras']; ?>h

                                                        </span>

                                                    </td>

                                                    <!-- ÁREA -->

                                                        <td>

                                                        <?php

                                                        $classeArea = 'badge-area-default';

                                                        $areaNome = mb_strtolower(
                                                            trim($docente['areNome']),
                                                            'UTF-8'
                                                        );

                                                        if ($areaNome == 'ti' || $areaNome == 'informática') {

                                                            $classeArea = 'badge-area-ti';

                                                        } elseif ($areaNome == 'administração') {

                                                            $classeArea = 'badge-area-admin';

                                                        } elseif ($areaNome == 'saúde' || $areaNome == 'enfermagem') {

                                                            $classeArea = 'badge-area-saude';

                                                        } elseif ($areaNome == 'design') {

                                                            $classeArea = 'badge-area-design';

                                                        } elseif ($areaNome == 'beleza') {

                                                            $classeArea = 'badge-area-beleza';

                                                        } elseif ($areaNome == 'engenharia') {

                                                            $classeArea = 'badge-area-engenharia';

                                                        } elseif ($areaNome == 'educação') {

                                                            $classeArea = 'badge-area-educacao';

                                                        }

                                                        ?>

                                                        <span class="badge <?= $classeArea; ?> text-white">

                                                            <?= htmlspecialchars($docente['areNome']); ?>

                                                        </span>

                                                        </td>

                                                    <!-- AÇÕES -->

                                                    <td class="text-end">

                                                        <a href="docentes.php?item=editar&id=<?= $docente['docCodigo']; ?>&active=docentes"
                                                            class="btn btn-sm btn-outline-primary">

                                                            <i class="bi bi-pencil"></i>

                                                        </a>

                                                        <a href="docentes.php?item=excluir&id=<?= $docente['docCodigo']; ?>&active=docentes"
                                                            class="btn btn-sm btn-outline-danger"

                                                            onclick="return confirm('Excluir docente?')">

                                                            <i class="bi bi-trash"></i>

                                                        </a>

                                                    </td>

                                                </tr>

                                            <?php endwhile; ?>

                                        <?php else : ?>

                                            <tr>

                                                <td colspan="4"
                                                    class="text-center text-muted p-4">

                                                    Nenhum docente cadastrado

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


    <!-- MODAL ÁREA -->

    <!-- MODAL ÁREA -->

    <div class="modal fade"
        id="modalArea"
        tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <!-- HEADER -->

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="bi bi-diagram-3"></i>

                        Gerenciar Áreas

                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <!-- BODY -->

                <div class="modal-body">

                    <!-- FORM ÁREA -->

                    <form method="POST">

                        <?php if ($areaEditar) : ?>

                            <input type="hidden"
                                name="areCodigo"
                                value="<?= $areaEditar['areCodigo']; ?>">

                        <?php endif; ?>

                        <div class="mb-3">

                            <label class="form-label">

                                Nome da Área

                            </label>

                            <input type="text"
                                name="areNome"
                                class="form-control"
                                required

                                value="<?= $areaEditar['areNome'] ?? ''; ?>">

                        </div>

                        <button type="submit"

                            name="<?= $areaEditar
                                        ? 'editarAreaSalvar'
                                        : 'cadastrarArea'; ?>"

                            class="btn app-btn-primary">

                            <i class="bi bi-save"></i>

                            <?= $areaEditar
                                ? 'Salvar Alterações'
                                : 'Cadastrar Área'; ?>

                        </button>

                        <?php if ($areaEditar) : ?>

                            <a href="docentes.php?item=cadastro&active=docentes"
                                class="btn btn-secondary">

                                Cancelar

                            </a>

                        <?php endif; ?>

                    </form>

                    <hr>

                    <!-- LISTA ÁREAS -->

                    <?php

                    $sqlListaAreas = "
 
SELECT *
 
FROM area
 
ORDER BY areNome ASC
 
";

                    $resultListaAreas = $conexao->query($sqlListaAreas);

                    ?>

                    <div class="list-group">

                        <?php while ($areaItem = $resultListaAreas->fetch_assoc()) : ?>

                            <div class="list-group-item d-flex justify-content-between align-items-center">

                                <div>

                                    <div class="fw-semibold">

                                        <?= htmlspecialchars($areaItem['areNome']); ?>

                                    </div>

                                    <small class="text-muted">

                                        #<?= $areaItem['areCodigo']; ?>

                                    </small>

                                </div>

                                <div class="d-flex gap-2">

                                    <!-- EDITAR -->

                                    <a href="docentes.php?item=cadastro&active=docentes&editarArea=<?= $areaItem['areCodigo']; ?>"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <!-- EXCLUIR -->

                                    <a href="docentes.php?item=cadastro&active=docentes&excluirArea=<?= $areaItem['areCodigo']; ?>"
                                        class="btn btn-sm btn-outline-danger"

                                        onclick="return confirm('Excluir área?')">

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



    <?php if ($areaEditar) : ?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                let modalArea = new bootstrap.Modal(
                    document.getElementById('modalArea')
                );

                modalArea.show();

            });
        </script>

    <?php endif; ?>

</body>

</html>