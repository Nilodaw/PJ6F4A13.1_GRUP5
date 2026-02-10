<?php
require_once __DIR__ . '/../../lib/auth.php';
require_role('treballador');
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <title>Treballador</title>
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


  <h2>Dashboard Treballador</h2>

<ul>
  <li><a href="/worker/producte_view.php">Consultar producte (PDF)</a></li>
  <li><a href="/worker/productes_list.php">Llistar productes (PDF)</a></li>
  <li><a href="/worker/producte_create.php">Crear producte</a></li>
  <li><a href="/worker/producte_update.php">Modificar producte</a></li>
  <li><a href="/worker/producte_delete.php">Esborrar producte</a></li>
</ul>
</body>
</html>
