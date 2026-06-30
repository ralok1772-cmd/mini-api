<?php

header('Content-Type: application/json');

$name = $_GET['name'] ?? 'Guest';

$data = [
    "message" => "Namaste " . htmlspecialchars($name) . "! Aapka Mini API me swagat hai."
];

echo json_encode($data);