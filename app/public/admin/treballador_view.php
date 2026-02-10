<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/pdf.php';

require_role('administrador');

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    ?>
    <!doctype html><html lang="ca"><head><meta charset="utf-8"><title>Consultar</title></head><body>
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

    <h2>Consultar treballador (PDF)</h2>
    <form method="get" action="/admin/treballador_view.php">
      <label>ID treballador (4 dígits): <input name="id" required></label>
      <button type="submit">Veure PDF</button>
    </form>
    <p><a href="/admin/dashboard.php">Tornar al dashboard</a></p>
    </body></html>
    <?php
    exit;
}

$db = db();
$stmt = $db->prepare("SELECT id, username, tipus, nom_cognoms, adreca, email, telefon FROM Treballadors WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$t = $res->fetch_assoc();
$stmt->close();
$db->close();

if (!$t) {
    redirect('/error.php');
}

$html = '
<h2>Dades del treballador</h2>
<p><strong>ID:</strong> '.h((string)$t['id']).'</p>
<p><strong>Usuari:</strong> '.h($t['username']).'</p>
<p><strong>Tipus:</strong> '.h($t['tipus']).'</p>
<p><strong>Nom i cognoms:</strong> '.h($t['nom_cognoms']).'</p>
<p><strong>Adreça:</strong> '.h($t['adreca']).'</p>
<p><strong>Email:</strong> '.h($t['email']).'</p>
<p><strong>Telèfon:</strong> '.h($t['telefon']).'</p>
<hr>
<p><a href="https://localhost:8443/admin/dashboard.php">Tornar al dashboard</a></p>
';

render_pdf($html, 'treballador_'.$t['id'].'.pdf');
