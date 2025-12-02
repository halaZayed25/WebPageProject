<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> مدراء الموقع </title>
    <link rel="stylesheet" href= "../css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</head>
<body>
    

<div class="row" >
    <?php 
    include "inc/header-cp.php";
    include "inc/sidebar-cp.php";
    include "inc/conn.php";
    $msg='';
    if (isset($_POST['submit'])) {
        $name=htmlspecialchars($_POST['name']);
        $password=$_POST['password'];
        $cpassword=$_POST['cpassword'];
        if (empty($name)) {
            $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال اسم المستخدم </div>';
        }elseif (empty($password)) {
            $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال كلمة المرور </div>';    
        } 
        elseif ($password != $cpassword ) {
            $msg='<div class="alert alert-danger " role="alert">  كلمة المرور غير متطابقة مع تأكيد كلمة المرور </div>';    
        }
        else {
            $sql="UPDATE `users` SET `username`='$name',`password`='$password' WHERE `id`=".$_GET['id'];
            $result=mysqli_query($conn , $sql);
            if (isset($result)) {
                $msg='<div class="alert alert-success " role="alert">  تم تعديل بيانات المستخدم  بنجاح </div>';
                echo '<meta http-equiv="refresh" content="5;  \' adminshow.php \' ">';
            } else {
            }
        }
    }
    ?>
    <article class="col-md-9" style="min-height:350px;">
        <div class="card" style="margin-top:20px;">
            <div class="card-header text-right " ><h4>  تعديل بيانات المستخدم </h4></div>
            <div class="card-body" > 
                <div class="row">
                    <div class="col-md-9">
                        <form action="" method="POST" enctype="multipart/form-data" >
                            <div class="form-group row">
                                <label for="na" class="col-sm-3 col-form-label"> اسم المستخدم: </label>
                                <div class="col-sm-5" style="margin-bottom:10px;">
                                    <input type="text" name="name" class="form-control" id="na" placeholder=" اسم المستخدم "> 
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="ps" class="col-sm-3 col-form-label"> كلمة المرور: </label>
                                <div class="col-sm-5" style="margin-bottom:10px;">
                                    <input type="password" name="password" class="form-control" id="ps" placeholder=" كلمة المرور "> 
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cps" class="col-sm-3 col-form-label"> تأكيد كلمة المرور: </label>
                                <div class="col-sm-5" style="margin-bottom:10px;">
                                   <input type="password" name="cpassword" class="form-control" id="cps" placeholder=" تأكيد كلمة المرور "> 
                                </div>
                            </div>
                            <?php echo $msg; ?>
                            <br>
                            <div class="form-group row">
                                <div class="col-sm-3">
                                    <input type="submit" name="submit" class="btn btn-primary" value="إضافة مستخدم ">
                                </div>
                                <div class="col-sm-4">
                                    <a href="adminshow.php" class="btn btn-danger"> عودة </a>
                                </div>
                            </div>
                        </form>   
                    </div>
                </div>
            </div>
        </div>
    </article>
</div>
<?php
include "inc/footer-cp.php";
?>
</body>
</html>