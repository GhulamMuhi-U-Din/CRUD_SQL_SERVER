<?php

$api = "https://fanning-landlady-ultimate.ngrok-free.dev/students";

/* DELETE */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $options = [
        'http' => [
            'method' => 'DELETE'
        ]
    ];

    file_get_contents(
        $api . "/" . $id,
        false,
        stream_context_create($options)
    );

    header("Location: index.php");
    exit;
}

/* SAVE / UPDATE */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = trim($_POST['id']);

    $data = [
        "name" => $_POST['name'],
        "age" => (int)$_POST['age'],
        "city" => $_POST['city']
    ];

    if ($id != "") {
        $method = "PUT";
        $url = $api . "/" . $id;
    } else {
        $method = "POST";
        $url = $api;
    }

    $options = [
        'http' => [
            'method' => $method,
            'header' => "Content-Type: application/json\r\n",
            'content' => json_encode($data),
            'ignore_errors' => true
        ]
    ];

    file_get_contents(
        $url,
        false,
        stream_context_create($options)
    );

    header("Location: index.php");
    exit;
}

/* EDIT MODE */
$editMode = false;

$studentData = [
    "id" => "",
    "name" => "",
    "age" => "",
    "city" => ""
];

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);

    $response = file_get_contents($api . "/" . $id);

    if ($response) {
        $student = json_decode($response, true);

        if ($student) {
            $editMode = true;
            $studentData = $student;
        }
    }
}

/* LOAD LIST */
$response = file_get_contents($api);
$students = json_decode($response, true);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        form {
            display: grid;
            gap: 12px;
            margin-bottom: 20px;
        }

        input {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            padding: 12px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .save-btn {
            background: green;
        }

        .update-btn {
            background: orange;
        }

        .student-card {
            background: #f8f8f8;
            padding: 15px;
            margin-top: 10px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #3498db;
        }

        .actions a {
            text-decoration: none;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            margin-left: 5px;
        }

        .edit {
            background: #3498db;
        }

        .delete {
            background: #e74c3c;
        }

        .cancel {
            background: gray;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>🎓 Student CRUD Learning</h2>

    <form method="post">

        <input type="hidden"
               name="id"
               value="<?php echo htmlspecialchars($studentData['id']); ?>">

        <input type="text"
               name="name"
               required
               placeholder="Student Name"
               value="<?php echo htmlspecialchars($studentData['name']); ?>">

        <input type="number"
               name="age"
               required
               placeholder="Age"
               value="<?php echo htmlspecialchars($studentData['age']); ?>">

        <input type="text"
               name="city"
               required
               placeholder="City"
               value="<?php echo htmlspecialchars($studentData['city']); ?>">

        <?php if ($editMode): ?>
            <button class="update-btn" type="submit">Update Student</button>
            <a href="index.php" class="actions cancel" style="text-align:center; padding:12px; color:white; text-decoration:none;">Cancel</a>
        <?php else: ?>
            <button class="save-btn" type="submit">Save Student</button>
        <?php endif; ?>

    </form>

    <hr>

    <?php
    if (!empty($students)) {
        foreach ($students as $student) {
            ?>
            <div class="student-card">

                <div>
                    👤 <strong><?php echo htmlspecialchars($student['name']); ?></strong>
                    |
                    🎂 <?php echo htmlspecialchars($student['age']); ?>
                    |
                    🏙 <?php echo htmlspecialchars($student['city']); ?>
                </div>

                <div class="actions">
                    <a class="edit"
                       href="index.php?edit=<?php echo $student['id']; ?>">
                        Edit
                    </a>

                    <a class="delete"
                       href="index.php?delete=<?php echo $student['id']; ?>"
                       onclick="return confirm('Delete this student?')">
                        Delete
                    </a>
                </div>

            </div>
            <?php
        }
    }
    ?>

</div>

</body>
</html>