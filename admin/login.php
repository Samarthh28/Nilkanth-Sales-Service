<?php

session_start();

include '../config/database.php';


if(isset($_POST['login']))
{

$username = $_POST['username'];

$password = $_POST['password'];


$query = "SELECT * FROM admin 
WHERE username='$username'
AND password='$password'";


$result = mysqli_query($conn,$query);


if(mysqli_num_rows($result)>0)
{

$_SESSION['admin']=$username;

header("location:dashboard.php");

}

else
{

$error="Invalid Login Details";

}

}


?>


<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-dark">


<div class="container mt-5">


<div class="row justify-content-center">


<div class="col-md-4">


<div class="card p-4">


<h3 class="text-center">
Admin Login
</h3>


<?php

if(isset($error))
{
echo "<p class='text-danger'>$error</p>";
}

?>


<form method="POST">


<input 
type="text"
name="username"
class="form-control mb-3"
placeholder="Username">


<input 
type="password"
name="password"
class="form-control mb-3"
placeholder="Password">


<button 
name="login"
class="btn btn-warning w-100">

Login

</button>


</form>


</div>


</div>


</div>


</div>


</body>

</html>