<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> تسجيل طالب جديد </title>
    <link rel="stylesheet" href= "css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        input{
            margin-bottom:10px;
        }
        form{
            margin-left:20px;
            padding-top:10px;
            padding-bottom:10px;
            padding-left:10px;
        }
        
    </style>
</head>
<body>

    <?php 
    include "include/header.php";
    include "include/conn.php";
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
            $msg='<div class="alert alert-danger " role="alert">  الرجاء إدخال البيانات كاملة </div>';
        } else {
            $sql="INSERT INTO `students`( `username`, `email`, `age`, `address`, `phone`, `depnum`, `password`) VALUES ('$name','$email','$age','$address','$phone','$depnum','$password')";
            $result=mysqli_query($conn , $sql);
            if (isset($result)) {
                $msg='<div class="alert alert-success " role="alert">  تم تسجيل الطالب  بنجاح </div>';
                echo '<meta http-equiv="refresh" content="2;  \' login.php \' ">';
            } else {
            }
        }
    }
    ?>
<div class="row" style="min-height:320px;">
    <form action="" method="post" class="card col-md-12" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-4">
          اسم الطالب :    <input type="text" name="name" class="form-control" placeholder="student full name" aria-label="name"> 
            </div>
            <div class="col-md-4">
          العمر :     <input type="number" name="age" class="form-control" placeholder="student age" aria-label="age"> 
            </div>  
        </div>
        
        <div class="col-md-8">
            <label for="inputEmail4" >الايميل : </label>
            <input type="email" class="form-control" name="email" id="inputEmail4" placeholder="student123@xxx.com">
        </div>
        <div class="col-md-8">
            <label for="inputPassword4" > كلمة المرور : </label>
            <input type="password" class="form-control" name="password" id="inputPassword4" placeholder="************">
        </div>
        <div class="col-md-8">
            <label for="inputAddress" >العنوان : </label>
            <input type="text" class="form-control" name="address" id="inputAddress" placeholder="Al-birah xx..">
        </div>
        <div class="col-md-8">
            <label for="inputPhone" > الهاتف : </label>
            <input type="text" class="form-control" name="phone" id="inputPhone" placeholder="05965xxxx">
        </div>
        <div class="col-md-8">
            <label for="inputState" > القسم : </label>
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
            <?php echo $msg;?>   
        </div>
        <br>
        <div class="row">
            <div class="col-md-2">
              <button type="submit" name="submit" class="btn btn-primary"> إضافة طالب </button>
            </div>
            <div class="col-md-2">
              <a href="index.php" class="btn btn-outline-danger"> إلغاء </a>
            </div> 
        </div>
        
    </form >
</div>

<?php include "include/footer.php"; ?>

</body>
</html>

