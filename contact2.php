<?php
session_start();

$user_id = $_SESSION["id"];
include('config.php');
$squery = "SELECT Username FROM users WHERE id = '$user_id'";
$srun = mysqli_query($conn, $squery);
$sresult = mysqli_fetch_assoc($srun);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

if (isset($_POST['submit'])) {
    $name = $sresult['Username'];
    $email = $_POST['email'];
    $body = $_POST['body'];

    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = 0; // Enable debugging
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Timeout = 60;
        $mail->Username = "developerdrive4@gmail.com";
        $mail->Password = "bgcbyqktrmhllrcc";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->setFrom($email, $name);
        $mail->addAddress("developerdrive4@gmail.com", "Urban Clothing");
        $mail->isHTML(true);

        // Construct email body
        $mail->Subject = 'Order';
        $mail->Body = $body;

        // Send email
        $mail->send();

        // Insert contact details into the database (consider using prepared statements)
        mysqli_query($conn, "INSERT INTO `contact` (name, email, body, subject) 
            VALUES ('$name', '$email', '$body', 'Order')") or die('Query failed');

        echo "<script>alert('Thank you for contacting us! Your message has been sent.')</script>";
        echo '<script type="text/javascript">window.location.href = "http://localhost/uc/contact.php";</script>';        
    } 
    catch (Exception $e) {
        
        echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}')</script>";
    }
}
?>
