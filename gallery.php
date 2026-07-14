<?php include 'includes/header.php'; ?>

<?php

include 'config/database.php';

?>



<!-- PAGE HEADER -->

<section class="page-header">


<div class="container text-center text-white">


<h1>
Our Gallery
</h1>


<p>
Industrial Repair & Service Work
</p>


</div>


</section>







<!-- GALLERY -->


<section class="gallery-page py-5">


<div class="container">


<div class="row">



<?php


$query = "SELECT * FROM gallery ORDER BY id DESC";


$result = mysqli_query($conn,$query);



if(mysqli_num_rows($result)>0)

{


while($row=mysqli_fetch_assoc($result))

{


?>



<div class="col-md-4 col-6 mb-4">


<div class="gallery-item">



<img src="gallery_uploads/<?php echo $row['image']; ?>"
onclick="openImage(this.src)"
alt="Gallery Image">



</div>


</div>




<?php


}


}

else

{


echo "

<div class='text-center'>

<h4>No Gallery Images Available</h4>

</div>

";


}


?>



</div>


</div>


</section>







<!-- IMAGE POPUP -->


<div id="imageModal"
class="image-modal">


<span onclick="closeImage()">

&times;

</span>


<img id="modalImage">


</div>








<!-- CTA -->


<section class="contact-cta">


<div class="container text-center">


<h2>
Need Repair Service?
</h2>


<p>
Contact Nilkanth Sales & Service
</p>



<a href="contact.php"
class="btn btn-warning">

Contact Us

</a>


</div>


</section>







<script>


function openImage(src)

{

document.getElementById("imageModal").style.display="flex";

document.getElementById("modalImage").src=src;

}



function closeImage()

{

document.getElementById("imageModal").style.display="none";

}


</script>





<?php include 'includes/footer.php'; ?>