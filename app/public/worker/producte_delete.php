<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('treballador');

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // METHOD SPOOFING (DELETE)
    if (($_POST['_method'] ?? '') !== 'DELETE') {
        $err = "Mètode no permès.";
    } else {
        $id = trim($_POST['id'] ?? '');

        if ($id === '') {
            $err = "Falta ID.";
        } elseif (!preg_match('/^\d{6}$/', $id)) {
            $err = "ID ha de tenir 6 dígits.";
        } else {
            $db = db();
            $stmt = $db->prepare("DELETE FROM Productes WHERE id=?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $msg = "Producte esborrat correctament.";
            } else {
                $err = "No s'ha pogut esborrar (no existeix o error).";
            }

            $stmt->close();
            $db->close();
        }
    }
}
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <title>Esborrar producte</title>
</head>
<body>

<div style="display:flex;justify-content:space-between;align-items:flex-start">
  <small>Treballador</small>

  <details>
    <summary style="cursor:pointer;font-size:12px;">
      <?= h(current_username()) ?>
    </summary>
    <div style="border:1px solid #ccc;padding:6px;">
      <a href="/logout.php">Logout</a>
    </div>
  </details>
</div>

<h2>Esborrar producte</h2>

<?php if ($msg): ?>
  <p style="color:green"><?= h($msg) ?></p>
<?php endif; ?>

<?php if ($err): ?>
  <p style="color:red"><?= h($err) ?></p>
<?php endif; ?>

<form method="post">
  <!-- METHOD SPOOFING -->
  <input type="hidden" name="_method" value="DELETE">

  <label>ID (6 dígits):
    <input name="id" required>
  </label>

  <button type="submit">Esborrar</button>
</form>

<p>
  <a href="/worker/dashboard.php">Tornar al dashboard</a> |
  <a href="javascript:history.back()">Enrere</a>
</p>

</body>
</html>
