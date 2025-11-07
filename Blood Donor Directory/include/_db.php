<?php 
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_donor_directory";

$conn = mysqli_connect($servername,$username,$password,$database);

if(!$conn){
    die("Unable to connect to".mysqli_connect_error());
}


?>