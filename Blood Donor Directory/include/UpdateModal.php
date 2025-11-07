<?php 
include '_db.php';
if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
  $id = $_SESSION['userid'];
  $sql = "SELECT * FROM `donors` where `user_id` = $id;";
    $result = mysqli_query($conn, $sql);
		$row = mysqli_fetch_assoc($result);
}
?>

<style>
.btn-primary {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-primary:hover {
    background-color: #c82333;
    border-color: #c82333;
}

.btn-primary:focus,
.btn-primary.focus {
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.5);
}
</style>

<div class="modal fade" id="updateProfileModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel"
    aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="updateModalLabel">Update Profile</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/donatetheblood/include/_handleUpdate.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="updateName" class="text-dark">Name</label>
                        <input type="text" class="form-control" value="<?php echo $row['D_name']; ?>" id="updateName"
                            name="updateName" placeholder="Enter name" required pattern="[A-Za-z/\s]+"
                            title="Only lower and upper case and space"/>
                    </div>
                    <div class="form-group">
                        <label for="updateBlood" class="text-dark">Blood Group</label><br />
                        <select class="form-control demo-default" required id="updateBlood" name="updateBlood" required>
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
                    <div class="text-dark"class="form-group">
                        <label for="gender" class="text-dark">Gender</label><br>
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
                    <br>
                    <div class="form-group">
                        <label for="updateDob" class="text-dark">Date of Birth &nbsp;&nbsp;&nbsp;</label><br>
                        <input type="date" class="form-control" name="updateDob" id="updateDob" value="<?php echo $row['D_dob']; ?>"
                            class="form-control" max="2005-01-01">
                    </div>
                    
                    <div class="form-group">
                        <label for="updatePhone" class="text-dark">Phone</label>
                        <input type="text" class="form-control" value="<?php echo $row['D_phone']; ?>" id="updatePhone"
                            name="updatePhone" placeholder="Enter phone number" required pattern="^\d{10}$"
                            title="10 numeric characters only" maxlength="10"/>
                    </div>

                    <div class="form-group">
                        <label for="updateCity">City</label>
                        <select name="updateCity" id="updateCity" class="form-control demo-default" required>
                            <?php 
                            echo '<option value="' . $row['D_city']. '" selected="">' . $row['D_city'] . '</option>';
                        ?>
                            <option value="Gujarat">Gujarat</option>
                        </select>
                    </div>

                    <button type="submit" name="update_submit" class="btn btn-primary btn-block mt-4">
                        Update Profile
                    </button>
                </div>
            </form>
            <div class="modal-footer">
                <p class="text-dark">
                    Not ready to update yet?
                    <a href="#" data-dismiss="modal" class="text-primary">Cancel</a>
                </p>
            </div>
        </div>
    </div>
</div>