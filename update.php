<?php

$id = $_GET['id'];

$data = [
    "name" => $_POST['name'],
    "age" => (int)$_POST['age'],
    "city" => $_POST['city']
];

$options = [
    'http' => [
        'method' => 'PUT',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];

$context = stream_context_create($options);

file_get_contents(
    "https://fanning-landlady-ultimate.ngrok-free.dev/students/".$id,
    false,
    $context
);

header("Location: index.php");
exit;
?>