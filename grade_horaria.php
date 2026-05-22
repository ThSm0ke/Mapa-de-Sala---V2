<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {

    header("Location: index.php");

    exit;
}

include("../assets/config/conexao.php");

/* =========================================
   DIAS DA SEMANA
========================================= */

$diasSemana = [
    'Segunda',
    'Terça',
    'Quarta',
    'Quinta',
    'Sexta'
];

/* =========================================
   PERÍODOS
========================================= */

$periodos = [
    'Manhã',
    'Tarde',
    'Noite'
];

/* =========================================
   BUSCA HORÁRIOS
========================================= */


$sql = "
 
SELECT
 
    horarios.*,
 
    sala.salNumero,
 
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
 
ORDER BY
 
    horarios.horDia ASC,
    periodo.perNome ASC
 
";


$result = $conexao->query($sql);

if (!$result) {
    die("Erro SQL: " . $conexao->error);
}

/* =========================================
   ORGANIZA GRADE
========================================= */

$grade = [];

while ($horario = $result->fetch_assoc()) {

    $diaNumero = date('N', strtotime($horario['horDia']));

    $diasMap = [
        1 => 'Segunda',
        2 => 'Terça',
        3 => 'Quarta',
        4 => 'Quinta',
        5 => 'Sexta'
    ];

    $diaNome = $diasMap[$diaNumero] ?? '';


    $periodo = $horario['perNome'];

    $grade[$periodo][$diaNome] = $horario;
}

?>

<!doctype html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Grade Horária</title>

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

                                <i class="bi bi-calendar3"></i>
                                Grade Horária

                            </h4>

                            <small class="text-muted">

                                Visualização semanal das aulas

                            </small>

                        </div>

                    </div>

                    <!-- ========================================= -->
                    <!-- TABELA -->
                    <!-- ========================================= -->

                    <div class="app-card p-3">

                        <div class="table-responsive">

                            <table class="table table-bordered align-middle text-center">

                                <thead class="table-light">

                                    <tr>

                                        <th style="width:120px;">

                                            Horário

                                        </th>

                                        <?php foreach ($diasSemana as $dia) : ?>

                                            <th>

                                                <?= $dia; ?>

                                            </th>

                                        <?php endforeach; ?>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach ($periodos as $periodo) : ?>

                                        <tr>

                                            <!-- HORA -->

                                            <td class="fw-bold">

                                                <?= $periodo; ?>

                                            </td>

                                            <!-- DIAS -->

                                            <?php foreach ($diasSemana as $dia) : ?>

                                                <td style="min-width:180px;">

                                                    <?php if (isset($grade[$periodo][$dia])) : ?>

                                                        <?php $aula = $grade[$periodo][$dia]; ?>

                                                        <div class="p-2 rounded bg-primary-subtle">

                                                            <div class="fw-bold text-primary">

                                                                <?= htmlspecialchars($aula['turNome']); ?>

                                                            </div>

                                                            <div>

                                                                <i class="bi bi-door-open"></i>

                                                                Sala <?= htmlspecialchars($aula['salNumero']); ?>

                                                            </div>

                                                            <div>

                                                                <i class="bi bi-person"></i>

                                                                <?= htmlspecialchars($aula['docNome']); ?>

                                                            </div>


                                                            <div class="small text-muted mt-1">

                                                                <?= htmlspecialchars($aula['perNome']); ?>

                                                            </div>


                                                        </div>

                                                    <?php else : ?>

                                                        <span class="text-muted">

                                                            --

                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                            <?php endforeach; ?>

                                        </tr>

                                    <?php endforeach; ?>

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