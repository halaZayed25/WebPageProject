<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>  إضافة عنوان جديد </title>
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
<div class="row" style="min-height:450px; margin-right:10px;">
    <?php 
    include "inc/header-cp.php";
    include "inc/sidebar-cp.php";
    include "inc/conn.php";
    $msg='';
    if (isset($_POST['submit'])) {
        $title=strip_tags($_POST['title']);
        $detail=$_POST['detail'];
        if (empty($title) or empty($detail)) {
            $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال البيانات كاملة </div>';
        } else {        
            $sql_insert="INSERT INTO `menu`( `head`, `detail`) VALUES ('$title','$detail')";
            $result_insert=mysqli_query($conn,$sql_insert);
            if (isset($result_insert)) {
                $msg='<div class="alert alert-success " role="alert">  تم إدخال البيانات بنجاح </div>';
                echo '<meta http-equiv="refresh" content="3;  \' menushow.php \' ">';
            }else {
            }
        }
    }
    ?>
    <article class="col-md-9" style="min-height:350px;">
        <div class="card" style="margin-top:20px;">
            <div class="card-header text-right " ><h4>  إضافة عنوان جديد للقائمة </h4></div>
            <div class="card-body" > 
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group row">
                    <label for="na" class="col-sm-2 col-form-label"> العنوان : </label>
                    <div class="col-sm-5">
                        <input type="text" name="title" class="form-control" id="na" placeholder=" العنوان "> 
                    </div>
                </div>
                <div class="form-group row">
                    <label for="de" class="col-sm-2 col-form-label"> التفاصيل : </label>
                    <div class="col-sm-10">
                        <textarea type="text" name="detail" rows="6" class="form-control" id="de" placeholder="تفاصيل العنوان "></textarea>
                    </div>
                </div>
                <?php echo $msg; ?>
                <div class="form-group row">
                    <div class="col-sm-2">
                        <input type="submit" name="submit" class="btn btn-primary" value="إضافة عنوان ">
                    </div>
                    <div class="col-sm-3">
                       <a href="menushow.php" class="btn btn-danger"> عودة </a>
                    </div>
                </div>
            </form>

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