<?php

session_start();


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";


$result = mysqli_query($conn,
"SELECT * FROM gallery ORDER BY id DESC");


?>


<!DOCTYPE html>

<html>

<head>

<title>
Manage Gallery
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

.gallery-img
{
width:150px;
height:120px;
object-fit:cover;
border-radius:10px;
}

</style>


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="d-flex justify-content-between mb-4">


<h2>
Manage Gallery
</h2>


<a href="add-gallery.php"
class="btn btn-warning">

+ Add Image

</a>


</div>




<div class="row">


<?php


while($row=mysqli_fetch_assoc($result))

{


?>


<div class="col-md-4 mb-4">


<div class="card p-3 text-center">


<img src="../gallery_uploads/<?php echo $row['image']; ?>"
class="gallery-img mx-auto">



<br>


<a href="delete-gallery.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Image?')"
class="btn btn-danger">

Delete

</a>



</div>


</div>



<?php

}

?>



</div>



</div>


</body>

</html>