<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/pdf.php';

require_role('treballador');

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    ?>
    <!doctype html><html lang="ca"><head><meta charset="utf-8"><title>Consultar producte</title></head><body>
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
    <h2>Consultar producte (PDF)</h2>
    <form method="get" action="/worker/producte_view.php">
      <label>ID producte (6 dígits): <input name="id" required></label>
      <button type="submit">Veure PDF</button>
    </form>
    <p><a href="/worker/dashboard.php">Tornar al dashboard</a></p>
    </body></html>
    <?php
    exit;
}

$db = db();
$stmt = $db->prepare("SELECT id, nom, preu FROM Productes WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();
$stmt->close();
$db->close();

if (!$p) redirect('/error.php');

$html = '
<h2>Dades del producte</h2>
<p><strong>ID:</strong> '.h((string)$p['id']).'</p>
<p><strong>Nom:</strong> '.h($p['nom']).'</p>
<p><strong>Preu:</strong> '.h((string)$p['preu']).'</p>
<hr>
<p><a href="https://localhost:8443/worker/dashboard.php">Tornar al dashboard</a></p>
';

render_pdf($html, 'producte_'.$p['id'].'.pdf');
