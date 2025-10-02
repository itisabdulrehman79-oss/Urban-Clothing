<!-- install phpmailer -->

<?php
include('config.php');
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';
require 'vendor/PHPMailer/PHPMailer/src/Exception.php';
require 'vendor/PHPMailer/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/PHPMailer/src/SMTP.php';


if (isset($_POST["register"]))
{
    $name = $_POST["name"];
    $email = $_POST["email"];
	$contact = $_POST["contact"];
    $password = $_POST["pass"];
    $rpassword = $_POST["rpass"];
    if($password == $rpassword){
        $query = "Select * from users where Email = '$email'";
	
	$run = mysqli_query($conn,$query);
	$count = mysqli_num_rows($run);
  
	if($count)
	    {
			  echo '<script>alert("Email already exists") </script>';
		}
        else{
        //Instantiation and passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            //Enable verbose debug output
            $mail->SMTPDebug = 0; //SMTP::DEBUG_SERVER;
    
            //Send using SMTP
            $mail->isSMTP();
    
            //Set the SMTP server to send through
            $mail->Host = "smtp.gmail.com";
    
            //Enable SMTP authentication
            $mail->SMTPAuth = true;
    
            $mail->Timeout = 60;
    
            //SMTP username
            $mail->Username = "developerdrive4@gmail.com";
    
            //SMTP password
            $mail->Password = "bgcbyqktrmhllrcc";
    
            //Enable TLS encryption;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    
            //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
            $mail->Port = 465;
    
            //Recipients
            $mail->setFrom("developerdrive4@gmail.com", "Developer-Drive");
    
            //Add a recipient
            $mail->addAddress($email, $name);
    
            //Set email format to HTML
            $mail->isHTML(true);
    
            $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
    
            $mail->Subject = 'Email verification';
            $mail->Body    = '<p style="font-size: 18px;"><b>Welcome</b> to the Developer Drive Cummunity</p>
            <p style="font-size: 18px;">Please verify your email address using the code below to complete account registeration</p>
            <p style="font-size: 18px;">Your verification code is: <b style="font-size: 30px;">' . $verification_code . '</b></p><a class="btn btn-sm btn-info" style="margin:4px 0px 4px 10px ;" href="localhost\uc\email-verification.php?verification_code='. $verification_code .'">Verify Now</a>
			';
    
            $mail->send();
            // echo 'Message has been sent';
    
            $encrypted_password = password_hash($password, PASSWORD_DEFAULT);
    
            // connect with database
            
            // insert in users table
            $sql = "INSERT INTO users(Username, Email, Contact,Password,  verification_code, email_verified_at) VALUES ('" . $name . "', '" . $email . "','" . $contact . "', '" . $encrypted_password . "', '" . $verification_code . "', NULL)";
            $result = mysqli_query($conn, $sql);
    
            if($result){
                header("Location: email-verification.php?email=".$email);
            }
            else {
                echo "Error";
            }
          
            exit();
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    
        }
}
else {
	
    echo "<script>alert('password and repeat is not match')</script>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head> 
	<title>Registration-Urban-Clothing</title>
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

<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<script src="https://code.jquery.com/jquery-3.3.1.js" integrity="sha256-2Kok7MbOyxpgUVvAk/HJ2jigOSYS2auK4Pfzbm7uH60=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
        crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
       
</head>

<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-form-title" style="background-position: bottom; background-image: url(images/wallpaperflare.com_wallpaper\ \(2\).jpg);">
					<span class="login100-form-title-1">
						Sign Up
					</span>
				</div>

				<form class="login100-form validate-form" method="post">
					<div class="wrap-input100 validate-input m-b-26" data-validate="Username is required">
						<span class="label-input100">Name</span>
						<input class="input100" type="text" name="name" placeholder="Enter username">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input m-b-26" data-validate="Email is required">
						<span class="label-input100">Email</span>
						<input class="input100" type="email" name="email" placeholder="Enter Email">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input m-b-26" data-validate="Contact Number is required">
						<span class="label-input100">Contact</span>
						<input class="input100" type="number" id="contact" name="contact" maxlength="11" placeholder="Enter Contact Number">
						<span class="focus-input100"></span>
					</div>

					<script>
						// Get the input element
						var contactInput = document.getElementById("contact");
					
						// Add an event listener to restrict the input length
						contactInput.addEventListener("input", function () {
							if (this.value.length > 11) {
								this.value = this.value.slice(0, 11); // Limit to 11 characters
							}
						});

						
                    
		                $(document).ready(function(){
		                $('#password-field2').keyup(function(){
                    var pw = $('#password-field').val();
                    var rpw =$('#password-field2').val();
                    if(rpw != pw)
                    {
                      $('#showErrorPw').html('Password does not match');
                      $('#showErrorPw').css('color','red');
                      return false;
                    }
                    else
                    {
                      $('#showErrorPw').html('');
                      return true;
                    }
                    });

                    });

				
					</script>
				<script>
function togglePassword() {
    var x = document.getElementById("password-field");
    var y = document.getElementById("password-field2");
    var checkbox = document.querySelector("input[type=checkbox]");
    
    if (checkbox.checked) {
        x.type = "text";
        y.type = "text";
    } else {
        x.type = "password";
        y.type = "password";
    }
}
</script>	
					
					
					
					
					<div class="wrap-input100 validate-input m-b-18" data-validate = "Password is required">
						<span class="label-input100">Password</span>
							<input class="input100" id="password-field" type="password" name="pass" placeholder="Enter password">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input m-b-18" data-validate = "Repeat Password is required">
						<span class="label-input100">Repeat Password</span>
							<input class="input100" id="password-field2" type="password" name="rpass" placeholder="Repeat password">
							<span class="focus-input100"></span>
							<div class="form-group" id="showErrorPw">
                 			</div>
						  	</div>
							  
							<div class="m-b-18">
							
							<input type="checkbox" class="mt-2" onclick="togglePassword()"> Show Password
							
					</div>	
						
					<br>
							
					<div class="validate-input m-b-18">
						<a href="login.php">Already have an account?</a>
					</div>
					<div class="container-login100-form-btn">
						<input type="submit"  name="register" value="Register" class="login100-form-btn">
							
						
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