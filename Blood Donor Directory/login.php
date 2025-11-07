<?php 
// session_start();
	//include header file
	include ('include/header.php');

if (isset($_POST['SignIn'])) {
		
	include './include/_db.php';
	$Login_email_phone = $_POST['email_phone'];
    $Login_pass =$_POST['password'];

    // Check Form is not empty
    if (empty(trim($Login_email_phone)) || empty(trim($Login_pass))){
		header ("Location: /donatetheblood/login.php?empty=true");
    } else{
		$sql = "SELECT * FROM `donors` WHERE `D_email` LIKE '$Login_email_phone' OR `D_phone` LIKE '$Login_email_phone';";
		$result = mysqli_query($conn, $sql);
		$numRows = mysqli_num_rows($result);
		if($numRows==1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($Login_pass, $row['D_password'])){
            $_SESSION['User_Login'] = true;
            $_SESSION['useremail'] = $row['D_email'];
            $_SESSION['id'] = $row['D_id'];
            $_SESSION['username'] = $row['D_name'];
            $_SESSION['save_life_'] = $row['savelife'];
			header ("Location: /donatetheblood/login.php?login=true");
			exit();
        } 
        else{
		header ("Location: /donatetheblood/login.php?pass=true");
            exit();
        }
    }
	header ("Location: /donatetheblood/login.php?email-pass=true");
    exit();
    }
}
?>


<style>
.size {
    min-height: 0px;
    padding: 60px 0 60px 0;

}

h1 {
    color: white;
}

.form-group {
    text-align: left;
}

h3 {
    color: #e74c3c;
    text-align: center;
}

.red-bar {
    width: 25%;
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
</style>
<div class="container-fluid red-background size">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1 class="text-center">Sign In</h1>
            <hr class="white-bar">
        </div>
    </div>
</div>
<div class="container size">
    <div class="row">
        <div class="col-md-6 offset-md-3 form-container">
            
            <h3>Sign In</h3>
            <hr class="red-bar">

            <?php 
				include './include/alert.php';

                if(isset($_GET['pass'])) echo $mpasserr;
                if(isset($_GET['email-pass'])) echo $mEmail_noError;
                if(isset($_GET['login'])) echo $mloginsucces;
                if(isset($_GET['empty'])) echo $emptyForm; 
            ?>

            <form class="form-group" action="" method="post">
                <div class="form-group">
                    <label for="email">Email/Phone no.</label>
                    <input type="text" name="email_phone" class="form-control" placeholder="Email Or Phone" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" placeholder="Password" required class="form-control">
                </div>
                <div class="form-group">
                    <button class="btn btn-danger btn-lg center-aligned" type="submit" name="SignIn">SignIn</button>
                </div>

                
            </form>


        </div>
    </div>
</div>
<?php include 'include/footer.php' ?>