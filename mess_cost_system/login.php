<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows>0){
        $user = $res->fetch_assoc();

        // Verify password
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['mess_id'] = $user['mess_id'] ?? null;

            // Redirect based on role and mess status
            if($user['role']=='manager'){
                if($user['mess_id']) header("Location: index.php");
                else header("Location: create_mess.php");
            } else { // member
                if($user['mess_id']) header("Location: index.php");
                else header("Location: join_mess.php");
            }
            exit;
        } else {
            $error = "❌ Wrong password";
        }
    } else {
        $error = "❌ Email not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="box">
<h2>Login</h2>

<?php if($error) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login" class="btn">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</div>
</body>
</html>
