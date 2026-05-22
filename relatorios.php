<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {

      header("Location: index.php");

      exit;
}


include("../assets/config/conexao.php");

/* =========================================
   FILTRO PERÍODO
========================================= */

$filtroPeriodo = $_GET['filtroPeriodo'] ?? '';

/* =========================================
   BUSCA TODAS AS AULAS
========================================= */

$sql = "
SELECT
 
  horarios.horDia,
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
   FILTRO POR PERÍODO
========================================= */

if (!empty($filtroPeriodo)) {

      $sql .= "
      AND periodo.perNome = '$filtroPeriodo'
      ";
}

/* =========================================
   ORDENAÇÃO
========================================= */

$sql .= "
ORDER BY horarios.horDia ASC
";

/* =========================================
   EXECUTA SQL
========================================= */

$result = $conexao->query($sql);

if (!$result) {

      die("Erro SQL: " . $conexao->error);
}

/* =========================================
   TOTAL
========================================= */

$totalAulas = $result->num_rows;

/* =========================================
   TOTAL
========================================= */

$totalAulas = $result->num_rows;

?>

<!doctype html>
<html lang="pt-br">

<head>

      <meta charset="UTF-8">

      <meta name="viewport"
            content="width=device-width, initial-scale=1">

      <title>Relatórios</title>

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

                                                <i class="bi bi-clipboard-data"></i>
                                                Relatórios

                                          </h4>

                                          <small class="text-muted">

                                                Relatório geral de aulas cadastradas

                                          </small>

                                    </div>

                              </div>

                             

                              <!-- ========================================= -->
                              <!-- TABELA -->
                              <!-- ========================================= -->

                              <!-- ========================================= -->
<!-- FILTROS -->
<!-- ========================================= -->

<div class="app-card p-3 mb-4">

      <form method="GET">

      <input type="hidden"
             name="active"
             value="relatorios">

            <div class="row g-3 align-items-end">

                  <!-- PERÍODO -->
                  <div class="col-md-4">

                        <label class="form-label">

                              Filtrar por período

                        </label>

                        <select name="filtroPeriodo"
                              class="form-select">

                              <option value="">

                                    Todos

                              </option>

                              <option value="Manhã"
                                    <?= ($filtroPeriodo == 'Manhã') ? 'selected' : ''; ?>>

                                    Manhã

                              </option>

                              <option value="Tarde"
                                    <?= ($filtroPeriodo == 'Tarde') ? 'selected' : ''; ?>>

                                    Tarde

                              </option>

                              <option value="Noite"
                                    <?= ($filtroPeriodo == 'Noite') ? 'selected' : ''; ?>>

                                    Noite

                              </option>

                        </select>

                  </div>

                  <!-- BOTÕES -->
                  <div class="col-md-4 d-flex gap-2">

                        <button class="btn app-btn-primary">

                              <i class="bi bi-search"></i>
                              Filtrar

                        </button>

                        <a href="relatorios.php?active=relatorios"
                              class="btn btn-secondary">

                              <i class="bi bi-x-lg"></i>

                        </a>

                        <button type="button"
                              onclick="window.print()"
                              class="btn btn-success">

                              <i class="bi bi-printer"></i>
                              Imprimir

                        </button>

                  </div>

            </div>

      </form>

</div>
                              <div class="app-card p-3">

                                    <h5 class="mb-3">

                                          <i class="bi bi-journal-text"></i>
                                          Relatório de Horários

                                    </h5>

                                    <div class="table-responsive">

                                          <table class="table align-middle">

                                                <thead>

                                                      <tr>

                                                            <th>Data</th>
                                                            <th>Turma</th>
                                                            <th>Professor</th>
                                                            <th>Sala</th>
                                                            <th>Período</th>

                                                      </tr>

                                                </thead>

                                                <tbody>

                                                      <?php if ($totalAulas > 0) : ?>

                                                            <?php while ($aula = $result->fetch_assoc()) : ?>

                                                                  <tr>

                                                                        <!-- DATA -->

                                                                        <td>

                                                                              <?= date('d/m/Y', strtotime($aula['horDia'])); ?>

                                                                        </td>

                                                                        <!-- TURMA -->

                                                                        <td>

                                                                              <span class="fw-bold">

                                                                                    <?= htmlspecialchars($aula['turNome']); ?>

                                                                              </span>

                                                                        </td>

                                                                        <!-- DOCENTE -->

                                                                        <td>

                                                                              <?= htmlspecialchars($aula['docNome']); ?>

                                                                        </td>

                                                                        <!-- SALA -->

                                                                        <td>

                                                                              <span class="badge bg-primary-subtle text-primary">

                                                                                    Sala <?= htmlspecialchars($aula['salNumero']); ?>

                                                                              </span>

                                                                        </td>


                                                                        <!-- PERÍODO -->

                                                                        <td>

                                                                              <span class="badge bg-dark">

                                                                                    <?= htmlspecialchars($aula['perNome']); ?>

                                                                              </span>

                                                                        </td>

                                                                  <?php endwhile; ?>

                                                            <?php else : ?>

                                                                  <tr>

                                                                        <td colspan="5"
                                                                              class="text-center text-muted p-4">

                                                                              Nenhuma aula cadastrada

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