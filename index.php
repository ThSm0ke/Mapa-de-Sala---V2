<?php
session_start();
 
$mensagem = $_GET['msg'] ?? '';
$tipo = $_GET['tipo'] ?? '';
$loginObrigatorio = $_GET['login'] ?? '';
$emailSalvo = $_COOKIE['lembrar_email'] ?? '';
 
// LIMPA ESPAÇOS
$mensagem = trim($mensagem);
$tipo = trim($tipo);
 
?>
<!doctype html>
<html lang="pt-br">
 
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Sistema de Controle de Salas</title>
 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
 
  <link rel="stylesheet" href="assets/css/style.css" />
 
  <!-- ==== MODO DARK LOGIN -> TESTE 🌙-->
  <script>
  (function () {
    const temaSalvo = localStorage.getItem("tema") || "light";
    document.documentElement.setAttribute(
        "data-bs-theme",
        temaSalvo
      );
    })();
  </script>
</head>
 
<body>
  <!-- ==== MODO DARK LOGIN -> TESTE 🌙-->
  <div class="position-absolute top-0 end-0 p-3">
    <button
      class="btn btn-sm btn-outline-secondary"
      id="toggleTheme"
    >
      <i class="bi bi-moon-stars-fill"></i>
    </button>
  </div>
 
  <?php
  include("html/components/loginheader.php");
  ?>
 
  <main class="flex-grow-1 d-flex align-items-center justify-content-center px-3 py-4">
    <div class="col-12 col-sm-10 col-md-7 col-lg-4">
      <div class="app-card p-4">
       
 
        <div class="text-center mb-4">
          <div class="app-icon-badge mx-auto mb-2">
            <i class="bi bi-door-open"></i>
          </div>
          <h4 class="mb-1">Login</h4>
          <div class="small text-muted">
            Entre com suas credenciais para acessar
          </div>
        </div>
 
          <!-- ===== TESTANDO A MENSAGEM DE LOGIN OBRIGATÓRIO =====-->
           <?php
            if ($loginObrigatorio === 'obrigatorio') {
            $mensagem = "Faça login para acessar o sistema";
            $tipo = "erro";
            }
          ?>
          <?php if (!empty($mensagem)) : ?>
            <div class="alert <?= ($tipo === 'sucesso') ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
              <i class="bi <?= ($tipo === 'sucesso') ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
              <?= htmlspecialchars($mensagem) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
 
            <?php endif; ?>
 
            <form id="loginForm" action="processa_login.php" method="POST" class="needs-validation">
              <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <div class="input-group">
              <span class="input-group-text app-input-icon">
                <i class="bi bi-envelope-fill"></i>
              </span>
              <input
type="email"
class="form-control"
id="email"
name="email"
placeholder="Digite seu e-mail"
value="<?= htmlspecialchars($emailSalvo) ?>"
required
/>
              <div class="invalid-feedback">Informe um e-mail válido.</div>
            </div>
          </div>
 
          <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <div class="input-group">
              <span class="input-group-text app-input-icon">
                <i class="bi bi-lock-fill"></i>
              </span>
              <input
                type="password"
                class="form-control"
                id="password"
                name="senha"
                placeholder="Digite sua senha"
                minlength="2"
                required
              />
   
              <button class="btn btn-outline-secondary" type="button" id="btnTogglePass"
                aria-label="Mostrar/ocultar senha">
                <i class="bi bi-eye"></i>
              </button>
              <div class="invalid-feedback">
                Informe sua senha (mín. 4 caracteres).
              </div>
            </div>
          </div>
 
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="form-check">
              <input
class="form-check-input"
type="checkbox"
id="rememberMe"
name="rememberMe"
<?= !empty($emailSalvo) ? 'checked' : '' ?>
/>
              <label class="form-check-label" for="rememberMe">Lembrar-me</label>
            </div>
 
            <a href="#" class="small text-decoration-none">Esqueci minha senha</a>
          </div>
 
          <div class="d-grid mb-3">
            <button type="submit" class="btn app-btn-primary">
              <i class="bi bi-box-arrow-in-right"></i> Entrar
            </button>
          </div>
 
         <div class="text-center">
  <span class="small text-muted">Não possui conta?</span>
 
  <a href="#"
     class="small fw-semibold text-decoration-none"
     data-bs-toggle="modal"
     data-bs-target="#modalCadastro">
 
    <i class="bi bi-person-plus"></i>
    Cadastre-se
 
  </a>
</div>
 
        </form>
      </div>
    </div>
  </main>
 
  <?php
  include("html/components/footer.php");
  ?>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 
  <script src="assets/js/components.js"></script>
  <script src="assets/js/mostrar_senha.js"></script>
 
  <script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
 
<!-- ==== MODO DARK LOGIN -> TESTE 🌙-->
<script>
 
const btnTema = document.getElementById("toggleTheme");
const iconTema = btnTema.querySelector("i");
function atualizarIcone(tema) {
    iconTema.className =
        tema === "dark"
            ? "bi bi-sun-fill"
            : "bi bi-moon-stars-fill";
}
 
const temaAtual =
    document.documentElement.getAttribute("data-bs-theme");
 
atualizarIcone(temaAtual);
btnTema.addEventListener("click", () => {
    const temaAtual =
        document.documentElement.getAttribute("data-bs-theme");
    const novoTema =
        temaAtual === "dark"
            ? "light"
            : "dark";
    document.documentElement.setAttribute(
        "data-bs-theme",
        novoTema
    );
    localStorage.setItem("tema", novoTema);
    atualizarIcone(novoTema);
});
 
</script>
 
<!-- =========================================
MODAL CADASTRO
========================================= -->
 
<div class="modal fade"
     id="modalCadastro"
     tabindex="-1"
     aria-hidden="true">
 
  <div class="modal-dialog">
 
    <div class="modal-content">
 
      <form action="cadastro_usuario.php"
            method="POST">
 
        <!-- HEADER -->
 
        <div class="modal-header">
 
          <h5 class="modal-title">
 
            <i class="bi bi-person-plus"></i>
            Criar Conta
 
          </h5>
 
          <button type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"></button>
 
        </div>
 
        <!-- BODY -->
 
        <div class="modal-body">
 
          <!-- NOME -->
 
          <div class="mb-3">
 
            <label class="form-label">
 
              Nome
 
            </label>
 
            <input type="text"
                   name="usuNome"
                   class="form-control"
                   required>
 
          </div>
 
          <!-- EMAIL -->
 
          <div class="mb-3">
 
            <label class="form-label">
 
              E-mail
 
            </label>
 
            <input type="email"
                   name="usuEmail"
                   class="form-control"
                   required>
 
          </div>
 
          <!-- SENHA -->
 
          <div class="mb-3">
 
            <label class="form-label">
 
              Senha
 
            </label>
 
            <input type="password"
                   name="usuSenha"
                   class="form-control"
                   required>
 
          </div>
 
        </div>
 
        <!-- FOOTER -->
 
        <div class="modal-footer">
 
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
 
            Cancelar
 
          </button>
 
          <button type="submit"
                  class="btn app-btn-primary">
 
            <i class="bi bi-check-circle"></i>
            Cadastrar
 
          </button>
 
        </div>
 
      </form>
 
    </div>
 
  </div>
 
</div>
 
 
</body>
</html>