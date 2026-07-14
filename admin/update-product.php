<?php


include '../config/database.php';



$id = $_POST['id'];

$product_name = $_POST['product_name'];

$brand = $_POST['brand'];

$model = $_POST['model'];

$description = $_POST['description'];



if($_FILES['image']['name'] != "")
{


$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];


move_uploaded_file(
$tmp,
"../uploads/".$image
);



$query = "UPDATE products SET

product_name='$product_name',
brand='$brand',
model='$model',
image='$image',
description='$description'

WHERE id=$id";


}

else
{


$query = "UPDATE products SET

product_name='$product_name',
brand='$brand',
model='$model',
description='$description'

WHERE id=$id";


}



mysqli_query($conn,$query);



header("location:manage-product.php");


?>