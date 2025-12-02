<?php
$conn=mysqli_connect('localhost', 'hala', '1234', 'project1-db');
if (!$conn) {
    die("connection failed: ".mysqli_connect_error());
}
?>