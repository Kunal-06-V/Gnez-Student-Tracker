<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name === "" || $email === "" || $course === "") {
        echo "Please fill all fields.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO students (name,email,course) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $course);

    if ($stmt->execute()) {
        header("Location: view.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
