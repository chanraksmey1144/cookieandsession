<?php
     require '../connection.php';
     // session_start();
     if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];
        $select = "SELECT password,is_addmin FROM tr_user WHERE email='$email'";
        $exicute = $conn->query($select);
        $row = mysqli_fetch_assoc($exicute);
        if($password == $row['password']){
          //  $_SESSION['is_addmin'] = $row['is_addmin'];
          setcookie('is-addmin',$row['is_addmin'],time()+180,'/');
            if($row['is_addmin']==1){
                header('location: ../admin/dashboard.php');
            }else{
                header('location: ../user/user.php');
            }
        }else{
            echo '<script>alert("Login Failed")</script>';
        }
     }
?>
