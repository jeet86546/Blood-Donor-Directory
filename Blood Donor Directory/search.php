<?php 

	//include header file
	include ('include/header.php');

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link rel="stylesheet" href="css/extra.css">
    
<style>
.size {
    min-height: 0px;
    padding: 60px 0 40px 0;

}

.loader {
    display: none;
    width: 69px;
    height: 89px;
    position: absolute;
    top: 25%;
    left: 50%;
    padding: 2px;
    z-index: 1;
}

.loader .fa {
    color: #e74c3c;
    font-size: 52px !important;
}

.form-group {
    text-align: left;
}

h1 {
    color: white;
}

h3 {
    color: #e74c3c;
    text-align: center;
}

.red-bar {
    width: 25%;
}

.name {
    color: #e74c3c;
    font-size: 22px;
    font-weight: 700;
}

.donors_data {
    background-color: white;
    border-radius: 5px;
    margin: 25px;
    -webkit-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    -moz-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    padding: 20px 10px 20px 30px;
}


/* Blood details card */
.card {
    border-radius: 9px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
    margin-bottom: 20px;
    padding: 0;
}


.card-header {
    background-color: #dc3545;
    color: #fff;

    padding: 12px 20px;
}

.card-header h3 {
    color: white;
    margin: 0;
    padding: 0;
    text-align: start;
}

.card-body {
    line-height: 1;
    font-size: 1rem;
}

.card-body p {
    color: rgb(36, 36, 36);
}

/* Custom classes for responsive layout */
.card-col {
    padding: 5px;
}

@media (min-width: 767px) and (max-width: 994px) {
    .col-md-4 {

        flex: 0 0 100%;
        max-width: 50%;
    }
}


.col-md-4 {
    margin-top: 20px;
}
</style>
<div class="container-fluid red-background size">
    <div class="row">
        <div class="ccol-md-6 offset-md-3">
            <h1 class="text-center">Search Donors</h1>
            <hr class="white-bar">
            <br>
            <div class="form-inline text-center" style="">
                <div class="form-group text-center center-aligned">
                    <select style="width: 220px; height: 45px;" name="city1" id="city" class="form-control demo-default"
                        required>
                        <option value="">-- Select --</option>
                        <option value="Ahmedabad">Ahmedabad</option>
                        <option value="Surat">Surat</option>
                        <option value="Vadodara">Vadodara</option>
                        <option value="Rajkot">Rajkot</option>
                        <option value="Bhavnagar">Bhavnagar</option>
                        <option value="Jamnagar">Jamnagar</option>
                        <option value="Junagadh">Junagadh</option>
                        <option value="Anand">Anand</option>
                        <option value="Navsari">Navsari</option>
                        <option value="Morbi">Morbi</option>
                        <option value="Gandhidham">Gandhidham</option>
                        <option value="Nadiad">Nadiad</option>
                        <option value="Surendranagar">Surendranagar</option>
                        <option value="Bharuch">Bharuch</option>
                        <option value="Mehsana">Mehsana</option>
                        <option value="Bhuj">Bhuj</option>
                        <option value="Anjar">Anjar</option>
                        <option value="Porbandar">Porbandar</option>
                        <option value="Godhra">Godhra</option>
                        <option value="Palanpur">Palanpur</option>
                        <option value="Valsad">Valsad</option>
                        <option value="Himmatnagar">Himmatnagar</option>
                    </select>

                    </select>
                </div>
                <div class="form-group center-aligned">
                    <select name="blood_group1" id="blood_group" style="padding: 0 20px; width: 220px; height: 45px;"
                        class="form-control demo-default text-center margin10px">

                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>

                    </select>
                </div>
                <div class="form-group center-aligned">
                    <button type="button" class="btn btn-lg btn-default" id="search1"
                        style="color: #e74c3c;border-radius: 25px;padding: 10px 30px; font-size: 22px;font-weight: 700; background-color: #fff;">Search</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container" style="min-height: 50vh;">
    <div class="row" id="data">
        <?php
        if((isset($_GET['city']) && !empty(trim($_GET['city']))) && (isset($_GET['blood_group']) && !empty(trim($_GET['blood_group'])))){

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
		<div class="alert alert-success alert-dismissible fade show" role="alert" style="width: 100%;">
			<strong>Data Not Found.</strong>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
		';
	}

}

?>

    </div>
</div>
<div class="loader" id="wait">
    <i class="fa fa-circle-o-notch fa-spin" aria-hidden="true"></i>
</div>


<script type="text/javascript">
    $('#search1').click(function() {
        var city=$("#city").val();
        var blood_group=$("#blood_group").val();
        $.ajax({
        url: 'ajaxsearch.php',
        type: 'GET', 
        data: {
            city: city,
            blood_group: blood_group
        },
        
        success: function(data) {
            if (!data.error) {
                $("#data").html(data);
            }
        },
    });
});



</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<?php
include 'include/footer.php';
?>
