<?php
// Simple login page that shows the login modal for redirected users
require_once __DIR__ . '/includes/bootstrap.php';
$base = defined('BASE_PATH') ? BASE_PATH : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — NETH SHOP</title>
  <link href="./dist/styles.css" rel="stylesheet">
</head>
<body>

  <?php require 'includes/header.php'; ?>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h3 class="mb-3">Sign in to your account</h3>
        <p class="text-muted">Use your email and password to sign in. You will be redirected back after login.</p>
        <!-- Trigger the same modal UI used on index, but we'll show it immediately -->
        <button id="showLoginBtn" class="d-none" data-bs-toggle="modal" data-bs-target="#loginModal">Open</button>
      </div>
    </div>
  </main>

  <!-- LOGIN MODAL (same structure as index.php) -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="loginModalLabel">Sign in to NETH SHOP</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="loginForm">
            <div class="mb-3">
              <label for="loginUsername" class="form-label">Username</label>
              <input type="text" class="form-control" id="loginUsername" name="username" autocomplete="username" required>
            </div>
            <div class="mb-3">
              <label for="loginPassword" class="form-label">Password</label>
              <input type="password" class="form-control" id="loginPassword" name="password" autocomplete="current-password" required>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between align-items-center">
          <div>
            <a href="#" class="small modal-note" data-bs-toggle="modal" data-bs-target="#signupModal">No account yet?</a>
          </div>
          <div>
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
            <button type="submit" form="loginForm" class="btn btn-primary">Login</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery, validation and bootstrap (same stack used across site) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

  <script src="./javascript/login-ui.js"></script>
  <script>
    (function(){
      // show the login modal immediately
      try{ var btn = document.getElementById('showLoginBtn'); if (btn) btn.click(); }catch(e){}
    })();
  </script>

  <?php require 'includes/footer.php'; ?>
</body>
</html>
