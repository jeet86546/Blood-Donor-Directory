<?php 
  //include header file

  
  ob_start();
  include ('include/header.php');
  include './include/_db.php';
  if(isset($_SESSION['userlogin']) && $_SESSION['userlogin'] == true){
    if(isset($_SESSION['donated_form']) && $_SESSION['donated_form'] == "true"){
        header("Location: /donatetheblood/index.php?not=ds");
    }else{
    
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['userid'];
	$Donor_name = mysqli_real_escape_string($conn,$_POST['name']);
	$Donor_email = $_SESSION['user_email'];
	$Donor_contact_no =  mysqli_real_escape_string($conn,$_POST['contact_no']);
    $Donor_gender =  mysqli_real_escape_string($conn,$_POST['gender']);
	$Donor_blood_group =  mysqli_real_escape_string($conn,$_POST['blood_group']);
	$Donor_dob =  mysqli_real_escape_string($conn,$_POST['dob']);
	$Donor_city =  mysqli_real_escape_string($conn,$_POST['city']);
    // Check Form is not empty
    if (empty(trim($Donor_name)) || empty(trim($Donor_email)) || empty(trim($Donor_contact_no)) || empty(trim($Donor_dob)) || empty(trim($Donor_city))) {
        header("Location: /donatetheblood/donate.php?empty=true");
        ob_end_flush();
    } else {
                    $sql = "INSERT INTO `donors` (`D_name`,`D_email`,`D_phone`,`D_blood_group`,`D_city`,`D_dob`,`D_gender`,`savelife`,`user_id`,`D_timestamp`) VALUES ('$Donor_name', '$Donor_email',$Donor_contact_no,'$Donor_blood_group','$Donor_city','$Donor_dob','$Donor_gender','0000-00-00','$user_id', current_timestamp());";
                    $result = mysqli_query($conn, $sql);
                    if($result){
                        
                        $_SESSION['donated_form'] = 'true';
                        // Hide donate nav
                        $_SESSION['hide_donate_nav'] = true;
                        mysqli_query($conn, "CALL update_user_donated_column($user_id, 'true')");
                        
                        $_SESSION['alert_success'] = 'Your Donor Profile Created.';
                        header("Location: /donatetheblood/donate.php?succes=true");
                        ob_end_flush();
                        exit();
                    }
        
        }
        }
    }
  }else{
                    header("Location: /donatetheblood/index.php?else=s");

  }
?>
<style>
.size {
    min-height: 0px;
    padding: 60px 0 40px 0;

}

.form-container {
    background-color: white;
    border: .5px solid #eee;
    border-radius: 5px;
    padding: 20px 10px 20px 30px;
    -webkit-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    -moz-box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
    box-shadow: 0px 2px 5px -2px rgba(89, 89, 89, 0.95);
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

::-webkit-scrollbar {
    width: 0px;
    background-color: transparent;
}
</style>
<div class="container-fluid red-background size">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1 class="text-center">Donate Blood</h1>
            <hr class="white-bar">
        </div>
    </div>
</div>
<div class="container size">
    <div class="row">
        <div class="col-md-6 offset-md-3 form-container">
            <h3>Donate Blood</h3>
            <hr class="red-bar">

            <?php 
				include './include/alert.php';
                if(isset($_GET['passerr'])) echo $mcpassError;
                if(isset($_GET['succes'])) echo $mCreateAcc;
                if(isset($_GET['exist'])) echo $mexistError;
                if(isset($_GET['empty'])) echo $memptyForm; 
            ?>
            <form class="form-group" action="" method="post">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" name="name" id="fullname" placeholder="Full Name" required pattern="[A-Za-z/\s]+"
                        title="Only lower and upper case and space" class="form-control" autocomplete="off">
                </div>
                <!--full name-->
                <div class="form-group">
                    <label for="name">Blood Group</label><br>
                    <select class="form-control demo-default" id="blood_group" name="blood_group" required>
                        <option value="">---Select Your Blood Group---</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O+</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
                <!--End form-group-->
                <div class="form-group">
                    <label for="gender">Gender</label><br>
                    Male<input type="radio" name="gender" id="gender" value="Male"
                        style="margin-left:10px; margin-right:10px;" checked>
                    Fe-male<input type="radio" name="gender" id="gender" value="Fe-male" style="margin-left:10px;">
                </div>
                <!--gender-->

                <div class="form-group">
                    <label for="name">Date of Birth &nbsp;&nbsp;&nbsp;</label><br>
                    <input type="date" name="dob" id="dob" class="form-control" max="2005-01-01">
                </div>

                <div class="form-group">
                    <label for="contact_no">Contact No</label>
                    <input type="text" name="contact_no" value="" placeholder="03********" class="form-control" required
                        required pattern="^\d{10}$" title="10 numeric characters only" maxlength="10">
                </div>
                <!--End form-group-->
                <div class="form-group">
                    <label for="city">City</label>
                    <select name="city" id="city" class="form-control demo-default" required>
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
                </div>
                <div class="form-inline">
                    <input type="checkbox" name="term" value="true" required style="margin-left:10px;">
                    <span style="margin-left:10px;"><b>I am agree to donate my blood and show my Name, Contact Nos. and
                            E-Mail in Blood donors List</b></span>
                </div>
                <!--End form-group-->

                <div class="form-group">
                    <button id="submit" name="submit" type="submit" class="btn btn-lg btn-danger center-aligned"
                        style="margin-top: 20px;">Sign Up</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
  //include footer file
  include ('include/footer.php');
?>