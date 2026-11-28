<?php require 'includes/head.php'; 
 if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}
if (isAdminLogin() === false) {
    header("location:login.php");
    exit();
} 
$userID = $userName = $userEmail = "";
if (isset($_SESSION['userID'])) {
  $userID = $_SESSION['userID'];
  $sql = "SELECT * FROM `tbl_users` WHERE `user_id` = '$userID'";
  $result = mysqli_query($con,$sql);
  if ($result) {
    if (mysqli_num_rows($result) == 1) {
      if ($row = mysqli_fetch_array($result)) {
        $userName = $row['user_name'];
        $userEmail = $row['user_email'];


      }
    }
  }
}
if (isset($_POST['updatePrfile'])) {
  if (empty($_POST['userName'])) {
      array_push($_SESSION['errors'], "User Name is required");
    }else{
      $userName = mysqli_real_escape_string($con,$_POST['userName']);
      $_SESSION['userName'] = $userName;
    }

    if (empty($_POST['userEmail'])) {
      array_push($_SESSION['errors'], "User Email is required");
    }else{
      $userEmail = mysqli_real_escape_string($con,$_POST['userEmail']);
      
      if(checkUserEmail($userEmail,$userID)>0){
       array_push($_SESSION['errors'], "Email already Exist, Please enter new one."); 
      }else{
        $_SESSION['userEmail'] = $userEmail;
      }

    }
    if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
      $sql = "UPDATE `tbl_users` SET `user_name` = '$userName',`user_email` = '$userEmail' WHERE `user_id` = '$userID'";
      $result = mysqli_query($con,$sql);
      if ($result) {
        $_SESSION['successMessage']  = 'Profile Details Updated Successfully';
        header("location:settings.php");
        exit();
      }
    }
}


?>
       <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative; /* Added */
        }
        .table-container {
            padding: 20px;
            margin-left: 250px;
            margin-top: 10px; /* Updated */
        }

        .navbar {
            background-color: #333;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 20px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
        }

        .navbar-menu-item {
            margin-right: 20px;
            cursor: pointer;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: #333;
            padding: 10px;
            right: 0;
        }

        .dropdown-menu-item a {
            color: white; /* Set the color to white */
            text-decoration: none; /* Remove underline */
            display: block; /* Make the link fill the entire dropdown item */
            padding: 5px; /* Add padding */
        }

        .dropdown-menu-item a:hover {
            background-color: #666; /* Change background color on hover */
        }

        .dropdown-icon {
            font-size: 8px;
            margin-left: 5px;
        }

        .welcome-admin {
            flex-grow: 1;
            text-align: center;
        }

        .sidebar {
            background-color: #333;
            color: white;
            padding: 13px;
            width: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start; /* Changed from 'top center' to 'flex-start' */
            height: 100vh; /* Adjusted height to account for header height */
            margin-top: 42px; /* Added margin-top to push it below the header */
            position: fixed;
            left: 0;
        }


        .sidebar a {
            color: white;
            text-decoration: none;
            margin-bottom: 4px; /* Change this value */
            font-weight: 500;
            font-size: 16px;
            white-space: nowrap;
            margin-top: 30px; /* Add this line */
        }

        .sidebar a:hover {
            color: #999;
        }


        
        .btn-danger{
            background-color: red;
            color: white;
            display: inline-block;
            padding: 5px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
        }
        .btn-success{
            background-color: green;
            color: white;
            display: inline-block;
            padding: 5px;
            border-radius: 10px;
            text-align: center;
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

        .box{
            border: 2px solid black;
            padding: 10px;
        }

        .add-button {
            background-color: green;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            cursor: pointer;
            border: none;
            margin-top: 10px; /* Adjusted margin-top */
        }

        .title-details{
            width: 99%; 
            display: block;
            height: 30px;
            border-color: #ccced1 !important;
        }
        .mb-20{
            margin-bottom: 20px;
        }
        .mt-10{
            margin-top: 10px;
        }

        .add-button:hover {
            background-color: #008000; /* Darker green on hover */
        }

        .add-button {
            font-family: 'Poppins', sans-serif;
            align-self: flex-start;
        }
        .box-heading{
            font-weight: bolder;
        }
    </style>
    <?php  

    
    ?>
    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">Update Profile</h2>


        <div class="box">
            
            <form action="" method="POST" class="content" id="form-container" > 
                
                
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
                <div class="title-box mb-20">
                    <span class="box-heading">User Name</span>
                    <div class="title-details-container mt-10">
                        <input type="text" class="title-details" placeholder="Add User Name" name="userName" value="<?php echo $userName; ?>" required />
                    </div>
                </div>

                <div class="title-box mb-20">
                    <span class="box-heading">User Email</span>
                    <div class="title-details-container mt-10">
                        <input type="email" class="title-details" placeholder="Add User Email" name="userEmail" value="<?php echo $userEmail; ?>" required />
                    </div>
                </div>

                <button class="add-button" type="submit" name="updatePrfile">Submit</button>
                
          </form>
            
        </div>
        
    </div>

    <script>
        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }




  
    </script>

</body>
</html>
