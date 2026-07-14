<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include "../config/database.php";


if(isset($_POST['submit']))
{

$product_name = $_POST['product_name'];

$category = $_POST['category'];

$brand = $_POST['brand'];

$model = $_POST['model'];

$description = $_POST['description'];



$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];


$upload_path = "../uploads/".$image;


move_uploaded_file($tmp,$upload_path);





$query = "INSERT INTO products

(product_name,category,brand,model,image,description,created_at)

VALUES

('$product_name',
'$category',
'$brand',
'$model',
'$image',
'$description',
NOW())";





if(mysqli_query($conn,$query))
{

echo "<script>

alert('Product Added Successfully');

window.location='manage-product.php';

</script>";

}

else
{

echo mysqli_error($conn);

}


}


?>



<!DOCTYPE html>
<html>

<head>

<title>
Add Product
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card p-4">


<h2>
Add Product
</h2>




<form method="POST" enctype="multipart/form-data">





<div class="mb-3">

<label>
Product Name
</label>


<input type="text"
name="product_name"
class="form-control"
required>


</div>






<div class="mb-3">

<label>
Category
</label>


<select name="category"
class="form-control"
required>


<option value="">
Select Category
</option>


<option>
Welding Machines
</option>


<option>
Power Tools
</option>


<option>
Industrial Tools
</option>


<option>
Accessories & Spare Parts
</option>


<option>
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
required>


</div>






<div class="mb-3">

<label>
Model
</label>


<input type="text"
name="model"
class="form-control">


</div>






<div class="mb-3">

<label>
Product Image
</label>


<input type="file"
name="image"
class="form-control"
required>


</div>






<div class="mb-3">

<label>
Description
</label>


<textarea name="description"
class="form-control"
rows="5"></textarea>


</div>






<button name="submit"
class="btn btn-warning">

Add Product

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