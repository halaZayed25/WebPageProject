<!DOCTYPE html>
<html lang="en" dir="rtl" >
<head>
    <meta charset="UTF-8">
    <title> تسجيل الدخول </title>
    <link rel="stylesheet" href= "css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        form{
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <?php  include "include/header.php"; include "include/conn.php"; ?>
    <div class="row" style="min-height:450px;">
        <div class="card col-md-12">
            <div class="card-header text-right" > <h4> تسجيل الدخول للوحة التحكم : </h4> </div>
            <div class="card-body text-right" style="height:200px;">
               <form action="" method="POST" style="min-height:650px;">
                    <div class="row mb-3">
                        <label for="username" class="col-md-2 col-form-label"> اسم المستخدم : </label>
                        <div class="col-md-10">
                            <input type="text" class="form-control" name="username" id="username">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="password" class="col-md-2 col-form-label"> كلمة المرور : </label>
                        <div class="col-md-10">
                            <input type="password" class="form-control" name="password" id="password">
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-12">
                            <div class="form-check">
                              <label  for="gridCheck1">  تذكرني </label>
                              <input  type="checkbox" id="gridCheck1">
                              <br><br>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2"><button type="submit" class="btn btn-primary" name="submit"> تسجيل الدخول </button><br></div>
                        <div class="col-sm-2"><a href="index.php" class="btn btn-danger "> العودة للصفحة الرئيسية </a></div>
                    </div>
                    <?php 
                    include "include/log.php"; 
                    ?>
                </form>
                
            </div>
        </div>
    </div>   
<?php include "include/footer.php"; ?>
</body>
</html>