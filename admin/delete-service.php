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
"SELECT image FROM services WHERE id='$id'");


$data=mysqli_fetch_assoc($get);



if(file_exists("../service_uploads/".$data['image']))
{

unlink("../service_uploads/".$data['image']);

}



mysqli_query($conn,
"DELETE FROM services WHERE id='$id'");



header("Location: manage-service.php");


?>