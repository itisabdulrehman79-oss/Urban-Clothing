<?php
    include 'config.php';
    $name = 'admin';
    $email = 'admin@gmail.com';
    $contact = '0321125215';
    $password = 'admin';
    //Instantiation and passing `true` enables exceptions
        $encrypted_password = password_hash($password, PASSWORD_DEFAULT);

    
       
        // insert in users table
        $sql = "INSERT INTO admin(Username, Email, Contact, Password) VALUES ('" . $name . "', '" . $email . "','" . $contact . "', '" . $encrypted_password . "')";
        $result = mysqli_query($conn, $sql);

        if($result){
            header("Location: login.php");
        }
        else {
            echo "Error";
        }
      
        exit();


    ?>
