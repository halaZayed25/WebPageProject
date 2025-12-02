<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> لوحة التحكم </title>
    <link rel="stylesheet" href= "../css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</head>
<body>
    <?php include "inc/header-cp.php";  ?>
    
    
    <div class="row bg-light" style="matgin-top">
        <?php include "inc/sidebar-cp.php" ;?>
        <article class="col-md-9" style="min-height:320px; background: rgba(0.8, 0.3 , 0 , 0.05)">
            <div class="card" style="margin-top:20px;" >
                <div class= "card-header text-right"  style="min-height:55px; font-size:18px; "><b> > مرحبا بك يا : <?php  if (isset($_SESSION['id'])) {
                    echo $_SESSION['user'];
                } ?> في لوحة التحكم</b> </div>
            </div>
        </article>
    </div>
   
    <?php include "inc/footer-cp.php";  ?>

</body>
</html>