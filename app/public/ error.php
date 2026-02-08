<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
start_session();
?>
<!doctype html>
<html lang="ca">
<head><meta charset="utf-8"><title>Error</title></head>
<body>
  <h2>Error d'accés</h2>
  <p>No estàs autoritzat per accedir a aquesta pàgina.</p>
  <p><a href="/logout.php">Logout</a></p>
</body>
</html>
