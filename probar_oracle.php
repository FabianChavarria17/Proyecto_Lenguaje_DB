
<?php

require_once __DIR__ . '/config/config.php';

echo "Probando conexión con Oracle...<br>";

$conn = @oci_connect(
    DB_USER,
    DB_PASS,
    DB_CONN,
    'AL32UTF8'
);

if (!$conn) {
    $error = oci_error();
    echo "ERROR DE CONEXIÓN:<br>";
    echo htmlspecialchars($error['message']);
    exit;
}

echo "¡CONEXIÓN EXITOSA CON ORACLE!";

oci_close($conn);
