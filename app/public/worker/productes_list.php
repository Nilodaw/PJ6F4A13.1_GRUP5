<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/pdf.php';

require_role('treballador');

$db = db();
$res = $db->query("SELECT id, nom, preu FROM Productes ORDER BY id");
$rows = $res->fetch_all(MYSQLI_ASSOC);
$db->close();

$html = '<h2>Llista de productes</h2>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
$html .= '<tr><th>ID</th><th>Nom</th><th>Preu</th></tr>';

foreach ($rows as $p) {
    $html .= '<tr>';
    $html .= '<td>'.h((string)$p['id']).'</td>';
    $html .= '<td>'.h($p['nom']).'</td>';
    $html .= '<td>'.h((string)$p['preu']).'</td>';
    $html .= '</tr>';
}

$html .= '</table>';
$html .= '<hr><p><a href="https://localhost:8443/worker/dashboard.php">Tornar al dashboard</a></p>';

render_pdf($html, 'productes.pdf');
