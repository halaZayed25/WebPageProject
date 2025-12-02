<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> تعديل بيانات الطالب </title>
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
        $email=htmlspecialchars($_POST['email']);
        $password=$_POST['password'];
        $age=htmlspecialchars($_POST['age']);
        $address=htmlspecialchars($_POST['address']);
        $phone=htmlspecialchars($_POST['phone']);
        $depnum=$_POST['dep'];
        if (empty($name) or empty($email) or empty($password) or empty($age) or empty($address) or empty($phone) or empty($depnum)) {
            echo $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال البيانات كاملة </div>';
        } else {
            $sql="UPDATE `students` SET `username`='$name',`email`='$email',`age`='$age',`address`='$address',`phone`='$phone',`depnum`='$depnum',`password`='$password' WHERE `id`=".$_GET['id'];
            $result=mysqli_query($conn , $sql);
            if (isset($result)) {
                echo $msg='<div class="alert alert-success " role="alert">  تم تسجيل الطالب  بنجاح </div>';
                echo '<meta http-equiv="refresh" content="2;  \' stushow.php \' ">';
            } else {
            }
        }
    }
    ?>
    <article class="col-md-9" style="min-height:350px;">
        <div class="card" style="margin-top:20px;">
            <div class="card-header text-right " ><h4>  تعديل بيانات الطالب </h4></div>
            <div class="card-body" > 
                <div class="row">
                    <div class="col-md-9">
            <form action="" method="POST" enctype="multipart/form-data" >
                <div class="form-group row">
                    <label for="na" class="col-sm-2 col-form-label"> اسم الطالب : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="text" name="name" class="form-control" id="na" placeholder=" اسم الطالب "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="em" class="col-sm-2 col-form-label"> الإيميل : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="email" name="email" class="form-control" id="em" placeholder=" الإيميل "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="ps" class="col-sm-2 col-form-label"> كلمة المرور : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="password" name="password" class="form-control" id="ps" placeholder=" كلمة المرور "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="ag" class="col-sm-2 col-form-label"> العمر : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="number" name="age" class="form-control" id="ag" placeholder=" العمر "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="ad" class="col-sm-2 col-form-label"> العنوان : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="text" name="address" class="form-control" id="ad" placeholder=" العنوان "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="ph" class="col-sm-2 col-form-label"> الهاتف : </label>
                    <div class="col-sm-5" style="margin-bottom:10px;">
                        <input type="text" name="phone" class="form-control" id="ph" placeholder=" الهاتف  "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputState" class="col-sm-2 col-form-label"> القسم : </label>
                    <div class="col-sm-5" style="margin-bottom:15px;">
                        <select id="inputState" class="form-select" name="dep">
                            <?php
                            $q="SELECT * FROM `department`";
                            $res=mysqli_query($conn , $q);
                            ?>
                            <option selected > اختر القسم </option>
                            <?php
                            while ($r=mysqli_fetch_assoc($res)) {
                            ?>
                            <option value= "<?php echo $r['id']; ?>" > <?php echo $r['name']; ?></option>
                            <?php } ?>
                        </select>   
                    </div>
                    
                </div>
                <?php echo $msg; ?>
                <div class="form-group row">
                    <div class="col-sm-2">
                         <input type="submit" name="submit" class="btn btn-primary" value=" تعديل ">
                    </div>
                    <div class="col-sm-3">
                        <a href="stushow.php" class="btn btn-danger"> عودة </a>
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