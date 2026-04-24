<?php
include 'db.php';

// Fetch all students
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);
$students = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - View All Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Student Portal</h1>
            <p>Manage Student Records</p>
        </header>

        <div class="content">
            <div class="btn-group">
                <a href="index.php" class="btn btn-primary">📋 View All</a>
                <a href="add.php" class="btn btn-success">➕ Add Student</a>
            </div>

            <?php
            if (isset($_GET['success'])) {
                echo '<div class="success-message">';
                if ($_GET['success'] == 'added') {
                    echo '✓ Student added successfully!';
                } elseif ($_GET['success'] == 'updated') {
                    echo '✓ Student updated successfully!';
                } elseif ($_GET['success'] == 'deleted') {
                    echo '✓ Student deleted successfully!';
                }
                echo '</div>';
            }
            ?>

            <h2>All Students</h2>

            <?php if (count($students) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Roll No</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['id']); ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-warning">✎ Edit</a>
                                        <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">🗑 Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>No students found. <a href="add.php" style="color: #667eea; text-decoration: underline;">Add one now!</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
