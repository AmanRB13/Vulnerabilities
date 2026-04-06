<?php
session_start();
$_SESSION['user'] = "admin";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "Account Deleted!";
}
?>

<form method="POST">
    <button type="submit">Delete Account</button>
</form>