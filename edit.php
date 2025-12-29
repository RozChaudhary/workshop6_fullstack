<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

/* Fetch existing student data */
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    header("Location: index.php");
    exit();
}

/* Update student data */
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $updateStmt = $conn->prepare(
        "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?"
    );
    $updateStmt->bind_param("sssi", $name, $email, $course, $id);
    $updateStmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Student</h2>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($student['name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($student['email']) ?>" required>

        <label>Course</label>
        <input type="text" name="course"
               value="<?= htmlspecialchars($student['course']) ?>" required>

        <button type="submit" name="update">Update Student</button>
    </form>

    <br>
    <a href="index.php">Back to Student List</a>
</div>

</body>
</html>
