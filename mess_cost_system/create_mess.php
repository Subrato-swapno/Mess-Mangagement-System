<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='manager'){
    header("Location: login.php"); exit;
}
$manager_id = $_SESSION['user_id'];
$mess_code = "";

if(isset($_POST['create'])){
    $mess_name = trim($_POST['mess_name']);
    $mess_code = substr(md5(rand()),0,6);
    $conn->query("INSERT INTO mess_rooms (mess_name,mess_code,manager_id) VALUES ('$mess_name','$mess_code','$manager_id')");
    $mess_id = $conn->insert_id;
    $conn->query("UPDATE users SET mess_id='$mess_id' WHERE id='$manager_id'");
    $_SESSION['mess_id'] = $mess_id;
    header("Location: index.php");
    exit;
}

$check = $conn->query("SELECT * FROM mess_rooms WHERE manager_id='$manager_id'");
if($check->num_rows>0){
    $mess = $check->fetch_assoc();
    $mess_code = $mess['mess_code'];
    $_SESSION['mess_id'] = $mess['id'];
}
?>

<!DOCTYPE html>
<html>
<head><title>Create Mess</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<div class="box">
<h2>Create Mess</h2>

<?php if($mess_code): ?>
    <p>✅ Mess already created.</p>
    <p><strong>Mess Name:</strong> <?php echo $mess['mess_name']; ?></p>
    <p><strong>Mess Code:</strong> <?php echo $mess['mess_code']; ?></p>
    <p>Share this code with members to join.</p>
    <a href="index.php" class="btn">Go to Dashboard</a>
<?php else: ?>
    <form method="POST">
        <input type="text" name="mess_name" placeholder="Mess Name" required>
        <button type="submit" name="create" class="btn">Create Mess</button>
    </form>
<?php endif; ?>

</div>
</div>
</body>
</html>
