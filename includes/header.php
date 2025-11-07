<?php
// Reusable header include. Use from project root with: require 'includes/header.php';
require_once __DIR__ . '/../init.php';
$base = defined('BASE_PATH') ? BASE_PATH : '';
$home = $base ? $base . '/index.php' : 'index.php';
$contact = $base ? $base . '/contactus.php' : 'contactus.php';
$cart = $base ? $base . '/cart.php' : 'cart.php';
$logout = $base ? $base . '/api/logout.php' : 'api/logout.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?php echo $home; ?>">NETH shop</a>
    <button class="navbar-toggler" type="button">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo $home; ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $contact; ?>">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $cart; ?>">🛒 Cart</a></li>
        <?php if (!empty($_SESSION['authenticated']) && !empty($_SESSION['user'])): ?>
          <li class="nav-item d-flex align-items-center me-2">
            <span class="navbar-text small">Hello, <?php echo htmlspecialchars($_SESSION['user_name'] ?? ($_SESSION['user']['first_name'] ?? 'User')); ?></span>
          </li>
          <li class="nav-item">
            <a class="btn btn-sm btn-outline-light nav-link px-3" href="<?php echo $logout; ?>">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <button class="btn btn-sm btn-outline-light nav-link" id="navLoginBtn" data-bs-toggle="modal" data-bs-target="#loginModal">LOGIN</button>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
  
</nav>
<script>
  window.NETHSHOP = window.NETHSHOP || {};
  window.NETHSHOP.userId = <?php echo !empty($_SESSION['user_id']) ? json_encode((string)$_SESSION['user_id']) : 'null'; ?>;
  window.NETHSHOP.csrf = <?php echo json_encode($_SESSION['csrf_token'] ?? ''); ?>;
  window.NETHSHOP.basePath = <?php echo json_encode($base); ?>;
</script>
