<?php include 'header.php'; ?>
<h2>Register Student</h2>

<form class="form-card" method="POST" action="insert.php">
  <label>Name</label>
  <input type="text" name="name" placeholder="Type name" required>

  <label>Email</label>
  <input type="email" name="email" placeholder="you@site.com" required>

  <label>Course</label>
  <input type="text" name="course" placeholder="e.g., Web Dev" required>

  <button class="btn" type="submit">✨ Register</button>
</form>

<?php include 'footer.php'; ?>