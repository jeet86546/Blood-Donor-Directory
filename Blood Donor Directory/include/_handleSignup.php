<?php 
$signup = false;
session_start();
if (isset($_POST['Sign_up'])) {
    include '_db.php';
    $user_email = $_POST["signupEmail"];
    $user_phone = $_POST["signupPhone"];
    $user_pass = $_POST["signuppassword"];
    $user_name = $_POST["signupName"];
    $user_cpass = $_POST["signupcpassword"];


    // Check Form is not empty
    if (empty(trim($user_email)) || empty(trim($user_pass))|| empty(trim($user_name)) || empty(trim($user_phone)) || empty(trim($user_cpass))) {
        $_SESSION['alert_error'] = 'Please fill in all the required fields.';
        header("Location: /donatetheblood/index.php?empty=true");
        exit();
    } else {
        // Check email exits
        
        $exitsql = mysqli_query($conn, "SELECT * FROM `users` where `U_email` = '$user_email';");
        $numrow = mysqli_num_rows($exitsql);
        if ($numrow > 0) {
            $_SESSION['alert_error'] = 'Sorry, this email is already registered.';
        header("Location: /donatetheblood/index.php?exist=true");
        exit();
        } else {
            if(($_POST['signuppassword'] == $_POST['signupcpassword'])){
                $hash = password_hash($user_pass,PASSWORD_DEFAULT);
                $sql = "INSERT INTO `users` (`U_name`,`U_email`, `U_phone`,`U_password`, `U_timestamp`) VALUES ('$user_name','$user_email','$user_phone', '$hash', current_timestamp());";
                $result = mysqli_query($conn, $sql);
                $signup = true;
                $_SESSION['alert_success']= 'Your account has been created. You can now login with your credentials';
                header("Location: /donatetheblood/index.php?signupsuccess=true");
                exit();
            }
            else{
                $_SESSION['alert_error'] = 'Passwords do not match.';
                header("Location: /donatetheblood/index.php?passnotmatch=true");
                exit();
            }
        }
        
    }
}
?>