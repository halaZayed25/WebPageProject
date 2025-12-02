<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> الطلاب </title>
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
    ?>
    <article class="col-md-9" style="min-height:350px;">
        <div class="card" style="margin-top:20px;">
            <div class="card-header text-right " ><h4> بيانات الطلاب </h4></div>
            <div class="card-body" > 
                <div class="row">
                    <div class="col-md-12">
                        <table class="table">
                            <thead >
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col"> الاسم </th>
                                    <th scope="col"> الإيميل </th>
                                    <th scope="col"> العمر </th>
                                    <th scope="col"> العنوان </th>
                                    <th scope="col"> الهاتف </th>
                                    <th scope="col"> القسم </th>
                                    <th scope="col"> تعديل </th>
                                    <th scope="col"> حذف </th>
                                </tr>
                            </thead>
                            <?php 
                            $sq="SELECT * FROM `students`";
                            $result=mysqli_query($conn , $sq );
                            if (mysqli_num_rows($result)>0) {
                                while ($row=mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['age']; ?></td>
                                    <td><?php echo $row['address']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <?php
                                    $q="SELECT  `name` FROM `department` WHERE `id`=".$row['depnum'];
                                    $result2=mysqli_query($conn , $q );
                                    $r=mysqli_fetch_assoc($result2);
                                    ?>
                                    <td><?php echo $r['name']; ?></td>
                                    <td><a href="stuedit.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"> تعديل </a></td>
                                    <td><a href="studelete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"> حذف </a></td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "لا توجد نتائج ";
                            }
                            
                            ?>
                        </table>
                        <div class="col-md-3">
                            <br><a href="stuinsert.php"><button type="button" class="btn btn-info"> إضافة طالب </button></a>
                        </div>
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