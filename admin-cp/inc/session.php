<?php
session_start();
if (isset($_SESSION['id'])) {
    if ($_SESSION['role']== 'admin') {
        
    }else {
    header('location:../index.php');
}

} else {
    header('location:../index.php');
}

?>