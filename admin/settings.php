<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


include "../config/database.php";



$get = mysqli_query($conn,
"SELECT * FROM settings WHERE id=1");


$data = mysqli_fetch_assoc($get);





if(isset($_POST['update']))
{


$shop_name = $_POST['shop_name'];

$address = $_POST['address'];

$mobile = $_POST['mobile'];

$timing = $_POST['timing'];

$brands = $_POST['brands'];




$query = "UPDATE settings SET

shop_name='$shop_name',

address='$address',

mobile='$mobile',

timing='$timing',

brands='$brands'

WHERE id=1";




if(mysqli_query($conn,$query))
{

echo "

<script>

alert('Settings Updated Successfully');

window.location='settings.php';

</script>

";

}



}



?>



<!DOCTYPE html>

<html>


<head>


<title>
Website Settings
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>



<body class="bg-light">


<div class="container mt-5">



<div class="card p-4">



<h2>
Business Settings
</h2>




<form method="POST">



<div class="mb-3">


<label>
Shop Name
</label>


<input type="text"
name="shop_name"
class="form-control"
value="<?php echo $data['shop_name']; ?>">


</div>






<div class="mb-3">


<label>
Address
</label>


<textarea name="address"
class="form-control"
rows="3"><?php echo $data['address']; ?></textarea>


</div>






<div class="mb-3">


<label>
Mobile Number
</label>


<input type="text"
name="mobile"
class="form-control"
value="<?php echo $data['mobile']; ?>">


</div>






<div class="mb-3">


<label>
Business Timing
</label>


<input type="text"
name="timing"
class="form-control"
value="<?php echo $data['timing']; ?>">


</div>






<div class="mb-3">


<label>
Authorized Brands
</label>


<textarea name="brands"
class="form-control"
rows="3"><?php echo $data['brands']; ?></textarea>


</div>





<button name="update"
class="btn btn-warning">

Save Settings

</button>




<a href="dashboard.php"
class="btn btn-dark">

Back

</a>




</form>


</div>


</div>



</body>


</html>