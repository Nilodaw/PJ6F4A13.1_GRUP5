<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
start_session();
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Gestió de dades de l’empresa</title></head>
<body>
  <h1>Gestió de dades de l’empresa</h1>

  <ul>
    <li><a href="/info.php">Informació</a></li>
    <li><a href="/login.php">Login</a></li>
  </ul>

  <?php if (is_logged()): ?>
    <p><small><?= h(current_username()) ?> (<?= h(current_role()) ?>)</small></p>
  <?php endif; ?>
</body>
</html>
