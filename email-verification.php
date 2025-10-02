<?php
include('config.php');
if (isset($_POST["verify_email"]))
{
    $email = $_POST["email"];
    $verification_code = $_POST["verification_code"];

    // connect with database
    
    // mark email as verified
    $sql = "UPDATE users SET email_verified_at = NOW() WHERE Email = '" . $email . "' AND verification_code = '" . $verification_code . "'";
    $result  = mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) == 0)
    {
        die("Verification code failed.");
    }
header('location: login.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/verifystyle.css">
    <title>Email Verification</title>
    <link rel="icon" type="image/png" href="images/icons/favicon.png"/>
</head>
<body>
    <div class="container">
      <div class="login form">
        <header>Email Verification</header>
        <form method="post" action="email-verification.php">
        <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>" required>
    <input type="text" name="verification_code" placeholder="Enter verification code" required />

    <input type="submit" class="button" name="verify_email" value="Verify Email">

          <!--<input type="text" placeholder="Verify Code" name>
          <input type="button" class="button" value="Verify">
-->
</form>
      </div>
    </div>
  </body>
</html>
