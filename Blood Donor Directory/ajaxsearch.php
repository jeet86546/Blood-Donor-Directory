<?php
        // <!--  Display The Search Result --> 
    
// if (isset($_POST['SignIn'])) {
        // if((isset($_GET['city']) && !empty(trim($_GET['city']))) && (isset($_GET['blood_group']) && !empty(trim($_GET['blood_group'])))){
session_start();
            $searchblood = $_GET['blood_group'];
        $searchcity = $_GET['city'];
         
    
        include './include/_db.php';
	    $sql = "SELECT * FROM `donors` WHERE `D_city` = '$searchcity' OR `D_blood_group` = '$searchblood';";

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
			$Donor_id = $row['user_id'];
            if (isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
        
            if($_SESSION['userid'] == $Donor_id)  {
                continue;
            }}
                    $start = date_create("$savelife"); 
                    $end = date_create();
                    $diff = date_diff($start,$end);
                    $diffmonth = $diff -> m ;  
                
                    if($diffmonth >= 3 || $row['savelife'] =='0000-00-00'){
                        echo'<div class="col-md-4">
                        <div class="card">
                        <div class="card-header" style="border-top-left-radius: 9px; border-top-right-radius: 9px;">
                        <h3>Blood Details</h3>
                        </div>
                        <div class="card-body">
                        <p><strong>Name:</strong> '.$Donor_name.'</p>
                        <p><strong>Blood Type:</strong> '.$Donor_blood_group.'</p>
                        <p><strong>Email:</strong> '.$Donor_email.'</p>
                        <p><strong>No:</strong>  '.$Donor_contact_no.'</p>
                        <p><strong>City:</strong> '.$Donor_city.'</p>';
        
                        if (isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
        
                            echo '<a href="donor.php?id='.$Donor_id.'" class="btn btn-danger" style="margin-right: 10px;">Donate Now</a>';
                            echo '<a href="" class="btn btn-outline-danger">View Now</a>';
                        }else{
                            echo '<a href="" class="btn btn-danger checklogin" style="margin-right: 10px;">Donate Now</a>';
                            echo '<a href="" class="btn btn-outline-danger checklogin">View Now</a>';
                        }
                        echo '</div>
                        </div>
                        </div>';
                    }else{

                        
                        echo'<div class="col-md-4">
                        <div class="card">
                        <div class="card-header" style="border-top-left-radius: 9px; border-top-right-radius: 9px;">
                        <h3>Blood Details</h3>
                        </div>
                        <div class="card-body">
                        <p><strong>Name:</strong> '.$Donor_name.'</p>
                        <p><strong>Blood Type:</strong> '.$Donor_blood_group.'</p>
                        <p><strong>City:</strong> '.$Donor_city.'</p>
                        <h4 class="name text-center" style="color: #dc3545;">Donated</h4>
                        </div>
                        </div>
                        </div>';
            }
        }
	}else{
		echo '
		<div class="alert alert-success alert-dismissible fade show" role="alert" style="width:100%;">
			<strong>Data Not Found.</strong>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
		';
	}

// }

		?>