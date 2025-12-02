<?php
include "inc/conn.php";

if (isset($_GET['id'])) {
    $sql="DELETE FROM `department` WHERE `id`=".$_GET['id'];
    $res=mysqli_query($conn , $sql);
    header('location:depshow.php');
}
?>