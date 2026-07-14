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
"SELECT image FROM gallery WHERE id='$id'");



$data=mysqli_fetch_assoc($get);



$image=$data['image'];



if(file_exists("../gallery_uploads/".$image))
{

unlink("../gallery_uploads/".$image);

}




mysqli_query($conn,
"DELETE FROM gallery WHERE id='$id'");



header("Location: manage-gallery.php");


?>