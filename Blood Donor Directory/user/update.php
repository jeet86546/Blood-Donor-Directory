<?php 
	
	include 'include/header.php';

    include '../include/_db.php';


    if(isset($_SESSION['id']) && !empty($_SESSION['id'])) {
        $id = $_SESSION['id'];
        $sql = "SELECT * FROM `donors` where `D_id` = $id;";
        
        $result = mysqli_query($conn, $sql);
        
		$row = mysqli_fetch_assoc($result);

        // password change
        if(isset($_POST['update_pass'])){
            $currentpassword = $_POST['old_password'];
            if(password_verify($currentpassword, $row['D_password'])){
                if(($_POST['new_password'] == $_POST['c_password'])){
                    $Donor_pass = $_POST['new_password'];
                    $hash = password_hash($Donor_pass,PASSWORD_DEFAULT);
                    echo $hash;
                    $sql = "UPDATE `donors` SET `D_password` = '$hash' where $id";
                    $result = mysqli_query($conn, $sql);
                    echo "update pawword";
                    // header("Location: /donatetheblood/donate.php?succes=true");
                    exit();
                }else{
                    echo "password wronmg";  
                }
            }else{
                echo "password wronmg";  
            }
        }


        if(isset($_POST['delete_account'])){
            $account_password = $_POST['account_password'];
            echo $account_password;
            if(password_verify($account_password, $row['D_password'])){
                // $show_alert2 =  '<div class="alert alert-danger alert-dismissable" style="font-size: 18px;">
                // <strong>Warning!</strong> Are you sure you want a Delete Your Account
                // <form action="" method="post">
    
                //     <div class="buttons" style="padding: 20px 10px">
                //         <input type="text" value="'.$_SESSION['id'].'" hidden="true" name="deleteuserId" />
                //         <button class="btn btn-primary" id="yes" " type="submit">
                //             Yes
                //         </button>
                //         <button class="btn btn-info" id="no" name="no">No</button>
                //     </div>
                // </form>
                // </div>';
                $sql = "DELETE FROM `donors` WHERE `D_id` = $id;";
                $result = mysqli_query($conn, $sql);
                header("Location: /donatetheblood/user/logout.php?succes=true");
                    echo "Delete Your Accountsadddddddddddddddddddddddddddddddddddddddddddd ";  

            }
            
            // if(isset($_POST['deleteuserId'])){
            //     $userId = $_POST['deleteuserId'];
                
            // }
            else{
                echo "password wronmg sadddddddddddddddddddddddddddddddddddddi baqWIUDBIUAFDUIEAWSQbifcdeasqui ci";  
            }
            
        }
        // update data 
        if (isset($_POST['update_submit'])) {
            $Donor_name = mysqli_real_escape_string($conn,$_POST['name']);
	        $Donor_email = mysqli_real_escape_string($conn,$_POST['email']);
	        $Donor_contact_no =  mysqli_real_escape_string($conn,$_POST['contact_no']);
            $Donor_gender =  mysqli_real_escape_string($conn,$_POST['gender']);
	        $Donor_blood_group =  mysqli_real_escape_string($conn,$_POST['blood_group']);
	        $Donor_dob =  mysqli_real_escape_string($conn,$_POST['dob']);
	        $Donor_city =  mysqli_real_escape_string($conn,$_POST['city']);
            $sql = "UPDATE `donors` SET `D_name` = '$Donor_name',`D_email` = '$Donor_email',`D_phone` = '$Donor_contact_no',`D_blood_group` = '$Donor_blood_group', `D_city` = '$Donor_city',`D_dob` = '$Donor_dob', `D_gender` = '$Donor_gender' where `D_id` = $id;";
            $result = mysqli_query($conn, $sql);
            header ("Location: /donatetheblood/user/update.php?update=true");
        }
    
    }else{
        header ("Location: /donatetheblood/index.php");
    }
        

    
?>




<style>
.form-group {
    text-align: left;
}

.form-container {

    padding: 20px 10px 20px 30px;

}
</style>
<?php
// include 'include/sidebar.php';
?>
<div class="container" style="padding: 60px 0;">
    <div class="row">

        <div class=" card col-md-6 offset-md-3">
            <div class="panel panel-default" style="padding: 20px;">

                <!-- Error Messages -->

                <?php if(isset($show_alert2))echo $show_alert2; ?>

                <form class="form-group" action="" method="post">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" name="name" value="<?php echo $row['D_name']; ?>" id="fullname"
                            placeholder="Full Name" required class="form-control">
                        <!-- pattern="[A-Za-z/\s]+"
                        title="Only lower and upper case and space" -->
                    </div>
                    <!--full name-->
                    <div class="form-group">
                        <label for="name">Blood Group</label><br>
                        <select class="form-control demo-default" id="blood_group" name="blood_group" required>
                            <option value="">---Select Your Blood Group---</option>
                            <?php 
                            echo '<option value="'.$row['D_blood_group']. '" selected="">' . $row['D_blood_group'] . '</option>';
                        ?>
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
                            style="margin-left:10px; margin-right:10px;" <?php 
                          if($row['D_gender'] == "Male"){
                            echo "checked";
                          }
                        ?>>
                        Fe-male<input type="radio" name="gender" id="gender" value="Female" style="margin-left:10px;" <?php 
                    if($row['D_gender']  == "Female"){
                            echo "checked";
                          }?>>
                    </div>
                    <!--gender-->

                    <div class="form-group">
                        <label for="name">Date of Birth &nbsp;&nbsp;&nbsp;</label><br>
                        <input type="date" name="dob" id="" value="<?php echo $row['D_dob']; ?>" class="form-control">

                    </div>
                    <!--End form-group-->
                    <div class="form-group">
                        <label for="fullname">Email</label>
                        <input type="text" name="email" id="email" value="<?php echo $row['D_email']; ?>"
                            placeholder="Email" class="form-control">
                        <!-- pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" title="Please write correct email" -->

                    </div>
                    <div class="form-group">
                        <label for="contact_no">Contact No</label>
                        <input type="text" name="contact_no" value="<?php echo $row['D_phone']; ?>"
                            placeholder="03********" class="form-control" required">
                        <!-- pattern="^\d{11}$" title="11 numeric characters only" maxlength="11 -->
                    </div>
                    <!--End form-group-->
                    <div class="form-group">
                        <label for="city">City</label>
                        <select name="city" id="city" class="form-control demo-default" required>
                            <option value="">-- Select --</option>
                            <?php 
                            echo '<option value="' . $row['D_city']. '" selected="">' . $row['D_city'] . '</option>';
                        ?>
                            <option value="Gujarat">Gujarat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button id="submit" name="update_submit" type="submit"
                            class="btn btn-lg btn-danger center-aligned" style="margin-top: 20px;">Update
                            Profile</button>
                    </div>
                </form>
            </div>
        </div>
        
        
        



        <div class="card col-md-6 offset-md-3">
            <div class="panel panel-default" style="padding: 20px;">
                <!-- Messages -->
                <form action="" method="post" class="form-group form-container">
                    <div class="form-group">
                        <label for="oldpassword">Current Password</label>
                        <input type="password" required name="old_password" placeholder="Current Password"
                            class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="newpassword">New Password</label>
                        <input type="password" required name="new_password" placeholder="New Password"
                            class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="c_password">Confirm Password</label>
                        <input type="password" required name="c_password" placeholder="Confirm Password"
                            class="form-control">
                    </div>
                    <div class="form-group">
                        <button class="btn btn-lg btn-danger center-aligned" type="submit" name="update_pass">Update
                            Password</button>
                    </div>
                </form>
            </div>
        </div>







        <div class="card col-md-6 offset-md-3">

            <!-- Display Message -->

            <div class="panel panel-default" style="padding: 20px;">
                <form action="" method="post" class="form-group form-container">

                    <div class="form-group">
                        <label for="oldpassword">Password</label>
                        <input type="password" required name="account_password" placeholder="Current Password"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <button class="btn btn-lg btn-danger center-aligned" type="submit" name="delete_account">Delete
                            Account</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php
include 'include/footer.php'; 
 ?>