<?php
     require '../connection.php';
     if(isset($_POST['register'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $register = "INSERT INTO tr_user (name, email, password)
         VALUES ('$name', '$email', '$password')";
        $exicute = $conn->query($register);
        if($exicute){
            header('location: login.php');
        }else{
            echo "Registration Failed";
        }
     }
?>