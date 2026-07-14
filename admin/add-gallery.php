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

$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];


move_uploaded_file(
$tmp,
"../gallery_uploads/".$image
);



$query = "INSERT INTO gallery(image,created_at)
VALUES('$image',NOW())";


if(mysqli_query($conn,$query))
{

echo "
<script>
alert('Image Added Successfully');
window.location='manage-gallery.php';
</script>
";

}


}


?>


<!DOCTYPE html>
<html>

<head>

<title>
Add Gallery Image
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card p-4">


<h2>
Add Gallery Image
</h2>



<form method="POST" enctype="multipart/form-data">



<div class="mb-3">


<label>
Select Image
</label>


<input type="file"
name="image"
class="form-control"
required>


</div>




<button name="submit"
class="btn btn-warning">

Upload Image

</button>


<a href="manage-gallery.php"
class="btn btn-dark">

Back

</a>



</form>



</div>


</div>



</body>

</html>