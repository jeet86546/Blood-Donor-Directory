<!DOCTYPE html>

<head>
    <title>Blood Donor Directory</title>


    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Blood Donation Website">

    <!-- Bootstrap Link CSS Files -->


    <link rel="stylesheet" href="css/style1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">


    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous"> -->

    <link rel="stylesheet" href="css/custom1.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
</head>
<?php 
    
    session_start();
    
    include 'navigation.php';
if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
    $id = $_SESSION['userid'];
    $sql = "SELECT `savelife` FROM `donors` where `user_id` = $id;";
    $result = mysqli_query($conn, $sql);
    
    $row = mysqli_fetch_assoc($result);
    $numRows = mysqli_num_rows($result);
    if($numRows !=0){        
        $savelife = $row['savelife'];
    if($savelife != "0000-00-00"){
            $start = date_create("$savelife"); 
            $end = date_create();
            $diff = date_diff($start,$end);
            $diffmonth = $diff -> m ;  
                    if($diffmonth >= 3){
                        $_SESSION['donated_form'] = 'false';
                        $_SESSION['hide_donate_nav'] = false;
                        mysqli_query($conn, "CALL update_user_donated_column($id, 'false')"); 
                        mysqli_query($conn, "DELETE FROM `donors` WHERE `user_id` = $id"); 
                        
                        include 'navigation.php';
                        
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>We wanted to inform you that you are now eligible to donate blood, following the 3-month waiting period required by our donation policy.</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                    }
    }
}
}

 
?>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>