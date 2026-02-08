<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('treballador');

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');

    if ($id === '') $err = "Falta ID.";
    elseif (!preg_match('/^\d{6}$/', $id)) $err = "ID ha de tenir 6 dígits.";
    else {
        $db = db();
        $stmt = $db->prepare("DELETE FROM Productes WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute() && $stmt->affected_rows > 0) $msg = "Producte esborrat correctament.";
        else $err = "No s'ha pogut esborrar (no existeix o error).";

        $stmt->close();
        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Esborrar producte</title></head>
<body>
  <div style="display:flex;justify-content:space-between">
    <small>Treballador</small>
    <small><?= h(current_username()) ?> | <a href="/logout.php">Logout</a></small>
  </div>

  <h2>Esborrar producte</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>ID (6 dígits): <input name="id" required></label>
    <button type="submit">Esborrar</button>
  </form>

  <p><a href="/worker/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
