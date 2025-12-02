<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> الأقسام </title>
    <link rel="stylesheet" href= "css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
<?php  include "include/header.php"; ?>
<?php 
    $sq="SELECT * FROM `department` WHERE `id`=".$_GET['id'];
    $result=mysqli_query($conn , $sq );
    $row=mysqli_fetch_assoc($result);
?>
<div class="row" style="min-height:520px;">
    <div class="card col-md-8">
        <div class="card-header text-right" > أهلا بكم في قسم : <b><?php echo $row['name'];  ?></b></div>
        <div class="card-body text-right" style="height:200px;">
            
            <?php echo $row['detail'];  ?>
        </div>
    </div>
    <div class="card col-md-4">
        <div class="row">
        <div class="card-header text-center" > التسجيل في القسم </div>
        <div class="card-body text-right col-sm-2" >
            <a href="addstudent.php"  > <button class="btn btn-info "> تسجيل طالب جديد </button> </a>
        </div>
        <div class="card-body text-right col-sm-2" >
            <a href="index.php"  > <button class="btn btn-danger "> عودة للصفحة الرئيسية </button> </a>
        </div>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>

</body>
</html>

