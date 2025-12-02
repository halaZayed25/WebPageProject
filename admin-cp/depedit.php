<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> تعديل بيانات القسم </title>
    <link rel="stylesheet" href= "../css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        input, textarea{
            margin-bottom:10px;
        }
    </style>
</head>
<body>
    

<div class="row" >
   <div class="row" >
    <?php 
    include "inc/header-cp.php";
    include "inc/sidebar-cp.php";
    include "inc/conn.php";
    $msg='';
    if (isset($_POST['submit'])) {
        $title=strip_tags($_POST['title']);
        $detail=$_POST['detail'];
        if (empty($title) or empty($detail)) {
            echo $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال البيانات كاملة </div>';
        } else {
            if (isset($_FILES['image'])) {
                $image_name=$_FILES['image']['name'];
                $image_size=$_FILES['image']['size'];
                $image_tmp=$_FILES['image']['tmp_name'];
                $image_error=$_FILES['image']['error'];
                $ext="../images/dep/";
                $ext=$ext.basename($image_name);
                move_uploaded_file($image_tmp , $ext);

                $sql="UPDATE `department` SET `name`='$title',`detail`='$detail',`image`='$ext' WHERE `id`=".$_GET['id'] ;
                $result=mysqli_query($conn,$sql);
                if (isset($result)) {
                    echo $msg='<div class="alert alert-success " role="alert">  تم تعديل البيانات بنجاح </div>';
                    echo '<meta http-equiv="refresh" content="3;  \' depshow.php \' ">';
                }else {
                    $msg='<div class="alert alert-danger " role="alert">  الرجاء اختيار صورة </div>';
                }
            }
        }
        
    }
    ?>
    <article class="col-md-9" style="min-height:350px;">
        <div class="card" style="margin-top:20px;">
            <div class="card-header text-right " ><h4>  تعديل بيانات القسم </h4></div>
            <div class="card-body" > 
                <div class="row">
                    <div class="col-md-9">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group row">
                    <label for="na" class="col-sm-2 col-form-label"> عنوان القسم : </label>
                    <div class="col-sm-5">
                        <input type="text" name="title" class="form-control" id="na" placeholder="عنوان القسم"> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="de" class="col-sm-2 col-form-label"> التفاصيل : </label>
                    <div class="col-sm-10">
                        <textarea type="text" name="detail" rows="6" class="form-control" id="de" placeholder="تفاصيل القسم">
                        </textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="image" class="col-sm-2 col-form-label"> صورة القسم : </label>
                    <div class="col-sm-5">
                        <input type="file" name="image" class="form-control" id="image" > 
                    </div>
                </div>
                <?php echo $msg; ?>
                <div class="form-group row">
                    <div class="col-sm-3">
                        <input type="submit" name="submit" class="btn btn-primary" value=" تعديل ">
                    </div>
                    <div class="col-sm-4">
                        <a href="depshow.php" class="btn btn-danger"> عودة </a>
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