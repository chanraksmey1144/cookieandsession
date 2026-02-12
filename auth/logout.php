<?php 
    //  session_start();
    //  session_destroy();
    setcookie('is_addmin','',time()-180,'/');
    header('location: ../index.php');
?>