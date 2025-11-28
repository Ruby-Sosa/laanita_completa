<?php
$path = __DIR__ . '/application/sessions/test.txt';
if (file_put_contents($path, 'prueba')) {
    echo "¡Se pudo escribir!";
} else {
    echo "No se puede escribir en la carpeta sessions.";
}
?>
