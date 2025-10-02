<?php 
include 'config.php';

session_start();

$admin_id = $_SESSION['email2'];

if(!isset($admin_id)){
   header('location: login.php');
}
?>
<?php

include('config.php');

$id = $_GET['id'];
$query = "delete from categories where id = '$id'";

$row = mysqli_query($conn,$query);

if($row)
{
  echo '<script type="text/javascript">window.location.href = "http://localhost/uc/admin/addcate.php";</script>';
	}

	else {
		echo"<script>alert('Failed to delete Data')</script>";
		}
		
		

?>