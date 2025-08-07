<?php
include 'includes/db.php';
$filter = $_GET['skill'] ?? '';
$sql = "SELECT * FROM maids";
if (!empty($filter)) {
    $sql .= " WHERE skills LIKE '%$filter%'";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Maids</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Search Results</h1>
    <div class="maid-container">
        <?php while ($maid = $result->fetch_assoc()): ?>
            <div class="maid-card">
                <img src="assets/images/<?php echo htmlspecialchars($maid['image']); ?>" alt="Maid Image">
                <h3><?php echo htmlspecialchars($maid['name']); ?></h3>
                <p><strong>Skills:</strong> <?php echo htmlspecialchars($maid['skills']); ?></p>
                <p><strong>Salary:</strong> ₹<?php echo htmlspecialchars($maid['salary_expectation']); ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
