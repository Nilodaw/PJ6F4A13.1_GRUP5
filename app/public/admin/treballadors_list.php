<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/pdf.php';

require_role('administrador');

$db = db();
$res = $db->query("SELECT id, username, tipus, nom_cognoms, adreca, email, telefon FROM Treballadors ORDER BY id");
$rows = $res->fetch_all(MYSQLI_ASSOC);
$db->close();

$html = '<h2>Llista de treballadors</h2>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
$html .= '<tr>
  <th>ID</th><th>Usuari</th><th>Tipus</th><th>Nom i cognoms</th><th>Email</th><th>Telèfon</th>
</tr>';

foreach ($rows as $t) {
    $html .= '<tr>';
    $html .= '<td>'.h((string)$t['id']).'</td>';
    $html .= '<td>'.h($t['username']).'</td>';
    $html .= '<td>'.h($t['tipus']).'</td>';
    $html .= '<td>'.h($t['nom_cognoms']).'</td>';
    $html .= '<td>'.h($t['email']).'</td>';
    $html .= '<td>'.h($t['telefon']).'</td>';
    $html .= '</tr>';
}

$html .= '</table>';
$html .= '<hr><p><a href="https://localhost:8443/admin/dashboard.php">Tornar al dashboard</a></p>';

render_pdf($html, 'treballadors.pdf');
