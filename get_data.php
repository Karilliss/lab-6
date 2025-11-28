<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$file = 'accordion_data.json';

if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$data = file_get_contents($file);

if ($data === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Помилка при читанні даних']);
    exit;
}

echo $data;
?>