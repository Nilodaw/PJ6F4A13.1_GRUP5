<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('administrador');

$msg = '';
$err = '';

function password_ok(string $p): bool {
    return (bool)preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $p);
}

$allowed = [
    'username' => 'username',
    'password' => 'password_hash',
    'tipus' => 'tipus',
    'nom_cognoms' => 'nom_cognoms',
    'adreca' => 'adreca',
    'email' => 'email',
    'telefon' => 'telefon',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $field = trim($_POST['field'] ?? '');
    $value = trim($_POST['value'] ?? '');

    if ($id === '' || $field === '' || $value === '') {
        $err = "Falten dades.";
    } elseif (!preg_match('/^\d{4}$/', $id)) {
        $err = "ID ha de tenir 4 dígits.";
    } elseif (!isset($allowed[$field])) {
        $err = "Camp incorrecte.";
    } else {
        $db = db();

        if ($field === 'password') {
            if (!password_ok($value)) {
                $err = "Password no segur.";
            } else {
                $hash = password_hash($value, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE Treballadors SET password_hash=? WHERE id=?");
                $stmt->bind_param("si", $hash, $id);
                $ok = $stmt->execute();
                $stmt->close();
                $msg = $ok ? "Modificat correctament." : "Error modificant.";
            }
        } else {
            if ($field === 'username' && strlen($value) !== 6) $err = "Username ha de tenir 6 caràcters.";
            elseif ($field === 'tipus' && !in_array($value, ['treballador','administrador'], true)) $err = "Tipus incorrecte.";
            else {
                $col = $allowed[$field];
                $stmt = $db->prepare("UPDATE Treballadors SET $col=? WHERE id=?");
                $stmt->bind_param("si", $value, $id);
                $ok = $stmt->execute();
                $stmt->close();
                $msg = $ok ? "Modificat correctament." : "Error modificant.";
            }
        }

        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Modificar treballador</title></head>
<body>
  <div style="display:flex;justify-content:space-between">
    <small>Administrador</small>
    <small><?= h(current_username()) ?> | <a href="/logout.php">Logout</a></small>
  </div>

  <h2>Modificar treballador</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>ID (4 dígits): <input name="id" required></label><br><br>

    <label>Camp:
      <select name="field" required>
        <option value="username">username</option>
        <option value="password">password</option>
        <option value="tipus">tipus</option>
        <option value="nom_cognoms">nom i cognoms</option>
        <option value="adreca">adreça</option>
        <option value="email">email</option>
        <option value="telefon">telefon</option>
      </select>
    </label><br><br>

    <label>Nova dada: <input name="value" required></label><br><br>

    <button type="submit">Modificar</button>
  </form>

  <p><a href="/admin/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
