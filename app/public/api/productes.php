<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';

header('Content-Type: application/json; charset=utf-8');

$db = db();
$res = $db->query("SELECT id, nom, preu FROM Productes ORDER BY id");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$db->close();

echo json_encode($rows, JSON_UNESCAPED_UNICODE);
