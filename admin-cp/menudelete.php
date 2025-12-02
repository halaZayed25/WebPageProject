<?php
include "inc/conn.php";

if (isset($_GET['id'])) {
    $sql="DELETE FROM `menu` WHERE `id`=".$_GET['id'];
    $res=mysqli_query($conn , $sql);
    header('location:menushow.php');
}
?>