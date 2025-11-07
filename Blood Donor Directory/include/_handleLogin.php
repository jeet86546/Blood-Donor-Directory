<?php
    session_start();
if (isset($_POST['login'])) {

    include '_db.php';
    $email = $_POST['loginEmail'];
    $pass = $_POST['loginpassword'];

    $sql = "Select * from `users` where `U_email` = '$email'";
    $result = mysqli_query($conn, $sql);
    $numRows = mysqli_num_rows($result);
    if($numRows==1){        
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass, $row['U_password'])){
            $_SESSION['userlogin'] = true;
            $_SESSION['userid'] = $row['U_id'];
            $_SESSION['user_email'] = $row['U_email'];
            $_SESSION['user_name_'] = $row['U_name'];
            $_SESSION['donated_form'] =  $row['U_donated'];
            echo "logged in". $email;
            
            $_SESSION['alert_success'] = 'You have successfully logged in';
            header("Location: /donatetheblood/index.php?login=true");
            exit();
        } 
        else{
            
            $_SESSION['alert_error'] = 'Your password is incorrect. please try again.';
            header("Location: /donatetheblood/index.php?pass=true");
            exit();
        }
    }else{
        $_SESSION['alert_error'] = 'Your Email are incorrect. please try again.';
        header("Location: /donatetheblood/index.php?email=true");
        exit();
    }

}

?>