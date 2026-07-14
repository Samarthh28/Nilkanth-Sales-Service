<?php

include 'config/database.php';


if(isset($_POST['submit']))
{


$name = $_POST['name'];

$mobile = $_POST['mobile'];

$machine = $_POST['machine'];

$problem = $_POST['problem'];



$query = "INSERT INTO enquiries
(name,mobile,machine,problem,created_at)

VALUES

('$name',
'$mobile',
'$machine',
'$problem',
NOW())";



if(mysqli_query($conn,$query))
{

echo "

<script>

alert('Your enquiry submitted successfully');

</script>

";

}


}



?>


<?php include 'includes/header.php'; ?>





<!-- PAGE HEADER -->


<section class="page-header">


<div class="container text-center text-white">


<h1>
Contact Us
</h1>


<p>
Get In Touch With Nilkanth Sales & Service
</p>


</div>


</section>








<section class="contact-page py-5">


<div class="container">


<div class="row">





<!-- CONTACT INFO -->


<div class="col-md-5 mb-4">



<div class="contact-info-box">



<h2>
Contact Information
</h2>




<div class="contact-item">

<i class="fa fa-location-dot"></i>

<p>
MIDC, Front of Piaggio Company,
<br>
Baramati - 413133
</p>

</div>





<div class="contact-item">

<i class="fa fa-phone"></i>


<p>

<a href="tel:7721075076">

+91 7721075076

</a>

</p>


</div>





<div class="contact-item">

<i class="fa fa-clock"></i>


<p>

Monday - Saturday

<br>

9:00 AM - 7:30 PM

<br>

Sunday Closed

</p>


</div>





<div class="mt-3">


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




</div>


</div>







<!-- FORM -->


<div class="col-md-7">


<div class="contact-form">


<h2>
Send Enquiry
</h2>




<form method="POST">



<div class="mb-3">


<input type="text"
name="name"
class="form-control"
placeholder="Your Name"
required>


</div>





<div class="mb-3">


<input type="tel"
name="mobile"
class="form-control"
placeholder="Mobile Number"
required>


</div>






<div class="mb-3">


<input type="text"
name="machine"
class="form-control"
placeholder="Machine Name">


</div>






<div class="mb-3">


<textarea name="problem"
class="form-control"
rows="5"
placeholder="Machine Problem"></textarea>


</div>





<button name="submit"
type="submit"
class="btn btn-warning">


<i class="fa fa-paper-plane"></i>

Send Message


</button>




</form>



</div>



</div>






</div>


</div>


</section>








<!-- MAP -->


<section class="map-section">


<iframe

src="https://maps.google.com/maps?q=MIDC%20Baramati%20Piaggio&t=&z=15&ie=UTF8&iwloc=&output=embed"

width="100%"

height="400"

style="border:0;"

allowfullscreen=""

loading="lazy">

</iframe>


</section>







<?php include 'includes/footer.php'; ?>