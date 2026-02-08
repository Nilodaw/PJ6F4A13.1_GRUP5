<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('administrador');

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');

    if ($id === '') $err = "Falta ID.";
    elseif (!preg_match('/^\d{4}$/', $id)) $err = "ID ha de tenir 4 dígits.";
    else {
        $db = db();
        $stmt = $db->prepare("DELETE FROM Treballadors WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute() && $stmt->affected_rows > 0) $msg = "Treballador esborrat correctament.";
        else $err = "No s'ha pogut esborrar (no existeix o error).";

        $stmt->close();
        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Esborrar treballador</title></head>
<body>
  <div style="display:flex;justify-content:space-between">
    <small>Administrador</small>
    <small><?= h(current_username()) ?> | <a href="/logout.php">Logout</a></small>
  </div>

  <h2>Esborrar treballador</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>ID (4 dígits): <input name="id" required></label>
    <button type="submit">Esborrar</button>
  </form>

  <p><a href="/admin/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
