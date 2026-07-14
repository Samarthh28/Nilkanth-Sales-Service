<?php

// Footer Settings

include __DIR__ . "/../config/database.php";


$setting_query = mysqli_query($conn,
"SELECT * FROM settings WHERE id=1");


$setting = mysqli_fetch_assoc($setting_query);


?>



<!-- Footer -->


<footer class="main-footer">


<div class="container">


<div class="row">



<!-- Company Info -->

<div class="col-md-4 mb-4">


<h3>

<?php echo $setting['shop_name']; ?>

</h3>


<p>

Authorized Industrial Power Tools & Welding Machine Service Center.

</p>



<p>

<i class="fa fa-location-dot"></i>


<?php echo $setting['address']; ?>


</p>



</div>





<!-- Quick Links -->

<div class="col-md-4 mb-4">


<h4>
Quick Links
</h4>


<ul class="footer-links">


<li>
<a href="index.php">
Home
</a>
</li>


<li>
<a href="about.php">
About
</a>
</li>


<li>
<a href="services.php">
Services
</a>
</li>


<li>
<a href="products.php">
Products
</a>
</li>


<!--
<li>
<a href="gallery.php">
Gallery
</a>
</li>
-->

<li>
<a href="contact.php">
Contact
</a>
</li>


</ul>


</div>





<!-- Contact -->

<div class="col-md-4 mb-4">


<h4>
Contact Us
</h4>


<p>

<i class="fa fa-phone"></i>


<a href="tel:<?php echo $setting['mobile']; ?>">


+91 <?php echo $setting['mobile']; ?>


</a>


</p>





<p>

<i class="fa fa-clock"></i>


<?php echo $setting['timing']; ?>


</p>





<div class="footer-buttons">


<a href="https://wa.me/91<?php echo $setting['mobile']; ?>"
target="_blank"
class="whatsapp-btn">


<i class="fab fa-whatsapp"></i>


WhatsApp


</a>


</div>



</div>





</div>



<hr>



<div class="text-center">


<p>


© <?php echo date("Y"); ?>

<?php echo $setting['shop_name']; ?>.

All Rights Reserved.


</p>


</div>



</div>


</footer>





<!-- Bootstrap JS -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Floating WhatsApp Button -->

<a href="https://wa.me/917721075076"
target="_blank"
class="floating-whatsapp">

<i class="fab fa-whatsapp"></i>

</a>



<!-- Floating Call Button -->

<a href="tel:7721075076"
class="floating-call">

<i class="fa fa-phone"></i>

</a>
</body>

</html>