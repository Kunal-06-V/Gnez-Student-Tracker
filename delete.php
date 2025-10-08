<?php
include 'db_connect.php';
if (!isset($_GET['id'])) { header("Location: view.php"); exit; }
$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: view.php");
    exit;
} else {
    echo "Error deleting: " . $conn->error;
}
$stmt->close();
$conn->close();
?>
