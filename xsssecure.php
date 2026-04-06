<?php
// XSS Vulnerable Example
$name = $_GET['name'] ?? 'Guest';
?>

<!DOCTYPE html>
<html>
<head>
    <title>XSS Demo</title>
</head>
<body>
    <h2>Welcome <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></h2>

    <form method="GET">
        <input type="text" name="name" placeholder="Enter your name">
        <button type="submit">Submit</button>
    </form>
</body>
</html>