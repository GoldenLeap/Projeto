<nav class="navbar navbar-expand-lg bg-body-tertiary mb-10 rounded">
  <div class="container-fluid">
    <a href="<?php echo htmlspecialchars(url('/')); ?>" class="navbar-brand col-lg-3 me-0">
      <img src="<?php echo htmlspecialchars(asset('/assets/images/logo.png')); ?>" width="62" alt="Logo" class="d-inline-block align-text-center">
      TechFit
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navLinks" aria-controls="navLinks" aria-expanded="false"
      aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class=" navbar-collapse d-lg-flex" id="navLinks">
      <ul class="navbar-nav col-lg-6 justify-content-lg-center gap-3">
        <li><a href="<?php echo htmlspecialchars(url('/')); ?>" class="nav-link <?php echo parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === url('/') ? 'active' : ''?>">Início</a></li>
        <li><a href="<?php echo htmlspecialchars(url('/sobre')); ?>" class="nav-link">Sobre</a></li>
        <li><a href="<?php echo htmlspecialchars(url('/planos')); ?>" class="nav-link">Planos</a></li>
        <li><a href="<?php echo htmlspecialchars(url('/aulas')); ?>" class="nav-link">Aulas</a></li>
        <li><a href="<?php echo htmlspecialchars(url('/comunicados')); ?>" class="nav-link">Comunicados</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="<?php echo htmlspecialchars(url('/meutickets')); ?>" class="nav-link">Suporte</a></li>
        <?php endif; ?>
      </ul>

      <?php if (! isset($_SESSION['user_id'])): ?>
<div class="flex gap-3 shrink-0">
  <a href="<?php echo htmlspecialchars(url('/login')); ?>" class="px-4 py-2 border border-gray-800 rounded-lg hover:bg-gray-800 hover:text-white transition">
    Entrar
  </a>
  <a href="<?php echo htmlspecialchars(url('/cadastro')); ?>" class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-black transition">
    Cadastrar-se
  </a>
</div>

      <?php else: ?>
        <div class="dropdown text-end col-lg-3 d-flex justify-content-end align-items-center">
          <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle position-relative" data-bs-toggle="dropdown">
          <div class="position-relative me-2">
              <img src="<?php echo htmlspecialchars(url($_SESSION['user_avatar'] ?? '/images/upload/pfp/avatar.png')); ?>"
                     alt="Foto" width="32" style="min-width: 32px; max-width: 32px; min-height: 32px; max-height: 32px;" height="32" class="rounded-circle">
              <?php if (isset($_SESSION['cadastro_incompleto']) && $_SESSION['cadastro_incompleto']): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" title="Cadastro incompleto">
                  <span class="visually-hidden">Cadastro incompleto</span>
                </span>
              <?php endif; ?>
            </div>
            <span class="text-black">Olá, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuário')?></span>
          </a>
          <ul class="dropdown-menu text-small shadow">
            <li><a href="<?php echo htmlspecialchars(url('/profile')); ?>" class="dropdown-item">Perfil</a></li>
            <li><a href="<?php echo htmlspecialchars(url('/profile?page=configuracao')); ?>" class="dropdown-item">Configurações</a></li>
            <li><a href="<?php echo htmlspecialchars(url('/logout')); ?>" class="dropdown-item text-danger">Sair</a></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>
