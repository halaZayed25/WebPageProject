<?php
include "inc/conn.php";

if (isset($_GET['id'])) {
    $sql="DELETE FROM `news` WHERE `id`=".$_GET['id'];
    $res=mysqli_query($conn , $sql);
    header('location:newsshow.php');
}
?>