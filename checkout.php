<?php

error_reporting(0);
session_start();
include 'config.php';
?>
<!DOCTYPE html> 
<html lang="en">
<head>
	<title>Checkout</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="images/icons/favicon.png" />
</head>

<style>
    .row {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  -ms-flex-wrap: wrap; /* IE10 */
  flex-wrap: wrap;
  margin: 0 -16px;
}

.col-25 {
  -ms-flex: 25%; /* IE10 */
  flex: 25%;
}

.col-50 {
  -ms-flex: 50%; /* IE10 */
  flex: 50%;
}

.col-75 {
  -ms-flex: 75%; /* IE10 */
  flex: 75%;
}

.col-25,
.col-50,
.col-75 {
  padding: 0 16px;
}

.containerr {
  background-color: #f2f2f2;
  padding: 5px 20px 15px 20px;
  border: 1px solid lightgrey;
  border-radius: 3px;
}

input[type=text] {
  width: 100%;
  margin-bottom: 20px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 3px;
}

label {
  margin-bottom: 10px;
  display: block;
}

.icon-container {
  margin-bottom: 20px;
  padding: 7px 0;
  font-size: 24px;
}

.btn {
  background-color: #800000;
  color: white;
  padding: 12px;
  margin: 10px 0;
  border: none;
  width: 100%;
  border-radius: 3px;
  cursor: pointer;
  font-size: 17px;
}

.btn:hover {
  background-color: #000000;
}

span.price {
  float: right;
  color: grey;
}

/* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other (and change the direction - make the "cart" column go on top) */
@media (max-width: 800px) {
  .row {
    flex-direction: column-reverse;
  }
  .col-25 {
    margin-bottom: 20px;
  }
}
</style>
<body class="animsition">
<?php include('header.php');?>
<br><br><br>
<br>
<div class="container">
<div class="row">
  <div class="col-75">
    <div class="containerr">
      <form method="post" action="checkout2.php">

        <div class="row">
        
        <div class="col-50">
        <br>
            <h3>Billing Address</h3>
            <label for="fname"><i class="fa fa-user"></i> Full Name</label>
            <input type="text" id="fname" name="firstname" placeholder="John M. Doe">
            <label for="email"><i class="fa fa-envelope"></i> Email</label>
            <input type="text" id="email" name="email" placeholder="john@example.com">
            <label for="adr"><i class="fa fa-address-card-o"></i> Address</label>
            <input type="text" id="adr" name="address" placeholder="542 W. 15th Street">
            <label for="city"><i class="fa fa-institution"></i> City</label>
            <input type="text" id="city" name="city" placeholder="New York">

            <div class="row">
              <div class="col-50">
                <label for="state">State</label>
                <input type="text" id="state" name="state" placeholder="NY">
              </div>
              <div class="col-50">
                <label for="zip">Zip</label>
                <input type="text" id="zip" maxlength="5" name="zip"  oninput="validateInput(this)" placeholder="10001">
              </div>
            </div>
          </div>
          <script>
        function validateInput(inputField) {
            // Remove non-numeric characters
            inputField.value = inputField.value.replace(/[^0-9]/g, '');

            // Display an error if non-integer value is entered
            var errorElement = document.getElementById('error');
            if (!/^\d*$/.test(inputField.value)) {
                errorElement.textContent = 'Please enter only integer values.';
            } else {
                errorElement.textContent = '';
            }
        }
    </script>
          <div class="col-50">
          <br>    <h3>Payment</h3>
            <label for="fname">Accepted Cards</label>
            <div class="icon-container">
              <i class="fa fa-cc-visa" style="color:navy;"></i>
              <i class="fa fa-cc-amex" style="color:blue;"></i>
              <i class="fa fa-cc-mastercard" style="color:red;"></i>
              <i class="fa fa-cc-discover" style="color:orange;"></i>
            </div>
            <label for="cname">Name on Card</label>
            <input type="text" id="cname" name="cardname" placeholder="John More Doe">
            <label for="ccnum">Credit card number</label>
            <input type="text" id="ccnum" oninput="formatCreditCard()" maxlength="19" name="cardnumber" placeholder="1111-2222-3333-4444">
            <label for="expmonth">Exp Month</label>
            <input type="text" id="expmonth" name="expmonth" placeholder="September">

            <div class="row">
              <div class="col-50">
                <label for="expyear">Exp Year</label>
                <input type="text" id="expyear" maxlength="4" oninput="validateInput(this)" name="expyear" placeholder="2018">
              </div>
              <div class="col-50">
                <label for="cvv">CVV</label>
                <input type="text" id="cvv" maxlength="3" name="cvv" oninput="validateInput(this)" placeholder="352">
              </div>
            </div>
          </div>

<script>
function formatCreditCard() {
    let input = document.getElementById('ccnum');
    let inputValue = input.value.replace(/\D/g, ''); // Remove non-numeric characters

    // Insert a dash after every 4 digits
    let formattedValue = inputValue.replace(/(\d{4})(?=\d)/g, '$1-');

    input.value = formattedValue;
}
</script>
        </div>
        <input type="submit" value="Checkout" name="submit" class="btn">
      </form>
    </div>
  </div>

  
</div>

</div>	
<br><br><br>
<?php 
include("footer.php");
?>
</body>
</html>