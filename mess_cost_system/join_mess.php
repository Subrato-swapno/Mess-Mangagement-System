<?php
session_start();
include "db.php";

// Must be logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// If already joined a mess, redirect to dashboard
if(isset($_SESSION['mess_id']) && $_SESSION['mess_id']){
    header("Location: index.php");
    exit;
}

$error = "";

if(isset($_POST['join_mess'])){
    $mess_name = trim($_POST['mess_name']);
    $mess_code = trim($_POST['mess_code']);
    $user_id = $_SESSION['user_id'];

    $res = $conn->query("SELECT * FROM mess_rooms WHERE mess_name='$mess_name' AND mess_code='$mess_code'");
    if($res->num_rows > 0){
        $mess = $res->fetch_assoc();
        $mess_id = $mess['id'];

        // Update user mess_id
        $conn->query("UPDATE users SET mess_id='$mess_id' WHERE id='$user_id'");

        // Update session
        $_SESSION['mess_id'] = $mess_id;

        header("Location: index.php");
        exit;
    } else {
        $error = "❌ Mess Name or Code invalid!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Join Mess</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="box">
<h2>Join Mess</h2>
<?php if($error) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>
<form method="POST">
    <input type="text" name="mess_name" placeholder="Mess Name" required>
    <input type="text" name="mess_code" placeholder="Mess Code" required>
    <button type="submit" name="join_mess" class="btn">Join Mess</button>
</form>
<p>Or contact your manager if you don’t have a mess code yet.</p>
</div>
</div>
</body>
</html>
