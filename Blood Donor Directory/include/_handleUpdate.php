<?php 
session_start();
if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])) {
    $id = $_SESSION['userid'];
if (isset($_POST['update_submit'])) {
    include '_db.php';
    $Donor_name = mysqli_real_escape_string($conn,$_POST['updateName']);
    $Donor_email = $_SESSION['user_email'];
    $Donor_contact_no =  mysqli_real_escape_string($conn,$_POST['updatePhone']);
    $Donor_gender =  mysqli_real_escape_string($conn,$_POST['gender']);
    $Donor_blood_group =  mysqli_real_escape_string($conn,$_POST['updateBlood']);
    $Donor_dob =  mysqli_real_escape_string($conn,$_POST['updateDob']);
    $Donor_city =  mysqli_real_escape_string($conn,$_POST['updateCity']);
    // nextpage.php?message=Hello%20World
    $sql = "UPDATE `donors` SET `D_name` = '$Donor_name',`D_email` = '$Donor_email',`D_phone` = '$Donor_contact_no',`D_blood_group` = '$Donor_blood_group', `D_city` = '$Donor_city',`D_dob` = '$Donor_dob', `D_gender` = '$Donor_gender' where `user_id` = $id;";
    $result = mysqli_query($conn, $sql);
    $_SESSION['alert_success']= 'Data updated successfully!';
    header ("Location: /donatetheblood/index.php?update=true");
    exit();
}
}else{
    header("Location: /donatetheblood/index.php?invalid=true");
    exit();
}
?>