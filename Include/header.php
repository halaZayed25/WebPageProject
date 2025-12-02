<header>
    
   <ul class="nav nav-tabs bg-dark" style="width: 100% ; min-height:50px;">
        <?php
            include "conn.php";
            session_start();
            if(isset($_SESSION['id'])){  
        ?>
        <li class="nav-item text-light" style="min-height:50px; font-size:20px; margin-left:10px ;">
         <b> مرحبا بك <?php 
         echo $_SESSION['user']; }
         ?> </b>
        </li>
        <li class="nav-item" style="min-height:50px; text-color: #000000ff;">
         <a class="nav-link active" aria-current="page" href="index.php">الصفحة الرئيسية </a>
        </li>
        <?php 
        $sq="SELECT * FROM `menu`";
        $result=mysqli_query($conn , $sq );
        if (mysqli_num_rows($result)>0) {
            while ($row=mysqli_fetch_assoc($result)) {
        ?>
        <li class="nav-item">
            <a class="nav-link text-light" href="menudetail.php?id=<?php echo $row['id'];?>" style="min-height:50px; "><?php echo $row['head']; ?></a>
        </li>
        <?php } } ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-light" data-bs-toggle="dropdown" role="button" aria-expanded="false">الأعدادات </a>
            <ul class="dropdown-menu">
                <?php
                    if(isset($_SESSION['id'])){  
                ?>
                <li><a class="dropdown-item" href="logout.php"> تسجيل الخروج </a></li>
                <?php if ($_SESSION['role']=='admin') { ?>
                  <li><a class="dropdown-item" href="admin-cp/home.php"> لوحة التحكم </a></li>  
                <?php }?>
                <?php }else { ?>
                  <li><a class="dropdown-item" href="login.php"> تسجيل الدخول </a></li>  
               <?php } ?>
                
                
                
                
            </ul>
        </li>
        
    </ul>
    <div id="logo" class="text-light">
       <h3> <b>  مدرسة بنات رام الله المهنية </b> </h3>
    </div>
</header>