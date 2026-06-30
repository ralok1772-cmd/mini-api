<?php

header('Content-Type: application/json');

$tips = [
    "Roz 2 ghante padhai karo",
    "Notes banao",
    "Har din practice karo",
    "Time par so jao",
    "Questions solve karo"
];

echo json_encode($tips);