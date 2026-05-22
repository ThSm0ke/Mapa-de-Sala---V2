<?php
 
$active = $_GET['active'] ?? 'dashboard';
 
$dashboard =
$salas =
$turmas =
$docentes =
$horarios =
$grade_horaria =
$usuarios =
$relatorios =
$configuracoes = '';
 
switch ($active) {
 
  case 'dashboard':
    $dashboard = 'active';
    break;
 
  case 'salas':
    $salas = 'active';
    break;
 
  case 'turmas':
    $turmas = 'active';
    break;
 
  case 'docentes':
    $docentes = 'active';
    break;
 
  case 'horarios':
    $horarios = 'active';
    break;
 
  case 'grade_horaria':
    $grade_horaria = 'active';
    break;
 
  case 'usuarios':
    $usuarios = 'active';
    break;
 
  case 'relatorios':
    $relatorios = 'active';
    break;
 
  case 'configuracoes':
    $configuracoes = 'active';
    break;
}
 
/* =========================================
   NÍVEL USUÁRIO
========================================= */
 
$nivel = $_SESSION['usuario_nivel'] ?? '';
 
?>
 
<aside class="col-12 col-md-3 col-lg-2 app-sidebar">
 
<nav class="app-sidebar-nav">
 
<!-- DASHBOARD -->
 
<a class="app-side-link <?php echo $dashboard; ?>"
   href="dashboard.php?active=dashboard">
 
<i class="bi bi-grid-3x3-gap"></i>
<span>Dashboard</span>
 
</a>
 
<!-- SALAS -->
<!-- ADMIN + COORDENADOR -->
 
<?php if (
    $nivel == 'Administrador' ||
    $nivel == 'Coordenador'
) : ?>
 
<a class="app-side-link <?php echo $salas; ?>"
   href="salas.php?item=lista&active=salas">
 
<i class="bi bi-door-closed"></i>
<span>Salas</span>
 
</a>
 
<?php endif; ?>
 
<!-- TURMAS -->
<!-- ADMIN + COORDENADOR -->
 
<?php if (
    $nivel == 'Administrador' ||
    $nivel == 'Coordenador'
) : ?>
 
<a class="app-side-link <?php echo $turmas; ?>"
   href="turmas.php?item=lista&active=turmas">
 
<i class="bi bi-mortarboard"></i>
<span>Turmas</span>
 
</a>
 
<?php endif; ?>
 
<!-- DOCENTES -->
<!-- ADMIN + COORDENADOR -->
 
<?php if (
    $nivel == 'Administrador' ||
    $nivel == 'Coordenador'
) : ?>
 
<a class="app-side-link <?php echo $docentes; ?>"
   href="docentes.php?active=docentes">
 
<i class="bi bi-person-video3"></i>
<span>Docentes</span>
 
</a>
 
<?php endif; ?>
 
<!-- HORÁRIOS -->
<!-- ADMIN + COORDENADOR -->
 
<?php if (
    $nivel == 'Administrador' ||
    $nivel == 'Coordenador'
) : ?>
 
<a class="app-side-link <?php echo $horarios; ?>"
   href="horarios.php?active=horarios">
 
<i class="bi bi-calendar-week"></i>
<span>Horários</span>
 
</a>
 
<?php endif; ?>
 
<!-- GRADE -->
<!-- TODOS -->
 
<a class="app-side-link <?php echo $grade_horaria; ?>"
   href="grade_horaria.php?active=grade_horaria">
 
<i class="bi bi-calendar3"></i>
<span>Grade</span>
 
</a>
 
<!-- USUÁRIOS -->
<!-- SOMENTE ADMIN -->
 
<?php if ($nivel == 'Administrador') : ?>
 
<a class="app-side-link <?php echo $usuarios; ?>"
   href="usuarios.php?active=usuarios">
 
<i class="bi bi-people"></i>
<span>Usuários</span>
 
</a>
 
<?php endif; ?>
 
<!-- RELATÓRIOS -->
<!-- TODOS -->
 
<a class="app-side-link <?php echo $relatorios; ?>"
   href="relatorios.php?active=relatorios">
 
<i class="bi bi-clipboard-data"></i>
<span>Relatórios</span>
 
</a>
 
<!-- CONFIGURAÇÕES -->
<!-- SOMENTE ADMIN -->
 
<?php if ($nivel == 'Administrador') : ?>
 
<a class="app-side-link <?php echo $configuracoes; ?>"
   href="configuracao.php?active=configuracoes">
 
<i class="bi bi-gear"></i>
<span>Configurações</span>
 
</a>
 
<?php endif; ?>
 
</nav>
 
</aside>