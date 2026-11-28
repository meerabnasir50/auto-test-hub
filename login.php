<?php require 'includes/connection.php'; ?>
<?php require 'includes/functions.php'; ?>

<?php if (isUserLogin() === true) {
    header("location:index.php");
    exit();
} 



//Error Array
if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}

//declare variable
$email = $password = "";
/*check login btn is pressed or not.*/
if(isset($_POST['loginBtn'])){
    if(empty($_POST['email'])){
        array_push($_SESSION['errors'], "Email is Required");
    }else{
        $email = mysqli_real_escape_string($con,$_POST['email']);
    }

    if(empty($_POST['password'])){
        array_push($_SESSION['errors'], "Password is Required");
    }else{
        $password = mysqli_real_escape_string($con,$_POST['password']); 
        $password = md5($password);
    }

    if(isset($_SESSION['errors']) && count($_SESSION['errors']) == 0){

        $sql = "SELECT * FROM `tbl_users` WHERE `user_email` = '$email' AND `user_password` = '$password' AND `user_type` = 'U'";
        $result = mysqli_query($con,$sql);
        if($result){
            if(mysqli_num_rows($result) == 1){
                if($row = mysqli_fetch_array($result)){
                    if($row['user_status'] == "A"){
                        $_SESSION['userID'] = $row['user_id'];
                        $_SESSION['userName'] = $row['user_name'];
                        $_SESSION['userEmail'] = $row['user_email'];
                        $_SESSION['userType'] = $row['user_type'];

                        header("location:index.php");
                        exit();

                    }else if($row['user_status'] == "B"){
                        array_push($_SESSION['errors'],'Your Account Has been blocked');
                    }
                }

            }else{
                array_push($_SESSION['errors'],'Email or Password is ivalid, Please enter vaild Email and Password');
            }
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
        input[type="email"],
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
        }

        /* Style for AutoTestHub link */
        .title a {
            color: rgb(0, 0, 0);
            font-weight: bold;
            text-decoration: none;
        }
        .alert-danger{
            background: red;
            color: white;
            padding: 5px;
            margin: 5px;
            text-align: center;
        }

        .alert-success{
            background: green;
            color: white;
            padding: 5px;
            margin: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="title"><a href="index.html">AutoTestHub</a></div>
        <form method="post" action="login.php">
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

              <?php
              if (isset($_SESSION['successMessage'])) {
                  ?>
                  <div class="alert alert-success p-2">
                    <?php echo $_SESSION['successMessage']; ?>
                  </div>
                  <?php
                  unset($_SESSION['successMessage']);
              }
              ?>
            <!-- Change the action to the route where your Flask login logic will be -->
            <label for="uname"><b>Email</b></label>
            <input type="email" placeholder="Enter Email" name="email" id="email" required>
    
            <label for="psw"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" required>
    
            <button class="btn" type="submit" name="loginBtn">Login</button>
        </form>
<!-- 
        <a href="https://accounts.google.com/signup/v2/webcreateaccount?flowName=GlifWebSignIn&flowEntry=SignUp" class="google-btn">
            <div class="google-icon">
                <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Icon">
                <span>Login with Google</span>
            </div>
        </a> -->

        <div class="footer">
            <!--<p>Forgot your password? <a href="forgotpassword.php">Reset</a></p>-->
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
        </div>
    </div>

    <script>
        function login() {
            var usernameOrEmail = document.getElementById("uname").value;
            var password = document.getElementById("psw").value;

            // Your code here to validate the user inputs and perform login.
            alert("Login successful.");
        }
    </script>

</body>
</html>
