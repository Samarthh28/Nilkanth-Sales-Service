<?php

session_start();

if(!isset($_SESSION['admin']))
{
header("Location: login.php");
exit();
}


include "../config/database.php";


$id=$_GET['id'];



$get=mysqli_query($conn,
"SELECT * FROM services WHERE id='$id'");


$data=mysqli_fetch_assoc($get);





if(isset($_POST['update']))
{


$service_name=$_POST['service_name'];

$description=$_POST['description'];


$image=$data['image'];



if(!empty($_FILES['image']['name']))
{


$new_image=$_FILES['image']['name'];

$tmp=$_FILES['image']['tmp_name'];


move_uploaded_file(
$tmp,
"../service_uploads/".$new_image
);



$image=$new_image;


}




$query="UPDATE services SET

service_name='$service_name',

description='$description',

image='$image'

WHERE id='$id'";




mysqli_query($conn,$query);



echo "

<script>

alert('Service Updated');

window.location='manage-service.php';

</script>

";


}



?>



<!DOCTYPE html>
<html>

<head>

<title>
Edit Service
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card p-4">


<h2>
Edit Service
</h2>



<form method="POST" enctype="multipart/form-data">



<input type="text"
name="service_name"
class="form-control mb-3"
value="<?php echo $data['service_name']; ?>">



<textarea name="description"
class="form-control mb-3"><?php echo $data['description']; ?></textarea>



<img src="../service_uploads/<?php echo $data['image']; ?>"
width="120"
class="mb-3">



<input type="file"
name="image"
class="form-control mb-3">



<button name="update"
class="btn btn-warning">

Update

</button>



</form>



</div>


</div>


</body>

</html>