<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $age = (int) $_POST['age'];
    $gender = $_POST['gender'];
    $skills = isset($_POST['skills']) ? implode(',', $_POST['skills']) : '';
    $availability = $_POST['availability'];
    $salary = (float) $_POST['salary'];
    $contact = $_POST['contact'];
    $added_by = $_SESSION['user_id'];

    // File upload
    $image = $_FILES['image']['name'];
    $target = "../assets/images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO maids (name, age, gender, skills, availability, salary_expectation, contact_info, image, added_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssdssi", $name, $age, $gender, $skills, $availability, $salary, $contact, $image, $added_by);
    $stmt->execute();

    echo "<p class='success'>Maid added successfully!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Maid</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="form-container">
    <h2>Add Maid Details</h2>
    <form method="POST" enctype="multipart/form-data">
      <label for="name">Name:</label>
      <input type="text" name="name" required>

      <label for="age">Age:</label>
      <input type="number" name="age" required>

      <label for="gender">Gender:</label>
      <select name="gender" required>
        <option value="Female">Female</option>
        <option value="Male">Male</option>
        <option value="Other">Other</option>
      </select>

      <label for="skills">Skills (Ctrl+Click to select multiple):</label>
      <select name="skills[]" multiple required>
        <option value="Cooking">Cooking</option>
        <option value="Cleaning">Cleaning</option>
        <option value="Babysitting">Babysitting</option>
        <option value="Laundry">Laundry</option>
      </select>

      <label for="availability">Availability:</label>
      <select name="availability" required>
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
      </select>

      <label for="salary">Salary Expectation (INR):</label>
      <input type="number" name="salary" required>

      <label for="contact">Contact Info:</label>
      <input type="text" name="contact" required>

      <label for="image">Upload Image:</label>
      <input type="file" name="image" accept="image/*" required>

      <button type="submit">Add Maid</button>
    </form>
  </div>
</body>
</html>
