<?php

$id = $_GET['id'];

$options = [
    'http' => [
        'method' => 'DELETE'
    ]
];

$context = stream_context_create($options);

file_get_contents(
    "https://fanning-landlady-ultimate.ngrok-free.dev/students/$id",
    false,
    $context
);

header("Location: index.php");
?>