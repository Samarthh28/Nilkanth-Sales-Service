<?php include 'includes/header.php'; ?>


<section class="hero">

<div class="hero-overlay">

<div class="container">

<div class="hero-content text-white">


<h1>
Nilkanth Sales & Service
</h1>


<h3>
Authorized Industrial Power Tools & Welding Machine Service Center
</h3>


<p>
Bosch | Hitachi / HiKOKI | DeWalt | Ador | KPT | Polymok
</p>



<div class="mt-4">


<a href="tel:7721075076" 
class="btn btn-warning me-3">

<i class="fa fa-phone"></i>

Call Now

</a>



<a href="https://wa.me/917721075076"
target="_blank"
class="btn btn-success">

<i class="fab fa-whatsapp"></i>

WhatsApp

</a>


</div>


</div>

</div>

</div>

</section>
<!-- SERVICES SECTION -->

<section class="services-section">

<div class="container">


<div class="section-title text-center">

<h2>
Our Professional Services
</h2>

<p>
Complete Industrial Repair & Maintenance Solutions
</p>

</div>



<div class="row mt-5">



<div class="col-md-4 mb-4">


<div class="service-box">


<div class="service-icon">

<i class="fa fa-fire"></i>

</div>



<h4>
Welding Machine Repair
</h4>


<p>
Expert repair and maintenance service for industrial welding machines with genuine spare parts support.
</p>


<a href="services.php">
Read More
</a>


</div>


</div>





<div class="col-md-4 mb-4">


<div class="service-box">


<div class="service-icon">

<i class="fa fa-tools"></i>

</div>



<h4>
Power Tools Repair
</h4>


<p>
Professional repair service for drills, grinders, cutters and all industrial power tools.
</p>


<a href="services.php">
Read More
</a>


</div>


</div>






<div class="col-md-4 mb-4">


<div class="service-box">


<div class="service-icon">

<i class="fa fa-gears"></i>

</div>



<h4>
Industrial Service
</h4>


<p>
AMC, machine inspection, preventive maintenance and complete industrial support.
</p>


<a href="services.php">
Read More
</a>


</div>


</div>



</div>


</div>


</section>

<!-- BRANDS SECTION -->


<section class="brands-section">


<div class="container">


<div class="section-title text-center">


<h2>
Authorized Brands
</h2>


<p>
We provide service support for leading industrial brands
</p>


</div>




<div class="row mt-5">



<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
Bosch
</h5>

</div>

</div>




<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
HiKOKI
</h5>

</div>

</div>





<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
DeWalt
</h5>

</div>

</div>





<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
Ador
</h5>

</div>

</div>





<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
KPT
</h5>

</div>

</div>





<div class="col-md-2 col-6 mb-4">

<div class="brand-card">

<h5>
Polymak
</h5>

</div>

</div>




</div>


</div>


</section>

<!-- WHY CHOOSE US SECTION -->

<section class="why-section">


<div class="container">


<div class="section-title text-center">


<h2>
Why Choose Nilkanth Sales & Service?
</h2>


<p>
Reliable Industrial Repair & Maintenance Partner
</p>


</div>




<div class="row mt-5">



<div class="col-md-3 col-6 mb-4">


<div class="counter-box">


<i class="fa fa-calendar-check"></i>


<h3>
4+
</h3>


<p>
Years Experience
</p>


</div>


</div>





<div class="col-md-3 col-6 mb-4">


<div class="counter-box">


<i class="fa fa-tools"></i>


<h3>
500+
</h3>


<p>
Machines Repaired
</p>


</div>


</div>





<div class="col-md-3 col-6 mb-4">


<div class="counter-box">


<i class="fa fa-users"></i>


<h3>
100+
</h3>


<p>
Happy Customers
</p>


</div>


</div>





<div class="col-md-3 col-6 mb-4">


<div class="counter-box">


<i class="fa fa-industry"></i>


<h3>
6+
</h3>


<p>
Brands Supported
</p>


</div>


</div>



</div>


</div>


</section>

<!-- PRODUCT PREVIEW -->

<section class="products-preview py-5">

<div class="container">


<div class="section-title text-center">

<h2>
Our Products
</h2>

<p>
Industrial Tools & Equipment
</p>

</div>


<div class="row mt-4">


<?php

include 'config/database.php';


$product_query = "SELECT * FROM products ORDER BY id DESC LIMIT 3";

$product_result = mysqli_query($conn,$product_query);



while($product = mysqli_fetch_assoc($product_result))
{


if(file_exists("uploads/".$product['image']))
{
    $img = "uploads/".$product['image'];
}
else
{
    $img = "assets/images/".$product['image'];
}


?>


<div class="col-md-4 mb-4">


<div class="product-card">


<img src="<?php echo $img; ?>">


<h5>

<?php echo $product['product_name']; ?>

</h5>


<a href="products.php">
View More
</a>


</div>


</div>



<?php } ?>


</div>


</div>

</section>
<!-- CONTACT CTA -->


<section class="contact-cta">


<div class="container text-center">


<h2>
Need Industrial Repair Service?
</h2>


<p>
Contact Nilkanth Sales & Service today for professional machine repair and maintenance.
</p>



<a href="tel:7721075076"
class="btn btn-warning me-2">

<i class="fa fa-phone"></i>

Call Now

</a>



<a href="https://wa.me/917721075076"
target="_blank"
class="btn btn-success">

<i class="fab fa-whatsapp"></i>

WhatsApp

</a>


</div>


</section>


<?php include 'includes/footer.php'; ?>