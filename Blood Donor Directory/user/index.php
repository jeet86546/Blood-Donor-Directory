<?php 

	include 'include/header.php';
    include '../include/_db.php';

    if(isset($_SESSION['id']) && !empty($_SESSION['id'])) {
        $id = $_SESSION['id'];
        $sql = "SELECT * FROM `donors` where `D_id` = $id;";
        
        $result = mysqli_query($conn, $sql);
        
		if(mysqli_num_rows($result)>0){
            while ($row = mysqli_fetch_assoc($result)) {
                
                $Donor_name = $row['D_name'];
                $Donor_email = $row['D_email'];
                $Donor_contact_no =  $row['D_phone'];
                $Donor_gender =  $row['D_gender'];
                $Donor_blood_group = $row['D_blood_group']; 
                $Donor_dob =  $row['D_dob'];
                $Donor_city =  $row['D_city'];
                $savelife =  $row['savelife'];
            }
        }

        
        if (isset($_POST['date1'])) {
            $show_alert =  '<div class="alert alert-danger alert-dismissable" style="font-size: 18px;">
            <strong>Warning!</strong> Are you sure you want a save the life if
            you press yes, then you will not be able to show before 3 months.

            <form action="" method="post">

                <div class="buttons" style="padding: 20px 10px">
                    <input type="text" value="'.$_SESSION['id'].'" hidden="true" name="userId" />
                    <button class="btn btn-primary" id="yes" name="updatesave" type="submit">
                        Yes
                    </button>
                    <button class="btn btn-info" id="no" name="no">No</button>
                </div>
            </form>
            </div>';


        
    }if(isset($_POST['userId'])){
        $userId = $_POST['userId'];
        $c_date = date_create();
        $currentdate = date_format($c_date,'Y.m.d');
        $sql = "UPDATE `donors` SET `savelife` =' $currentdate'   WHERE `D_id` = $id;";
        $result = mysqli_query($conn, $sql);
        $savelife == '$currentdate';
        header( "Location: index.php" );
    }  
    }else{
        header ("Location: /donatetheblood/index.php");
    }

?>

<style>
h1,
h3 {
    display: inline-block;
    padding: 10px;
    color: white;
}

.name {
    color: #e74c3c;
    /* font: size 300px; */
    font-weight: 700;
}

.donors_data {
    background-color: white;
    border-radius: 5px;
    margin: 5px 5px;
    -webkit-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    -moz-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    padding: 20px;
}
</style>

<div class="container" style="padding: 60px 0">
    <div class="row">
        <div class="col-md-12 col-md-push-1">
            <div class="panel panel-default" style="padding: 20px">
                <div class="panel-body">

                    <div class="heading text-center name">
                        <h1 class="name">
                            Welcome
                            <?php echo $Donor_name; ?>
                        </h1>
                    </div>
                    <p class="text-center">
                        Here you can mennage your account update your profile
                    </p>
                    <!-- PHP -->

                    <div class="test-success text-center" id="data" style="margin-top: 20px">
                        <!-- Display Message here-->
                        <?php if(isset($show_alert))echo $show_alert; ?>
                        <div>
                            <?php 
                    if($savelife == '0'){
                        echo '<form action="" method="post">
                        <button style="margin-top: 20px" name="date" id="save_the_life"
                            class="btn btn-lg btn-danger center-aligned">
                            Save The Life
                        </button>
                    </form>';
                    }else{
                        $start = date_create("$savelife"); 
                        $end = date_create();
                        $diff = date_diff($start,$end);
                        $diffmonth = $diff -> m ;  

                        if($diffmonth >= 3){
                            echo '<form action="" method="post">
                        <button style="margin-top: 20px" name="date1" id="save_the_life"
                            class="btn btn-lg btn-danger center-aligned">
                            Save The Life
                        </button>
                    </form>';
                        }else{

                            echo '<div class="test-success text-center" id="data" style="margin-top: 20px">
                            <!-- Display Message here-->
                            <div class="donors_data">
                            <span class="name">congratulations</span>
                            <span>You Already Safe the life. You will donate the blood after
                            three months. We are very thanking full to you</span>
                            </div>
                            </div>';
                        }
                    }
                    ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php

include 'include/footer.php'; 
?>