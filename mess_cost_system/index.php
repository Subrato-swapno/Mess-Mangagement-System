<?php
session_start();
include "db.php";

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get user info
$res = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $res->fetch_assoc();
$mess_id = $user['mess_id'];

// If no mess assigned
if(!$mess_id){
    if($role=='manager') header("Location: create_mess.php");
    else header("Location: join_mess.php");
}

// Get mess info
$mess_info = $conn->query("SELECT * FROM mess_rooms WHERE id='$mess_id'")->fetch_assoc();

// Handle Add Product
if(isset($_POST['add_product'])){
    $p_name = $_POST['product_name'];
    $cost = $_POST['cost'];
    $bought_by = $_POST['bought_by'];
    $date = date('Y-m-d');
    $conn->query("INSERT INTO products (mess_id,product_name,cost,bought_by,date) VALUES ('$mess_id','$p_name','$cost','$bought_by','$date')");
    header("Location: index.php");
}

// Handle Edit Product
if(isset($_POST['edit_product'])){
    $id = $_POST['id'];
    $p_name = $_POST['product_name'];
    $cost = $_POST['cost'];
    $bought_by = $_POST['bought_by'];
    $conn->query("UPDATE products SET product_name='$p_name', cost='$cost', bought_by='$bought_by' WHERE id='$id' AND mess_id='$mess_id'");
    header("Location: index.php");
}

// Handle Delete Product
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id='$id' AND mess_id='$mess_id'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mess Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<!-- Header -->
<div class="header">
    <div class="brand">
        <div class="logo">MS</div>
        <div>
            <h1 class="site-title">Mess Cost System</h1>
            <div class="muted">Welcome, <?php echo $user['name']; ?> (<?php echo ucfirst($role); ?>)</div>
            <div class="muted">Mess: <strong><?php echo $mess_info['mess_name']; ?></strong> | Code: <strong><?php echo $mess_info['mess_code']; ?></strong></div>
        </div>
    </div>
    <a href="logout.php" class="btn">Logout</a>
</div>

<!-- Add Product -->
<div class="box">
<h3>Add Product / Daily Bazar</h3>
<form method="POST">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" name="cost" placeholder="Cost" required>
    <select name="bought_by" required>
        <option value="">-- Who Bought --</option>
        <?php
        $members = $conn->query("SELECT id, name FROM users WHERE mess_id='$mess_id'");
        while($member = $members->fetch_assoc()){
            echo "<option value='".$member['id']."'>".$member['name']."</option>";
        }
        ?>
    </select>
    <button type="submit" name="add_product" class="btn">Add</button>
</form>
</div>

<!-- Products List -->
<div class="box">
<h3>Products List</h3>
<table class="table">
<tr><th>ID</th><th>Name</th><th>Cost</th><th>Bought By</th><th>Date</th><th>Action</th></tr>
<?php
$res = $conn->query("SELECT p.*, u.name as buyer 
                     FROM products p 
                     JOIN users u ON p.bought_by=u.id 
                     WHERE p.mess_id='$mess_id' 
                     ORDER BY p.date DESC");

$total = 0;
while($row=$res->fetch_assoc()){
    $total += $row['cost'];
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['product_name']; ?></td>
        <td><?php echo $row['cost']; ?></td>
        <td><?php echo $row['buyer']; ?></td>
        <td><?php echo $row['date']; ?></td>
        <td>
            <form style="display:inline;" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="text" name="product_name" value="<?php echo $row['product_name']; ?>" required>
                <input type="number" name="cost" value="<?php echo $row['cost']; ?>" required>
                <select name="bought_by" required>
                    <?php
                    $members2 = $conn->query("SELECT id, name FROM users WHERE mess_id='$mess_id'");
                    while($m = $members2->fetch_assoc()){
                        $selected = $m['id']==$row['bought_by'] ? "selected" : "";
                        echo "<option value='".$m['id']."' $selected>".$m['name']."</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="edit_product" class="btn">Edit</button>
            </form>
            <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
        </td>
    </tr>
<?php } ?>
</table>

<!-- Summary -->
<div class="summary">
<div class="card total"><h3>Total Cost</h3><div><?php echo $total; ?> BDT</div></div>
<div class="card avg"><h3>Per Member</h3>
<div>
<?php
$members_count = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE mess_id='$mess_id'")->fetch_assoc()['cnt'];
if($members_count>0) echo round($total/$members_count,2)." BDT";
else echo "0 BDT";
?>
</div></div>
</div>

</div>
</body>
</html>
