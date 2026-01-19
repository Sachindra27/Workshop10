<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    if (!$email) {
        $message = "Invalid email format.";
    } elseif (empty($password) || strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (email, password) VALUES (:email, :password)";
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword
            ]);
            $message = "Signup successful. Redirecting to login...";
            header("refresh:2;url=login.php");
        } catch (PDOException $e) {
            $message = "Signup failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Signup</title></head>
<body>

<h2>Signup</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    Email:<br>
    <input type="text" name="email"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Signup</button>
</form>

<a href="login.php">Go to Login</a>
</body>
</html>
