<?php 
    include '../page/header.php';
    //session_start();
?>
<h1>Welcom to user</h1>
<?php
    // if(isset($_SESSION['email'])){
    if(isset($_COOKIE['is-addmin'])){
         echo '<a href="../auth/logout.php" class="btn btn-outline-danger">Logout</a>';
    }else{
         echo '<a href="../auth/login.php" class="btn btn-outline-info">Login </a>';
        echo '<a href="../auth/register.php" class="btn btn-outline-success">Register </a>';
}
?>
<?php 
     include '../page/footer.php'?>