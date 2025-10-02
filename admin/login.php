<?php
session_start();
?>

<?php
include('config.php');

if (isset($_POST["login"]))
{
    $email = $_POST["email"];
    $password = $_POST["password"];

    // check if credentials are okay, and email is verified
    $sql = "SELECT * FROM admin WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 0)
    {
        die("<script>alert('Email not found.')</script>");
    }

    $user = mysqli_fetch_object($result);
    
    //$user2 = mysqli_fetch_assoc();

    if (!password_verify($password, $user->Password))
    {
        die("<script>alert('Password is not correct')</script>");
    }

    
    $_SESSION["email2"] = $email ;
    echo "<p>Your login logic here</p>";
    header('Location:index.php');
    
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Title -->
    <title>Login | Admin Urban Clothing</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <!-- Favicon -->
    <link rel="shortcut icon" href="public/img/favicon.ico">

    <!-- Template -->
    <link rel="stylesheet" href="public/graindashboard/css/graindashboard.css">
  </head>

  <body class="">

    <main class="main">

      <div class="content">

			<div class="container-fluid pb-5">

				<div class="row justify-content-md-center">
					<div class="card-wrapper col-12 col-md-4 mt-5">
						
						<div class="card">
							<div class="card-body">
								<h4 class="card-title">Login</h4>
								<form method="post">
									<div class="form-group">
										<label for="email">E-Mail Address</label>
										<input id="email" type="email" class="form-control" name="email" required="" autofocus="">
									</div>

									<div class="form-group">
										<label for="password">Password
										</label>
										<input id="password" type="password" class="form-control" name="password" required="">
										<div class="text-right">
											<a href="password-reset.html" class="small">
												Forgot Your Password?
											</a>
										</div>
									</div>

									
									<div class="form-group no-margin">
										<input type="submit" class="btn btn-primary btn-block" name="login" value="Sign In"> 
																			
									</div>
									
								</form>
							</div>
						</div>
						<footer class="footer mt-3">
							<div class="container-fluid">
								<div class="footer-content text-center small">
									<span class="text-muted">&copy; 2023 Urban Clothing. All Rights Reserved.</span>
								</div>
							</div>
						</footer>
					</div>
				</div>
			</div>

      </div>
    </main>

	<script src="public/graindashboard/js/graindashboard.js"></script>
    <script src="public/graindashboard/js/graindashboard.vendor.js"></script>
  </body>
</html>

<?php 

?>