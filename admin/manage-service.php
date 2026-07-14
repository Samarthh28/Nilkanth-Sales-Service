<?php

session_start();

if(!isset($_SESSION['admin']))
{
header("Location: login.php");
exit();
}


include "../config/database.php";


$result=mysqli_query($conn,
"SELECT * FROM services ORDER BY id DESC");


?>


<!DOCTYPE html>

<html>

<head>

<title>
Manage Services
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

.service-img
{
width:120px;
height:100px;
object-fit:cover;
border-radius:10px;
}

</style>

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="d-flex justify-content-between mb-4">


<h2>
Manage Services
</h2>


<a href="add-service.php"
class="btn btn-warning">

+ Add Service

</a>


</div>




<div class="card p-3">


<div class="table-responsive">


<table class="table table-bordered">


<thead class="table-dark">


<tr>

<th>
Image
</th>

<th>
Service Name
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


<img src="../service_uploads/<?php echo $row['image']; ?>"
class="service-img">


</td>



<td>

<?php echo $row['service_name']; ?>

</td>



<td>

<?php echo $row['description']; ?>

</td>



<td>


<a href="edit-service.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>



<a href="delete-service.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Service?')"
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