<?php include 'header.php'; ?>
<?php include 'db_connect.php'; ?>

<h2>All Students</h2>
<div class="table-wrap">
<?php
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
if ($result->num_rows > 0) {
    echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Added</th><th>Actions</th></tr>";
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>".htmlspecialchars($row['name'])."</td>
                <td>".htmlspecialchars($row['email'])."</td>
                <td>".htmlspecialchars($row['course'])."</td>
                <td>{$row['created_at']}</td>
                <td class='actions'>
                  <a class='edit-btn' href='edit.php?id={$row['id']}'>Edit</a>
                  <button class='delete-btn' onclick='confirmDelete({$row['id']})'>Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No students yet. Add one!</p>";
}
$conn->close();
?>
</div>

<?php include 'footer.php'; ?>
