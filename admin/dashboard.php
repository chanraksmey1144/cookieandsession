<h1>Welcom to admin</h1>
<?php
     if(!isset($_COOKIE['is-addmin']) || $_COOKIE['is-addmin'] != 1){
         header('location: ../auth/login.php');
         exit();
     }
     ?>