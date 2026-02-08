<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/db.php';

$adminUser = 'admin1';
$newPassword = 'Admin1234!';

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$conn = db();
$stmt = $conn->prepare("UPDATE Treballadors SET password_hash=? WHERE username=?");
$stmt->bind_param("ss", $hash, $adminUser);
$stmt->execute();

echo "OK. Admin '$adminUser' pass: $newPassword";

$stmt->close();
$conn->close();
