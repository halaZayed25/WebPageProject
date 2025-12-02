<header>
   <ul class="nav nav-tabs bg-dark" style="min-width: 100% ; min-height:50px;">
        <?php
            include "conn.php";
            include "session.php";
            if(isset($_SESSION['id'])){  
        ?>
        <li class="nav-item text-light" style="min-height:50px; font-size:20px; margin-left:10px ;">
         <b> مرحبا بك <?php 
         echo $_SESSION['user']; }
         ?> </b>
        </li>
        <li class="nav-item" style="min-height:50px; text-color: #000000ff;">
         <a class="nav-link active text-dark" aria-current="page" href="../index.php" >الصفحة الرئيسية </a>
        </li>
        <?php 
        $sq="SELECT * FROM `menu`";
        $result=mysqli_query($conn , $sq );
        if (mysqli_num_rows($result)>0) {
            while ($row=mysqli_fetch_assoc($result)) {
        ?>
        <li class="nav-item" style="min-height:50px;">
            <a class="nav-link text-light" href="menudetail.php?id=<?php echo $row['id'];?>" > <?php echo $row['head']; ?> </a>
        </li>
        <?php } } ?>     
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-light" data-bs-toggle="dropdown" role="button" aria-expanded="false">الأعدادات </a>
            <ul class="dropdown-menu">
                <?php
                    if(isset($_SESSION['id'])){  
                ?>
                <li><a class="dropdown-item" href="../logout.php"> تسجيل الخروج </a></li>
                <?php }else { ?>
                  <li><a class="dropdown-item" href="../login.php"> تسجيل الدخول </a></li>  
               <?php } ?>
            </ul>
        </li>
        
    </ul>
</header>