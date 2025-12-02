<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> مدرسة بنات رام الله الثانوية المهنية </title>
    <link rel="stylesheet" href= "css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    
    <div class= "container-fluid">
        <?php
        include 'include/header.php';
        ?> 
        <main>
           <div class="bd-example">  
          <div id="carouselExampleCaptions" class="carousel slide">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <?php 
                        $x=0;
                        $q="SELECT * FROM `news` ORDER BY `id` DESC limit 3";
                        $res=mysqli_query($conn , $q );
                        $count=mysqli_num_rows($res);
                        while ($r=mysqli_fetch_assoc($res)) {
                    ?>
                    <div class="carousel-item <?php echo ($x==0 ? 'active' : '' ); ?>">
                        <img src="images/<?php echo $r['iimage']; ?>" height="600px" class="d-block w-100" >
                        <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.54)">
                            <h5><?php echo $r['title']; ?></h5>
                            <p><?php echo $r['detail']; ?></p>
                        </div>
                    </div>
                    <?php
                        $x++;
                        }
                    ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            </div> 
            <div class= "row tit" style="margin-bottom:20px;">
                <h2 class= "col-md-6 " style= "text-align:right;" > <b> أقسام ICTL </b> </h2>
                <a href="addstudent.php" class= "col-md-6" style= "text-align:left;"><button class="btn btn-info" > تسجيل طالب جديد</button> </a>
            </div> 
            <div class="row" >
                <?php 
                    $sql="SELECT * FROM `department`";
                    $result=mysqli_query($conn , $sql);
                    if (mysqli_num_rows($result)>0) {
                        while ($row=mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-4" style="margin-bottom:20px;">
                    <div class="card" style="width: 18rem;">
                        <img src="images/<?php echo $row['image']; ?>" height="170px" width="100px" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['name']; ?></h5>
                            <p class="card-text"><?php echo substr($row['detail'], 0 , 220); ?></p>
                            <a href="dep.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"> اقرأ المزيد </a>
                        </div>
                    </div>
                </div>
                <?php } } ?>
            </div>    
        </main>
        
    </div>
<?php 
include 'include/footer.php';
?>

</body>
</html>