<?php
// Header File

include __DIR__ . "/../config/database.php";


$setting_query = mysqli_query($conn,
"SELECT * FROM settings WHERE id=1");


$setting = mysqli_fetch_assoc($setting_query);

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="Nilkanth Sales & Service - Authorized Industrial Power Tools and Welding Machine Repair Service Center in Baramati. Bosch, HiKOKI, DeWalt, Ador, KPT and Polymak service support.">

<meta name="keywords" content="Power Tool Repair Baramati, Welding Machine Repair, Bosch Service Center, DeWalt Repair, Industrial Machine Service">

<meta name="author" content="Nilkanth Sales & Service">


<title>
<?php echo $setting['shop_name']; ?> | Power Tools & Welding Machine Repair Baramati

</title>

<link rel="icon" type="image/png" href="assets/images/logo.png">
<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<!-- Main CSS -->

<link rel="stylesheet" href="/Nilkanth-Service/assets/css/style.css">



<!-- Font Awesome -->

<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<!-- Google Font -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


</head>


<body>



<!-- Top Bar -->

<div class="top-bar">

<div class="container">


<div class="row">


<div class="col-md-6">

<i class="fa fa-phone"></i>

<a href="tel:<?php echo $setting['mobile']; ?>">

+91 <?php echo $setting['mobile']; ?>

</a>

</div>





<div class="col-md-6 text-md-end mt-2 mt-md-0">


<i class="fa fa-clock"></i>


<?php echo $setting['timing']; ?>


</div>



</div>


</div>


</div>





<!-- Navigation -->


<nav class="navbar navbar-expand-lg main-nav">


<div class="container">



<!-- Logo -->

<a class="navbar-brand" href="index.php">


<i class="fa fa-gears"></i>


<?php echo $setting['shop_name']; ?>


</a>







<!-- Mobile Button -->


<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarMenu">


<span class="navbar-toggler-icon"></span>


</button>







<!-- Menu -->


<div class="collapse navbar-collapse" id="navbarMenu">


<ul class="navbar-nav ms-auto align-items-lg-center">



<li class="nav-item">

<a class="nav-link" href="index.php">

Home

</a>

</li>



<li class="nav-item">

<a class="nav-link" href="about.php">

About

</a>

</li>




<li class="nav-item">

<a class="nav-link" href="services.php">

Services

</a>

</li>




<li class="nav-item">

<a class="nav-link" href="products.php">

Products

</a>

</li>



<!--
<li class="nav-item">

<a class="nav-link" href="gallery.php">

Gallery

</a>

</li>
-->



<li class="nav-item ms-lg-3">


<a class="btn-contact" href="contact.php">

Contact

</a>


</li>



</ul>


</div>


</div>


</nav>