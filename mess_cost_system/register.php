<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "❌ This email is already registered. Try logging in.";
    } else {
        $conn->query("INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','$role')");
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['role'] = $role;

        if($role=='manager'){
            header("Location: create_mess.php");
        } else {
            header("Location: join_mess.php");
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<div class="box">
<h2>Register</h2>

<?php if($error) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="manager">Mess Manager</option>
        <option value="member">Member</option>
    </select>
    <button type="submit" name="register" class="btn">Register</button>
</form>
<br>
<p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</div>
</body>
</html>
