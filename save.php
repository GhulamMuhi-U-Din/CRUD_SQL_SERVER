<?php

$data = [
    "name" => $_POST['name'],
    "age" => (int)$_POST['age'],
    "city" => $_POST['city']
];

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];

$context = stream_context_create($options);

$response = file_get_contents(
    "https://fanning-landlady-ultimate.ngrok-free.dev/students",
    false,
    $context
);

echo "<pre>";
print_r($response);
echo "</pre>";