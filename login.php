<?php
session_start();
include("config.php");

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Use prepared statements to prevent SQL injection
    $sql = "SELECT * FROM users WHERE Email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Preparation failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);

    if (!$stmt->execute()) {
        die("Execution failed: " . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Email not found.");
    }

    $user = $result->fetch_assoc();
    $hashedPassword = $user['Password'];

    if (!password_verify($password, $hashedPassword)) {
        die("Password is not correct");
    }

    $emailVerifiedAt = $user['email_verified_at'];

    if ($emailVerifiedAt == null) {
        die("Please verify your email <a href='email-verification.php?Email=" . $email . "'>from here</a>");
    }

    $_SESSION["email"] = htmlspecialchars($email); // HTML encode the email
    $_SESSION["id"] = $user['id'];


	if (isset($_POST['remember_me'])) {
		// Generate a secure token and store it in the database and in a cookie
		$token = bin2hex(random_bytes(32)); // Generate a 64-character token
		$sql = "UPDATE users SET remember_me_token = ? WHERE Email = ?";
		$stmt2 = $conn->prepare($sql); // Create a new prepared statement object for the second query
	
		if (!$stmt2) {
			die("Preparation failed: " . $conn->error);
		}
	
		$stmt2->bind_param("ss", $token, $email);
	
		if (!$stmt2->execute()) {
			die("Execution failed: " . $stmt2->error);
		}
	
		// Close the prepared statement for the second query
		$stmt2->close();
	
		$cookie_name = "remember_me_cookie";
		$cookie_value = $email . "|" . $token;
		$cookie_expiration = time() + 30 * 24 * 60 * 60; // 30 days
		setcookie($cookie_name, $cookie_value, $cookie_expiration, "/");
	}
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head> 
	<title>Login-Urban-Clothing</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util2.css">
	<link rel="stylesheet" type="text/css" href="css/main2.css">
<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-form-title" style="background-position: bottom; background-image: url(images/wallpaperflare.com_wallpaper\ \(2\).jpg);">
					<span class="login100-form-title-1">
						Sign In
					</span>
				</div>

				<form class="login100-form validate-form" method="Post">
					<div class="wrap-input100 validate-input m-b-26" data-validate="Email is required">
						<span class="label-input100">Email</span>
						<input class="input100" type="email" name="email" placeholder="Enter username">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input m-b-18" data-validate = "Password is required">
						<span class="label-input100">Password</span>
						<input class="input100" id="password-field" type="password" name="password" placeholder="Enter password">
						<span class="focus-input100"></span>
					</div>
					<div class="flex-sb-m w-full p-b-30">
						
						<div class="contact100-form-checkbox" >
							<input  type="checkbox" name="remember_me"> <kuch class="fw-light">Remember Me</kuch>
							
						</div>
						

						<div>
							<a href="#" class="txt1">
								Forgot Password?
							</a>
						</div>
					</div>

					<div class="">
						<a class="txt1" href="register.php">Create account?</a>	
						</div>
						<br><br>
					<div class="container-login100-form-btn">
					<input type="submit"  name="login" value="Login" class="login100-form-btn">
							
						
					</div>
				</form>
			</div>
		</div>
	</div>
	
<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>