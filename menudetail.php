<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> من نحن </title>
    <link rel="stylesheet" href= "css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
<?php  include "include/header.php"; ?>
<?php 
    $sq="SELECT * FROM `menu` WHERE `id`=".$_GET['id'];
    $result=mysqli_query($conn , $sq );
    $row=mysqli_fetch_assoc($result);
?>
<div class="row" style="min-height:320px;">
    <div class="card col-md-12">
        <div class="card-header text-right" ><h4><?php echo $row['head'];  ?> :</h4></div>
        <div class="card-body text-right" style="height:200px; width:25cm;">
            <?php echo $row['detail']; ?>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>

</body>
</html>

