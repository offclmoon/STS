<?php
session_start();
include "../ADMIN/configdb.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("SELECT name, email, address FROM db_sts WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Profile Settings</title>
<link rel="stylesheet" type="text/css" href="systemdesign1.css">

<style>
     body{
     background-image: url(https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjEwMTYtYy0wMmQta3NoNnFkcWcuanBn.jpg) ; padding-top: 100px; 
     padding-left: 400px; 
     background-size: cover; 
     background-repeat: repeat-x;  
     position: center; 


.container{
    width:500px;
    margin:80px auto;
    background:white;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    overflow:hidden;
}

.header{
    background:#1e90ff;
    color:white;
    padding:20px;
    text-align:center;
}

.body{
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:15px 5px;
    border-bottom:1px solid #eee;
}

.label{
    font-weight:bold;
    color:#555;
    width:40%;
}

.value{
    color:#222;
}

input{
    width:100%;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.edit-btn{
    background:#1e90ff;
    color:white;
    margin-top:20px;
}

.save-btn{
    background:#28a745;
    color:white;
    margin-top:20px;
    display:none;
}

.cancel-btn{
    background:#dc3545;
    color:white;
    margin-top:10px;
    display:none;
}

/* Logo inside navbar */
.logo-wrap{
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-wrap img{
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.store-name{
    font-size: 20px;
    font-weight: 700;
    color: #00e5ff;
}
</style>
</head>

<body>

    <nav id="navb" class="navbar">
        <div id="divb" class="navdiv"> 

            <!-- LOGO + STORE NAME -->
        <div class="logo-wrap">
            <img src="assets/image/logosts.png" alt="Store Logo">
            <div class="store-name">SALES TRACKER SYSTEM</div>
        </div>

            <ul id="ulb">
                <li><a href="dashboard.php">HOME</a></li>
            <li><a href="info.php">ABOUT</a></li>
            <li><a href="inventory.php">INVENTORY</a></li>
            <li><a href="summary.php">SUMMARY</a></li>
            <div class="menu">
                <li class="btn7">SETTING

                <div class="content">
                    <a href="myprof.php">Profile </a>
                    <a href="logout.php">Logout </a>
                    
                </div>
            </div>
            
            </ul>
        </div>
    </nav>

<div class="container">
<div class="header">
<h2>Profile Settings</h2>
</div>

<div class="body">

<form action="setting_backend.php" method="POST" id="profileForm">

<table>

<tr>
<td class="label">Name</td>
<td class="value">
    <span class="view"><?= htmlspecialchars($user['name']) ?></span>
    <input type="text" name="account_name" value="<?= htmlspecialchars($user['name']) ?>" class="edit" style="display:none;">
</td>
</tr>

<tr>
<td class="label">Email</td>
<td class="value">
    <span class="view"><?= htmlspecialchars($user['email']) ?></span>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="edit" style="display:none;">
</td>
</tr>

<tr>
<td class="label">Address</td>
<td class="value">
    <span class="view"><?= htmlspecialchars($user['address'] ?? 'Not Set') ?></span>
    <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" class="edit" style="display:none;">
</td>
</tr>

<tr>
<td class="label">Password</td>
<td class="value">
    <span class="view">********</span>
    <input type="password" name="password" placeholder="Enter new password" class="edit" style="display:none;">
</td>
</tr>

</table>

<button type="button" class="edit-btn" onclick="enableEdit()">Edit Profile</button>

<button type="submit" name="update_account" class="save-btn" id="saveBtn">Save Changes</button>
<button type="button" class="cancel-btn" id="cancelBtn" onclick="cancelEdit()">Cancel</button>

</form>

</div>
</div>

<script>
function enableEdit(){
    document.querySelectorAll(".view").forEach(el => el.style.display="none");
    document.querySelectorAll(".edit").forEach(el => el.style.display="block");

    document.querySelector(".edit-btn").style.display="none";
    document.getElementById("saveBtn").style.display="block";
    document.getElementById("cancelBtn").style.display="block";
}

function cancelEdit(){
    location.reload();
}
</script>

</body>
</html>