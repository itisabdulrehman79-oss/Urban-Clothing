<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Delete</title>
</head>

<body>

<?php

include('config.php');

$id = $_GET['id'];
$query = "delete from categories where id = '$id'";

$row = mysqli_query($conn,$query);

if($row)
{
	}
	else {
		echo"<script>alert('Failed to delete Data')</script>";
		}
		
		

?>
<a href="addcate.php">Back</a></body>
</html>