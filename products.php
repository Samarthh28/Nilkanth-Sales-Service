<?php include 'includes/header.php'; ?>


<?php

include 'config/database.php';


// Category Filter

$category = "";

if(isset($_GET['category']))
{
    $category = $_GET['category'];
}



if($category != "")
{

$query = "SELECT * FROM products 
WHERE category='$category'
ORDER BY id DESC";

}
else
{

$query = "SELECT * FROM products 
ORDER BY id DESC";

}


$result = mysqli_query($conn,$query);


?>





<!-- PAGE HEADER -->

<section class="page-header">

<div class="container text-center text-white">


<h1>
Our Products
</h1>


<p>
Industrial Tools & Equipment
</p>


</div>

</section>







<!-- CATEGORY FILTER -->

<section class="py-4">

<div class="container text-center">


<a href="products.php"
class="btn btn-dark m-1">

All Products

</a>


<a href="products.php?category=Welding Machines"
class="btn btn-warning m-1">

Welding Machines

</a>



<a href="products.php?category=Power Tools"
class="btn btn-warning m-1">

Power Tools

</a>




<a href="products.php?category=Industrial Tools"
class="btn btn-warning m-1">

Industrial Tools

</a>





<a href="products.php?category=Accessories & Spare Parts"
class="btn btn-warning m-1">

Accessories

</a>





<a href="products.php?category=Service Equipment"
class="btn btn-warning m-1">

Service Equipment

</a>



</div>

</section>







<!-- PRODUCTS -->

<section class="products-page py-5">


<div class="container">


<div class="row">



<?php



if(mysqli_num_rows($result) > 0)

{


while($row=mysqli_fetch_assoc($result))

{


?>



<div class="col-md-4 mb-4">


<div class="product-box">





<?php


$image=$row['image'];



if(file_exists("uploads/".$image))

{


?>


<img src="uploads/<?php echo $image; ?>"
alt="<?php echo $row['product_name']; ?>">



<?php

}

else

{

?>


<img src="assets/images/products/no-image.jpg"
alt="No Image">


<?php

}


?>







<div class="product-content">



<span class="brand-tag">

<?php echo $row['brand']; ?>

</span>





<h4>

<?php echo $row['product_name']; ?>

</h4>





<?php if(!empty($row['category'])) { ?>

<p>

<strong>Category:</strong>

<?php echo $row['category']; ?>

</p>

<?php } ?>







<?php if(!empty($row['model'])) { ?>

<p>

<strong>Model:</strong>

<?php echo $row['model']; ?>

</p>


<?php } ?>






<?php if(!empty($row['description'])) { ?>

<p>

<?php echo $row['description']; ?>

</p>


<?php } ?>






<a href="contact.php"
class="btn btn-warning">


<i class="fa fa-paper-plane"></i>

Enquire Now


</a>



</div>


</div>


</div>



<?php


}


}

else

{


echo "

<div class='text-center'>

<h4>No Products Available</h4>

</div>

";


}



?>




</div>


</div>


</section>






<?php include 'includes/footer.php'; ?>