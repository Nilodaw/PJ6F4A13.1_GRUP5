<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('treballador');

$msg = '';
$err = '';

$allowed = [
    'nom' => 'nom',
    'preu' => 'preu',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $field = trim($_POST['field'] ?? '');
    $value = trim($_POST['value'] ?? '');

    if ($id === '' || $field === '' || $value === '') {
        $err = "Falten dades.";
    } elseif (!preg_match('/^\d{6}$/', $id)) {
        $err = "ID ha de tenir 6 dígits.";
    } elseif (!isset($allowed[$field])) {
        $err = "Camp incorrecte.";
    } else {
        $db = db();

        if ($field === 'preu') {
            if (!is_numeric($value) || (float)$value < 0) {
                $err = "Preu incorrecte.";
            } else {
                $stmt = $db->prepare("UPDATE Productes SET preu=? WHERE id=?");
                $preuF = (float)$value;
                $stmt->bind_param("di", $preuF, $id);
                $ok = $stmt->execute();
                $stmt->close();
                $msg = $ok ? "Modificat correctament." : "Error modificant.";
            }
        } else {
            $stmt = $db->prepare("UPDATE Productes SET nom=? WHERE id=?");
            $stmt->bind_param("si", $value, $id);
            $ok = $stmt->execute();
            $stmt->close();
            $msg = $ok ? "Modificat correctament." : "Error modificant.";
        }

        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Modificar producte</title></head>
<body>
  <div style="display:flex;justify-content:space-between">
    <small>Treballador</small>
    <small><?= h(current_username()) ?> | <a href="/logout.php">Logout</a></small>
  </div>

  <h2>Modificar producte</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>ID (6 dígits): <input name="id" required></label><br><br>

    <label>Camp:
      <select name="field" required>
        <option value="nom">nom</option>
        <option value="preu">preu</option>
      </select>
    </label><br><br>

    <label>Nova dada: <input name="value" required></label><br><br>

    <button type="submit">Modificar</button>
  </form>

  <p><a href="/worker/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
