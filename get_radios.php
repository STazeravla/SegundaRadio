<?php
header('Content-Type: application/json; charset=utf-8');

$archivo = __DIR__ . '/radios.json';

if (file_exists($archivo)) {
    echo file_get_contents($archivo);
} else {
    echo json_encode([]);
}
?>