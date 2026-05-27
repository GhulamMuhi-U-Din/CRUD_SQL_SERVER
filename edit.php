<?php
$id = $_GET['id'];

$api = "https://fanning-landlady-ultimate.ngrok-free.dev/students/".$id;

$response = file_get_contents($api);
$student = json_decode($response, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post" action="update.php?id=<?php echo $id; ?>">
    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($student['name']); ?>">

    <br><br>

    Age:
    <input type="number" name="age"
           value="<?php echo htmlspecialchars($student['age']); ?>">

    <br><br>

    City:
    <input type="text" name="city"
           value="<?php echo htmlspecialchars($student['city']); ?>">

    <br><br>

    <button type="submit">Update Student</button>
</form>

</body>
</html>