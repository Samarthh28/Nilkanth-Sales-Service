<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";


$query = "SELECT * FROM products ORDER BY id DESC";

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>
<html>

<head>


<title>
Manage Products
</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<style>


body
{
    background:#f5f6fa;
}



.product-img
{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
}


</style>


</head>


<body>



<div class="container mt-5">



<div class="d-flex justify-content-between mb-4">


<h2>
Manage Products
</h2>



<a href="add-product.php"
class="btn btn-warning">

+ Add Product

</a>


</div>






<div class="card p-3">


<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>


<th>
Image
</th>


<th>
Product Name
</th>



<th>
Category
</th>



<th>
Brand
</th>


<th>
Model
</th>


<th>
Description
</th>


<th>
Action
</th>


</tr>


</thead>



<tbody>



<?php


while($row=mysqli_fetch_assoc($result))

{


?>



<tr>



<td>


<img src="../uploads/<?php echo $row['image']; ?>"
class="product-img">


</td>





<td>

<?php echo $row['product_name']; ?>

</td>





<td>

<span class="badge bg-primary">

<?php echo $row['category']; ?>

</span>

</td>





<td>

<?php echo $row['brand']; ?>

</td>





<td>

<?php echo $row['model']; ?>

</td>





<td>

<?php echo $row['description']; ?>

</td>





<td>


<a href="edit-product.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>





<a href="delete-product.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Product?')"
class="btn btn-danger btn-sm">

Delete

</a>



</td>



</tr>



<?php


}


?>



</tbody>


</table>


</div>


</div>


</div>



</body>

</html>