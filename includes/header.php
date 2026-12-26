<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$page = basename($_SERVER['SCRIPT_NAME']);
$liens = ['index.php' => 'Accueil', 'reveir.php' => 'Donation', 'contact.php' => 'Contact'];
?>
<header class="header">
  <div class="container nav-wrapper">
    <a href="index.php" class="logo-section">
      <span class="logo-mark">♥</span>
      <span><span class="logo-arabic">جمعية المعون والإغاثة</span><span class="logo-french">Association Aide et Secours</span></span>
    </a>
    <button class="menu-btn" aria-label="Menu" onclick="document.querySelector('.nav-menu').classList.toggle('open')">☰</button>
    <nav class="nav-menu">
      <?php foreach ($liens as $url => $titre): ?>
        <a href="<?= $url ?>" class="nav-link <?= $page === $url ? 'active' : '' ?>"><?= $titre ?></a>
      <?php endforeach; ?>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="btn btn-connection">Déconnexion</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-connection">Connexion</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
