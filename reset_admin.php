<?php
require_once 'backend/config.php';

$email = 'admin@pixora.com';
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $stmt = $conn->prepare("UPDATE users SET password = :pass WHERE email = :email");
    $stmt->execute([
        ':pass' => $hashed_password,
        ':email' => $email
    ]);

    if ($stmt->rowCount() > 0) {
        echo "<h1 style='color:green;'>✅ Success! Admin password has been reset to: <b>admin123</b></h1>";
        echo "<p>Please delete this file (reset_admin.php) after use for security.</p>";
        echo "<a href='login.php'>Go to Login Page</a>";
    } else {
        echo "<h1 style='color:orange;'>⚠️ No changes made.</h1>";
        echo "<p>Either the email <b>$email</b> was not found, or the password was already the same.</p>";
        echo "<a href='login.php'>Go to Login Page</a>";
    }
} catch (PDOException $e) {
    echo "<h1 style='color:red;'>❌ Error: " . $e->getMessage() . "</h1>";
}
?>
