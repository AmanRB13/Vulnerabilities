<?php
session_start();

// Simulate logged-in user
$_SESSION['user'] = "admin";

// ✅ Step 1: Generate CSRF token (if not already created)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ✅ Step 2: Handle form submission securely
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check if token exists and is valid
    if (!isset($_POST['csrf_token']) || 
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        
        die("❌ CSRF attack detected!");
    }

    // If token is valid → perform action
    echo "✅ Cannot Verify the token";
}
?>

<!-- ✅ Step 3: Include CSRF token in form -->
<form method="POST">
    <input type="hidden" name="csrf_token" 
           value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
    
    <button type="submit">Delete Account</button>
</form>