<?php
    include "conn.php";
    $msg="";
    if(isset($_POST['submit'])){
        $username=htmlspecialchars($_POST['username']);
        $password=$_POST['password'];
        if (empty($username)) {
            echo $msg="<br><br><div class='alert alert-danger' role='alert' > الرجاء إدخال اسم المستخدم </div>";
        }
        elseif (empty($password)) {
            echo $msg="<br><br><div class='alert alert-danger' role='alert' > الرجاء إدخال كلمة المرور </div>";
        }
        else{
            $sql="SELECT * FROM `users` WHERE `username`='$username' AND `password`='$password' ";
            $result=mysqli_query($conn,$sql);
            if (mysqli_num_rows($result)==0) {
                $ql="SELECT * FROM `students` WHERE `username`='$username' AND `password`='$password' ";
                $result2= mysqli_query($conn,$ql);
                if (mysqli_num_rows($result2)==0) {
                    $q="SELECT * FROM `students` WHERE `email`='$username' AND `password`='$password' ";
                    $result3=mysqli_query($conn,$q);
                    if (mysqli_num_rows($result3)==0) {
                      echo $msg="<br><br><div class='alert alert-danger' role='alert' > خطأ في اسم المستخدم أو كلمة المرور </div>";  
                    }
                    else {
                        $user=mysqli_fetch_assoc($result3);
                        $_SESSION['id']=$user['id'];
                        $_SESSION['user']=$user['username'];
                        $_SESSION['role']=$user['role'];
                        if ($_SESSION['role']=='admin') {
                            header('location:admin-cp/home.php');
                        } else {
                        header('location:index.php');
                        }
                    }
                }
                else {
                    $user=mysqli_fetch_assoc($result2);
                    $_SESSION['id']=$user['id'];
                    $_SESSION['user']=$user['username'];
                    $_SESSION['role']=$user['role'];
                    if ($_SESSION['role']=='admin') {
                        header('location:admin-cp/home.php');
                    } else {
                        header('location:index.php');
                    }
                }                            
            }
            else {
                $user=mysqli_fetch_assoc($result);
                $_SESSION['id']=$user['id'];
                $_SESSION['user']=$user['username'];
                $_SESSION['role']=$user['role'];
                if ($_SESSION['role']=='admin') {
                    header('location:admin-cp/home.php');
                } else {
                    header('location:index.php');
                }                                                        
            }
        }
    }
?>