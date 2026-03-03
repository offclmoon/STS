<?php

session_start();

    // Store error messages else use empty string :>   

    $errors = 
    [
	'login' => $_SESSION['login_error'] ?? '',
	'register' => $_SESSION['register_error'] ?? ''
    ];

// Determines which form should be active (login or register)
// Stores success message

        $activeForm = $_SESSION['active_form'] ?? 'login';
        $success = $_SESSION['success'] ?? '';

// Clear session messages so they don't appear again after refresh
        unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form'], $_SESSION['success']);

// Function to display an error message if it exists
        function showError($error) {
	       return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

// Function to add the "active" class to the selected form
        function isActiveForm($forname, $activeForm) {
	       return $forname === $activeForm ? 'active' : '';
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SALES TRACKER</title>
	<link rel="stylesheet" href="logindesign1234.css">

</head>
<body>
	<div class="container">

		<!-- SUCCESS MESSAGE -->
		 <?php if (!empty($success)): ?>
        <p class="success-message"><?= $success; ?></p>
    	<?php endif; ?>

		<div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
    <form action="login_register.php" method="post">
        <h2>Login</h2>
        	<?= showError($errors['login']); ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

        <p>Don't have an account?</p>
        <button type="button" onclick="showForm('Register-form')">
            Register
        </button>
    </form>
</div>

		<div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="Register-form">

    <form action="login_register.php" method="post">
        <h2>Register</h2>
        	<?= showError($errors['register']); ?>
        <input type="text" name="name"placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

       
        <button type="submit" name="register">Register</button>

        <p>Already have an account?</p>
        <button type="button" onclick="showForm('login-form')">
            Login
        </button>
    </form>
</div>

	</div>

	<script>
		function showForm(formId) {
    	document.getElementById("login-form").classList.remove("active");
    	document.getElementById("Register-form").classList.remove("active");
    	document.getElementById(formId).classList.add("active");
			}
	</script>

</body>
</html>