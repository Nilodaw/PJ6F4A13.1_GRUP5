<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_role('treballador');

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $preu = trim($_POST['preu'] ?? '');

    if ($id === '' || $nom === '' || $preu === '') {
        $err = "Falten dades.";
    } elseif (!preg_match('/^\d{6}$/', $id)) {
        $err = "ID ha de tenir 6 dígits.";
    } elseif (!is_numeric($preu) || (float)$preu < 0) {
        $err = "Preu incorrecte.";
    } else {
        $db = db();
        $stmt = $db->prepare("INSERT INTO Productes (id, nom, preu) VALUES (?, ?, ?)");
        $preuF = (float)$preu;
        $stmt->bind_param("isd", $id, $nom, $preuF);

        if ($stmt->execute()) $msg = "Producte creat correctament.";
        else $err = "Error creant producte.";

        $stmt->close();
        $db->close();
    }
}
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Crear producte</title></head>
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

  <h2>Crear producte</h2>

  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>
  <?php if ($err): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>

  <form method="post">
    <label>ID (6 dígits): <input name="id" required></label><br><br>
    <label>Nom: <input name="nom" required></label><br><br>
    <label>Preu: <input name="preu" required></label><br><br>
    <button type="submit">Crear</button>
  </form>

  <p><a href="/worker/dashboard.php">Tornar al dashboard</a></p>
</body>
</html>
