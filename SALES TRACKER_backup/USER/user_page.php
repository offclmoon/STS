<?php
session_start();
if (!isset($_SESSION['email'])) {
	header("Location: login.php");
	exit();
}

?>

	<!DOCTYPE html>
	<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>USER PAGE</title>
		<link rel="stylesheet" type="text/css" href="logindesign1234.css">
	</head>
	<body id="user-page" >

		 <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h2 class="logo">SALES<br>TRACKER</h2>

            <nav>
                <a href="#" class="active">HOME</a>
                <a href="#">PERFORMANCE <br> SHOWCASE</a>
                <a href="#">PRODUCT PRICING <br> AND LISTING</a>
                <a href="#">PRODUCT SOLD <br>DEDUCTION</a>
                <a href="#"> PRODUCT LOW <br> INVENTORY</a>
                 <a href="#"> OFFICIAL CONTACT <br> PAGE <br> INVENTORY</a>
            </nav>
        </aside>


		
			<div class="content">
    <h1>
        WELCOME! USER, <span><?= $_SESSION['name']; ?></span> AT SALES TRACKER SYSTEM
    </h1>
    <p>MANAGE YOUR BUSINESS AT IT'S FULLEST</p>

    <button onclick="window.location.href='logout.php'">Logout</button>
</div>

		

	</body>
	</html>