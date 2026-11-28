<?php 
    require "includes/connection.php";
    require "includes/functions.php";
 
 if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}
if (isUserLogin() === true) {
    header("location:index.php");
    exit();
} 
$userName =  $userEmail =  $userStatus = $userType = $userPassword = $userConfirmPassword = "";

if (isset($_POST['registerUser'])) {

  
    if (empty($_POST['userName'])) {
      array_push($_SESSION['errors'], "User Name is required");
    }else{
      $userName = mysqli_real_escape_string($con,$_POST['userName']);
      
    }

    if (empty($_POST['userEmail'])) {
      array_push($_SESSION['errors'], "User Email is required");
    }else{
      $userEmail = mysqli_real_escape_string($con,$_POST['userEmail']);
      
      if(checkUserEmail($userEmail)>0){
       array_push($_SESSION['errors'], "Email already Exist, Please enter new one."); 
      }
    }

    if (empty($_POST['userPassword'])) {
      array_push($_SESSION['errors'], "User Password is required");
    }else{
      $userPassword = mysqli_real_escape_string($con,$_POST['userPassword']);
      
    }

    if (empty($_POST['userConfirmPassword'])) {
      array_push($_SESSION['errors'], "User Confirm Password is required");
    }else{
      $userConfirmPassword = mysqli_real_escape_string($con,$_POST['userConfirmPassword']);
      
    }

    if ($userPassword != $userConfirmPassword) {
        array_push($_SESSION['errors'], "Password Not Matched");
    }else{
        $userPassword = md5($userPassword);
    }


     

    if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
      $userStatus = "A";
      $userType = "U";
      $userCreatedDate = date("Y-m-d h:i:s");

      $sql = "INSERT INTO `tbl_users` (`user_name`,`user_email`,`user_password`,`user_type`,`user_status`,`user_createdDate`) VALUES ('$userName','$userEmail','$userPassword','$userType','$userStatus','$donnerCreatedDate')";
    
      $result = mysqli_query($con,$sql);
      if ($result) {
            $_SESSION['successMessage'] = "Your Account has been register successfully";

            header("location:login.php");
            exit();
        
      }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Test Hub</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .alert-danger{
            background: red;
            color: white;
            padding: 5px;
            margin: 5px;
            text-align: center;
        }

        .container {
            width: 300px;
            padding: 16px;
            background-color: white;
            margin: 0 auto;
            margin-top: 100px;
            border: 1px solid black;
            border-radius: 4px;
            box-sizing: border-box; /* Ensure padding and border are included in the width */
        }

        input[type="text"],
        input[type="password"] {
            width: calc(100% - 30px); /* Adjust the width to account for padding */
            padding: 10px;
            margin: 5px 0 22px 0;
            border: none;
            border-bottom: 1px solid #ddd; /* Add a bottom border for separation */
            background: #f1f1f1;
            box-sizing: border-box; /* Ensure padding and border are included in the width */
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            background-color: #ddd;
            outline: none;
        }

        .btn {
            background-color: #333;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            cursor: pointer;
            width: 100%;
            opacity: 0.9;
        }

        .btn:hover {
            opacity: 1;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .google-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .google-icon img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
        }

        .title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: black; /* Change text color to black */
            font-weight: bold; /* Make text bold */
            text-decoration: none; /* Remove underline */
            cursor: pointer; /* Add pointer cursor to indicate clickable */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="title" onclick="redirectToIndex()">AutoTestHub</div>
        <form action="signup.php" method="post">
            <?php
              if (isset($_SESSION['errors'])) {
                $errors = $_SESSION['errors'];
                foreach ($errors as  $error) {
                  ?>
                  <div class="alert alert-danger p-2">
                    <?php echo $error; ?>
                  </div>
                  <?php
                }
                unset($_SESSION['errors']);
              }
              ?>
            <label for="uname"><b>Name</b></label>
            <input type="text" placeholder="Enter Username" name="userName" id="uname" value="<?php echo $userName; ?>" required>

            <label for="email"><b>Email</b></label>
            <input type="text" placeholder="Enter Email" name="userEmail" id="email" value="<?php echo $userEmail; ?>" required>

            <label for="psw"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="userPassword" id="psw" required>

            <label for="confirm-psw"><b>Confirm Password</b></label>
            <input type="password" placeholder="Confirm Password" name="userConfirmPassword" id="confirm-psw" required>

            <button class="btn" type="submit" name="registerUser">Sign Up</button>
        </form>
    </div>

    <!-- <a href="https://accounts.google.com/signup/v2/webcreateaccount?flowName=GlifWebSignIn&flowEntry=SignUp" class="google-btn">
        <div class="google-icon">
            <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Icon">
            <span>Sign up with Google</span>
        </div>
    </a> -->

    <div class="footer">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>

    <script>
        function redirectToIndex() {
            window.location.href = "index.php";
        }
    </script>
</body>
</html>
