<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';

start_session();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Omple usuari i contrasenya.";
    } else {
        if (login_user($username, $password)) {
            if (current_role() === 'administrador') redirect('/admin/dashboard.php');
            redirect('/worker/dashboard.php');
        }
        $error = "Credencials incorrectes.";
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Login</h2>
  <p><a href="/index.php">Tornar</a></p>

  <?php if ($error !== ''): ?>
    <p style="color:red;"><?= h($error) ?></p>
  <?php endif; ?>

  <form method="post" action="/login.php">
    <label>Usuari: <input name="username" maxlength="6" required></label><br><br>
    <label>Contrasenya: <input type="password" name="password" required></label><br><br>
    <button type="submit">Entrar</button>
  </form>
</body>
</html>
