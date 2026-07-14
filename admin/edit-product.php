<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";


$id = $_GET['id'];



$get = mysqli_query($conn,"SELECT * FROM products WHERE id='$id'");


$product = mysqli_fetch_assoc($get);





if(isset($_POST['update']))
{


$product_name = $_POST['product_name'];

$category = $_POST['category'];

$brand = $_POST['brand'];

$model = $_POST['model'];

$description = $_POST['description'];




$image = $product['image'];



if(!empty($_FILES['image']['name']))
{


$new_image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];


move_uploaded_file(
$tmp,
"../uploads/".$new_image
);


$image = $new_image;


}





$query = "UPDATE products SET

product_name='$product_name',

category='$category',

brand='$brand',

model='$model',

image='$image',

description='$description'

WHERE id='$id'";





if(mysqli_query($conn,$query))
{

echo "

<script>

alert('Product Updated Successfully');

window.location='manage-product.php';

</script>

";

}


}



?>





<!DOCTYPE html>

<html>

<head>


<title>
Edit Product
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">



<div class="container mt-5">


<div class="card p-4">


<h2>
Edit Product
</h2>




<form method="POST" enctype="multipart/form-data">





<div class="mb-3">

<label>
Product Name
</label>


<input type="text"
name="product_name"
class="form-control"
value="<?php echo $product['product_name']; ?>"
required>


</div>






<div class="mb-3">

<label>
Category
</label>


<select name="category"
class="form-control"
required>


<option value="Welding Machines"
<?php if($product['category']=="Welding Machines"){echo "selected";} ?>>
Welding Machines
</option>



<option value="Power Tools"
<?php if($product['category']=="Power Tools"){echo "selected";} ?>>
Power Tools
</option>



<option value="Industrial Tools"
<?php if($product['category']=="Industrial Tools"){echo "selected";} ?>>
Industrial Tools
</option>



<option value="Accessories & Spare Parts"
<?php if($product['category']=="Accessories & Spare Parts"){echo "selected";} ?>>
Accessories & Spare Parts
</option>



<option value="Service Equipment"
<?php if($product['category']=="Service Equipment"){echo "selected";} ?>>
Service Equipment
</option>



</select>


</div>






<div class="mb-3">

<label>
Brand
</label>


<input type="text"
name="brand"
class="form-control"
value="<?php echo $product['brand']; ?>"
required>


</div>







<div class="mb-3">

<label>
Model
</label>


<input type="text"
name="model"
class="form-control"
value="<?php echo $product['model']; ?>">


</div>







<div class="mb-3">

<label>
Current Image
</label>

<br>


<img src="../uploads/<?php echo $product['image']; ?>"
width="120">


</div>







<div class="mb-3">

<label>
Change Image
</label>


<input type="file"
name="image"
class="form-control">


</div>







<div class="mb-3">


<label>
Description
</label>


<textarea name="description"
class="form-control"
rows="5"><?php echo $product['description']; ?></textarea>


</div>







<button name="update"
class="btn btn-warning">

Update Product

</button>





<a href="manage-product.php"
class="btn btn-dark">

Back

</a>





</form>



</div>


</div>


</body>


</html>