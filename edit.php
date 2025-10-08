<?php include 'db_connect.php'; ?>
<?php
if (!isset($_GET['id'])) { header("Location: view.php"); exit; }
$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT id,name,email,course FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { echo "Not found."; exit; }
$row = $res->fetch_assoc();
?>
<?php include 'header.php'; ?>

<h2>Edit Student</h2>
<form class="form-card" method="POST" action="update.php?id=<?php echo $row['id']; ?>">
  <label>Name</label>
  <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

  <label>Course</label>
  <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required>

  <button class="btn" type="submit">Save Changes</button>
</form>

<?php include 'footer.php'; ?>
<?php $stmt->close(); $conn->close(); ?>
