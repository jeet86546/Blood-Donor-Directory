<?php
session_start();
include './include/_db.php';
$fromUser = $_POST['fromUser'];
$toUser = $_POST['toUser'];
$message = $_POST['message'];    


$output = "";
	    $sql = "
        INSERT INTO `chat` (`FromUser`, `ToUser`, `message`, `messagetime`) VALUES ('$fromUser', '$toUser', '$message', current_timestamp());";

        $result = mysqli_query($conn, $sql);
        if($result){
            $output = "";
        }else{
            $output = "Error";
        }
        echo $output;
		?>

