<?php
require_once __DIR__ . '/../../lib/auth.php';
require_role('administrador');
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <title>Admin</title>
</head>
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


  <h2>Dashboard Administrador</h2>

<ul>
  <li><a href="/admin/treballador_view.php">Consultar treballador (PDF)</a></li>
  <li><a href="/admin/treballadors_list.php">Llistar treballadors (PDF)</a></li>
  <li><a href="/admin/treballador_create.php">Crear treballador</a></li>
  <li><a href="/admin/treballador_update.php">Modificar treballador</a></li>
  <li><a href="/admin/treballador_delete.php">Esborrar treballador</a></li>
</ul>
</body>
</html>
