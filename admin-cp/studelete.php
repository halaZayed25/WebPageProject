<?php
include "inc/conn.php";

if (isset($_GET['id'])) {
    $sql="DELETE FROM `students` WHERE `id`=".$_GET['id'];
    $res=mysqli_query($conn , $sql);
    header('location:stushow.php');
}
?>