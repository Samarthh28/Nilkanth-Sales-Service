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

$service_name = $_POST['service_name'];

$description = $_POST['description'];


$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];



move_uploaded_file(
$tmp,
"../service_uploads/".$image
);



$query = "INSERT INTO services
(service_name,description,image)

VALUES

('$service_name',
'$description',
'$image')";



if(mysqli_query($conn,$query))
{

echo "

<script>

alert('Service Added Successfully');

window.location='manage-service.php';

</script>

";

}


}


?>



<!DOCTYPE html>
<html>

<head>

<title>
Add Service
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card p-4">


<h2>
Add Service
</h2>


<form method="POST" enctype="multipart/form-data">


<div class="mb-3">

<label>
Service Name
</label>


<input type="text"
name="service_name"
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




<div class="mb-3">

<label>
Service Image
</label>


<input type="file"
name="image"
class="form-control">


</div>



<button name="submit"
class="btn btn-warning">

Add Service

</button>



<a href="manage-service.php"
class="btn btn-dark">

Back

</a>



</form>


</div>


</div>


</body>

</html>