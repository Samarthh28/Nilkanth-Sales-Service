<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";


$product_count = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM products")
);


$gallery_count = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM gallery")
);


$service_count = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM services")
);


$enquiry_count = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM enquiries")
);


?>


<!DOCTYPE html>
<html>

<head>

<title>
Admin Dashboard | Nilkanth Sales & Service
</title>


<meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<style>


body
{
    background:#f5f6fa;
    font-family:Poppins,sans-serif;
}



.sidebar
{
    min-height:100vh;
    background:#0B1F3A;
    color:white;
    padding:25px;
}



.sidebar h3
{
    color:#F7941D;
}



.sidebar a
{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin-top:8px;
    border-radius:5px;
}



.sidebar a:hover
{
    background:#F7941D;
}



.main
{
    padding:30px;
}



.card-box
{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}



.card-box i
{
    font-size:35px;
    color:#F7941D;
}



.card-box h2
{
    margin-top:15px;
    color:#0B1F3A;
}



.action-btn a
{
    margin:5px;
}



</style>


</head>



<body>


<div class="container-fluid">


<div class="row">



<!-- Sidebar -->


<div class="col-md-3 sidebar">


<h3>
Nilkanth Admin
</h3>



<a href="dashboard.php">

<i class="fa fa-dashboard"></i>
Dashboard

</a>



<a href="add-product.php">

<i class="fa fa-plus"></i>
Add Product

</a>



<a href="manage-product.php">

<i class="fa fa-box"></i>
Products

</a>



<a href="add-gallery.php">

<i class="fa fa-image"></i>
Gallery

</a>



<a href="add-service.php">

<i class="fa fa-tools"></i>
Services

</a>



<a href="enquiries.php">

<i class="fa fa-envelope"></i>
Enquiries

</a>



<a href="logout.php">

<i class="fa fa-sign-out"></i>
Logout

</a>



</div>





<!-- Main Content -->


<div class="col-md-9 main">



<h1>
Dashboard
</h1>


<p>
Welcome to Nilkanth Sales & Service Admin Panel
</p>




<div class="row mt-4">



<div class="col-md-3 mb-3">

<div class="card-box text-center">

<i class="fa fa-box"></i>

<h2>
<?php echo $product_count; ?>
</h2>

<p>
Products
</p>


</div>

</div>





<div class="col-md-3 mb-3">

<div class="card-box text-center">

<i class="fa fa-image"></i>

<h2>
<?php echo $gallery_count; ?>
</h2>

<p>
Gallery Images
</p>


</div>

</div>





<div class="col-md-3 mb-3">

<div class="card-box text-center">

<i class="fa fa-tools"></i>

<h2>
<?php echo $service_count; ?>
</h2>

<p>
Services
</p>


</div>

</div>





<div class="col-md-3 mb-3">

<div class="card-box text-center">

<i class="fa fa-envelope"></i>

<h2>
<?php echo $enquiry_count; ?>
</h2>

<p>
Enquiries
</p>


</div>

</div>




</div>





<div class="card-box mt-4">


<h3>
Quick Actions
</h3>



<div class="action-btn mt-3">


<a href="add-product.php"
class="btn btn-warning">

Add Product

</a>



<a href="add-gallery.php"
class="btn btn-dark">

Add Gallery

</a>



<a href="add-service.php"
class="btn btn-primary">

Add Service

</a>



<a href="enquiries.php"
class="btn btn-success">

View Enquiries

</a>
<a href="settings.php">

<i class="fa fa-gear"></i>
Settings

</a>



</div>


</div>




</div>



</div>


</div>



</body>

</html>