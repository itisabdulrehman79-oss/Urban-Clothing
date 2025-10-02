<?php
session_start();
$user_id = $_SESSION["id"];

?>

<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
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
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
<!--===============================================================================================-->
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->


    <!-- Add your CSS and other external links -->

</head>

<body>
    <?php
    include('config.php');
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    // Load Composer's autoloader
    require 'vendor/autoload.php';
    require 'vendor/PHPMailer/PHPMailer/src/Exception.php';
    require 'vendor/PHPMailer/PHPMailer/src/PHPMailer.php';
    require 'vendor/PHPMailer/PHPMailer/src/SMTP.php';

    if (isset($_POST['submit'])) {
        $name = $_POST['firstname'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $zip = $_POST['zip'];
        $cn = $_POST['cardname'];
        $c = $_POST['cardnumber'];
        $ey = $_POST['expyear'];
        $cvv = $_POST['cvv'];
        $em = $_POST['expmonth'];
        $placed_on = date('Y-m-d H:i:s');
        $cart_total = 0;
        $cart_products = array();

        // Fetch cart items and calculate total
        $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('Query failed');
        if (mysqli_num_rows($cart_query) > 0) {
            while ($cart_item = mysqli_fetch_assoc($cart_query)) {
                $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';
                $sub_total = ($cart_item['price'] * $cart_item['quantity']);
                $cart_total += $sub_total;
            }
        }

        $total_products = implode(', ', $cart_products);

        // Check if the cart is empty
        if ($cart_total == 0) {
            echo "<script>alert('Your cart is empty')</script>";
            echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
        } else {
            // Check if the order is already placed
            $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND email = '$email' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('Query failed');

            if (mysqli_num_rows($order_query) > 0) {
                echo "<script>alert('Order already placed!')</script>";
            } else {
                $mail = new PHPMailer(true);
                try {
                    $order_no = substr(number_format(time() * rand(), 0, '', ''), 0, 8);
                    // Configure PHPMailer settings
                    $mail->SMTPDebug = 0;
                    $mail->isSMTP();
                    $mail->Host = "smtp.gmail.com";
                    $mail->SMTPAuth = true;
                    $mail->Timeout = 60;
                    $mail->Username = "developerdrive4@gmail.com";
                    $mail->Password = "bgcbyqktrmhllrcc";
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;
                    $mail->setFrom("developerdrive4@gmail.com", "Urban Clothing");
                    $mail->addAddress($email, $name);
                    $mail->isHTML(true);
                
                    // Construct email body
                    $mail->Subject = 'Order';
                    $mail->Body = '
                    <h1>Urban Clothing</h1>
                    <h4>Order No# '.$order_no.'</h4>
    <h2 style="font-size: 12px;">Thank you for your purchase!</h2>
    <p style="font-size: 12px;">Hi ' . $name . ', Your order has placed successfully. We know you are excited to get your order. Please note that expected delivery time is 3-4 working days in regular days and during sales it will be delivered in 7-10 working days
    Happy Shopping!
    </p>
    <b style="font-size: 12px;">Note : There will be no return and exchange on sale articles.</b>
    <p style="font-size: 12px;">Regards,</p>
    <p style="font-size: 12px;">Team Urban Clothing</p>
    <center>
        
        <div class="cart-section mt-150 mb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="cart-table-wrap">
                            <table class="cart-table " style="border: 1px solid black; border-collapse: collapse;">
                                <thead class="cart-table-head">
                                    <tr class="table-head-row">
                                        <th style="border: 1px solid black; padding: 8px; text-align: center;" class="product-image p-1">Product Image</th>
                                        <th style="border: 1px solid black; padding: 8px; text-align: center;" class="product-name p-1">Name</th>
                                        <th style="border: 1px solid black; padding: 8px; text-align: center;" class="product-price p-1">Price</th>
                                        <th style="border: 1px solid black; padding: 8px; text-align: center;" class="product-quantity p-1">Quantity</th>
                                        <th style="border: 1px solid black; padding: 8px; text-align: center;" class="product-total p-1">Total</th>
                                    </tr>
                                </thead>
                                <tbody>';

// Fetch cart items for email body
$select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = $user_id");

if (mysqli_num_rows($select_cart) > 0) {
    while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
      $file = 'admin/uploaded_img/'. $fetch_cart["image"].'';
      $file_type = 'image/jpg';
      // Use a unique identifier for each image
      $image_cid = 'unique_image_identifier_' . $fetch_cart['id'];
      $mail->addEmbeddedImage($file, $image_cid, 'image.jpg');
      
      $que = "SELECT sum(quantity*price) as Totalprice from cart where user_id = '$user_id'";
      $run = mysqli_query($conn,$que);
      $res = mysqli_fetch_assoc($run);
      $mail->Body .= '
            <tr class="table-body-row" style="text-align: center;">
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-image p-3"><img src="cid:' . $image_cid . '" width="60px" alt=""></td>
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-name p-3">' . $fetch_cart["name"] . '</td>
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-price p-3">Pkr ' . $fetch_cart["price"] . '</td>
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-price p-3">' . $fetch_cart["quantity"] . '</td>
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-total p-3">Pkr ' . $fetch_cart["price"] * $fetch_cart["quantity"] . '</td>
            </tr>
            ';
            
   }
   
   $mail->Body .= ' <tr>
                <td style="border: 1px solid black; padding: 8px; text-align: center;" class="product-image p-3"><b>Total Amount</b></td>
                <td style=" padding: 8px; text-align: center;" class="product-name p-3"><b> Pkr ' . $res["Totalprice"]. '</b></td>
            </tr>';
            
         }
         
         $mail->Body .= '
            
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </center>
';

                    // Send email
                    $mail->send();
                if($mail->send()){
    
                // Insert order details into the database
                mysqli_query($conn, "INSERT INTO `orders`(User_Id,order_number, name, email, address, total_products, total_price, placed_on,city,state,zip,cardname,cardnumber,expyear,cvv,expmonth) 
                    VALUES('$user_id','$order_no', '$name', '$email', '$address', '$total_products', '$cart_total', '$placed_on', '$city', '$state', '$zip', '$cn', '$c', '$ey', '$cvv', '$em')") or die('Query failed');

                echo "<script>alert('Order placed successfully!')</script>";
                echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
                
                }
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }

                // Clear the user's cart
                mysqli_query($conn, "DELETE FROM `cart` WHERE User_Id = '$user_id'") or die('Query failed');
            }
        }
    }
    ?>
</body>

</html>
