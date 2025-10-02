<?php 
session_start();
?>
<?php

include('config.php');	

$user_id = $_SESSION["id"];

if(!isset($user_id)){
	echo "<script>alert('Your are not login!')</script>";
    echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
			
 }
 else{
	if(isset($_POST['add_to_cart'])){

		$product_name = $_POST['product_name'];
		$product_price = $_POST['product_price'];
		$product_image = $_POST['product_image'];
		$product_quantity = $_POST['product_quantity'];
		$check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND User_Id = '$user_id'") or die('query failed');
	 
		if(mysqli_num_rows($check_cart_numbers) > 0){
			echo "<script>alert('already added to cart!')</script>";
            
  echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
		
		}
		else{
		   mysqli_query($conn, "INSERT INTO `cart`(User_Id, name, price, quantity, image) VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
		   echo "<script>alert('product added to cart!')</script>";}
           
  		   echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
		
	 
	 }
	if(isset($_POST['add_wishl'])){
	 
	 $product_name = $_POST['product_name'];
	 $product_price = $_POST['product_price'];
	 $product_image = $_POST['product_image'];
	 $product_quantity = $_POST['product_quantity'];
  
	 $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND User_Id = '$user_id'") or die('query failed');
  
	 if(mysqli_num_rows($check_cart_numbers) > 0){
		echo "<script>alert('already added to Wishlist!')</script>";
			
		echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
		
	 }
	 else{	 
$que = "INSERT INTO `wishlist`(User_Id, name, price, image) VALUES('$user_id', '$product_name', '$product_price', '$product_image')";
		mysqli_query($conn, $que);
		echo "<script>alert('product added to Wishlist!')</script>";
    
  echo '<script type="text/javascript">window.location.href = "http://localhost/uc/product.php";</script>';
		
    }
	}
}
	
?>