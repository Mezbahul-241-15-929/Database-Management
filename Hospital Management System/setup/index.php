<?php
$setup_complete = false;
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['setup'])) {
    $conn = new mysqli('localhost', 'root', '');
    
    if ($conn->connect_error) {
        $message = "❌ Connection Failed: " . $conn->connect_error;
    } else {
        $sql_file = __DIR__ . '/../Database/database_setup.sql';
        
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            $queries = array_filter(explode(';', $sql_content));
            
            $success = true;
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query) && !$conn->query($query)) {
                    $message = "❌ Error: " . $conn->error;
                    $success = false;
                    break;
                }
            }
            
            if ($success) {
                $message = "✅ Database setup completed!";
                $setup_complete = true;
            }
        } else {
            $message = "❌ database_setup.sql not found!";
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Setup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <div class="setup-icon">🏥</div>
            <h1>Hospital Management System</h1>
            <p>Database Setup</p>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $setup_complete ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$setup_complete): ?>
            <form method="POST">
                <button type="submit" name="setup" class="btn btn-setup">⚙️ Setup Database</button>
            </form>
        <?php else: ?>
            <div class="setup-form">
                <a href="../index.php" class="btn btn-proceed">✅ Go to Dashboard</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
