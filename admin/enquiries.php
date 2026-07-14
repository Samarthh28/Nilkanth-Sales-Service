<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";


$result = mysqli_query($conn,
"SELECT * FROM enquiries ORDER BY id DESC");


?>


<!DOCTYPE html>
<html>

<head>

<title>
Customer Enquiries
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">



<div class="container mt-5">


<div class="d-flex justify-content-between mb-4">


<h2>
Customer Enquiries
</h2>


<a href="dashboard.php"
class="btn btn-dark">

Dashboard

</a>


</div>





<div class="card p-3">


<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>
Name
</th>


<th>
Mobile
</th>


<th>
Machine
</th>


<th>
Problem
</th>


<th>
Date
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

<?php echo $row['name']; ?>

</td>



<td>

<a href="tel:<?php echo $row['mobile']; ?>">

<?php echo $row['mobile']; ?>

</a>

</td>




<td>

<?php echo $row['machine']; ?>

</td>



<td>

<?php echo $row['problem']; ?>

</td>




<td>

<?php echo $row['created_at']; ?>

</td>




<td>


<a href="delete-enquiry.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Enquiry?')"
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