<?php
declare(strict_types=1);

function db(): mysqli {
    $host = 'db';
    $user = 'empresa_user';
    $pass = 'empresa_pass';
    $name = 'Empresa';

    $conn = new mysqli($host, $user, $pass, $name);
    if ($conn->connect_error) {
        die("DB connection failed");
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
