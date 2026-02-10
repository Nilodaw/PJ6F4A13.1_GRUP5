<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('administrador');

$msg = '';
$err = '';

function password_ok(string $p): bool {
    // mínim 8, 1 maj, 1 min, 1 número, 1 símbol
    return (bool)preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $p);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $id = trim($_POST['id'] ?? '');
    $pass = (string)($_POST['password'] ?? '');
    $tipus = trim($_POST['tipus'] ?? '');
    $nom = trim($_POST['nom_cognoms'] ?? '');
    $adreca = trim($_POST['adreca'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');

    if ($username === '' || $id === '' || $pass === '' || $tipus === '' || $nom === '' || $adreca === '' || $email === '' || $telefon === '') {
        $err = "Falten dades.";
    } elseif (strlen($username) !== 6) {
        $err = "Username ha de tenir 6 caràcters.";
    } elseif (!preg_match('/^\d{4}$/', $id)) {
        $err = "ID ha de tenir 4 dígits.";
    } elseif (!in_array($tipus, ['treballador','administrador'], true)) {
        $err = "Tipus incorrecte.";
    } elseif (!password_ok($pass)) {
        $err = "Password no segur (8+, maj/min, número i símbol).";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $db = db();
        $stmt = $db->prepare(
            "INSERT INTO Treballadors (id, username, password_hash, tipus, nom_cognoms, adreca, email, telefon)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isssssss", $id, $username, $hash, $tipus, $nom, $adreca, $email, $telefon);

        if ($stmt->execute()) $msg = "Treballador creat correctament.";
        else $err = "Error creant treballador.";

        $stmt->close();
        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Crear treballador</title></head>
<body>
<div style="display:flex;justify-content:space-between;align-items:flex-start">
  <small>Administrador</small>

  <details>
    <summary style="cursor:pointer;font-size:12px;">
      <?= h(current_username()) ?>
    </summary>
    <div style="border:1px solid #ccc;padding:6px;">
      <a href="/logout.php">Logout</a>
    </div>
  </details>
</div>


  <h2>Crear treballador</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>Username (6): <input name="username" maxlength="6" required></label><br><br>
    <label>ID (4 dígits): <input name="id" required></label><br><br>
    <label>Password segur: <input type="password" name="password" required></label><br><br>
    <label>Tipus:
      <select name="tipus" required>
        <option value="treballador">treballador</option>
        <option value="administrador">administrador</option>
      </select>
    </label><br><br>
    <label>Nom i cognoms: <input name="nom_cognoms" required></label><br><br>
    <label>Adreça: <input name="adreca" required></label><br><br>
    <label>Email: <input name="email" required></label><br><br>
    <label>Telèfon: <input name="telefon" required></label><br><br>

    <button type="submit">Crear</button>
  </form>

  <p><a href="/admin/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
