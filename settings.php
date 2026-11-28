<?php require 'includes/head.php'; ?>
<?php 
 if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}
if (isUserLogin() === false) {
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
    /* Add Poppins font */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

    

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

    

    .profile-form {
      margin: 20px auto;
      padding: 20px;
      border: 2px solid black;
      border-radius: 5px;
      max-width: 600px;
      width: 80%;
      text-align: center;
      position: relative;
      top: 85px;
    }

    .profile-form input[type="text"],
    .profile-form input[type="password"] {
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
    }

    .update-button {
      background-color: #333;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }

    .update-button:hover {
      background-color: #666;
    }

    .profile-form label {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 5px;
      text-align: left;
    }

    .edit-icon {
      margin-left: 10px;
      cursor: pointer;
    }
  </style>
  <!-- Header -->
  <?php require 'includes/header.php'; ?>

  <!-- Profile Form -->
  <div class="profile-form">
    <h2>My Profile</h2>
    <form action="settings.php" method="post" id="editProfileForm">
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
      <label for="name">
        Name
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil edit-icon" viewBox="0 0 16 16">
          <path d="M10.293 1.293a1 1 0 0 1 1.414 0l2 2a1 1 0 0 1 0 1.414l-9 9a1 1 0 0 1-.39.242l-3 1a1 1 0 0 1-1.22-1.22l1-3a1 1 0 0 1 .242-.39l9-9zM11 2l1 1-9 9-1-1 9-9zM3 12l-1-1 1-3 2 2-1 1-2-2 1-1 1 1z" />
        </svg>
      </label>
      <input type="text" id="name" name="userName" placeholder="Name" value="<?php echo $userName; ?>" required><br>

      <label for="email">
        Email
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil edit-icon" viewBox="0 0 16 16">
          <path d="M10.293 1.293a1 1 0 0 1 1.414 0l2 2a1 1 0 0 1 0 1.414l-9 9a1 1 0 0 1-.39.242l-3 1a1 1 0 0 1-1.22-1.22l1-3a1 1 0 0 1 .242-.39l9-9zM11 2l1 1-9 9-1-1 9-9zM3 12l-1-1 1-3 2 2-1 1-2-2 1-1 1 1z" />
        </svg>
      </label>
      <input type="text" id="email" name="userEmail" placeholder="Email" value="<?php echo $userEmail; ?>" required><br>

      <!-- <label for="password">
        Password
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil edit-icon" viewBox="0 0 16 16">
          <path d="M10.293 1.293a1 1 0 0 1 1.414 0l2 2a1 1 0 0 1 0 1.414l-9 9a1 1 0 0 1-.39.242l-3 1a1 1 0 0 1-1.22-1.22l1-3a1 1 0 0 1 .242-.39l9-9zM11 2l1 1-9 9-1-1 9-9zM3 12l-1-1 1-3 2 2-1 1-2-2 1-1 1 1z" />
        </svg>
      </label>
      <input type="text" id="password" placeholder="Password" value="sidra000" required><br> -->
<!-- onclick="updateProfile()" -->
      <button type="submit" name="updatePrfile" class="update-button" >Update</button>
    </form>
  </div>
  <br><br><br>
  <?php require "includes/footer.php"; ?>
  <!-- JavaScript for Dropdown Toggle -->
  <!-- <script>
    function toggleDropdown() {
      var dropdownContent = document.getElementById("dropdown-content");
      dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
    }
    function updateProfile() {
      var name = document.getElementById('name').value;
      var email = document.getElementById('email').value;
      var password = document.getElementById('password').value;

      // Perform update action here
      alert('Profile updated successfully!');
    }
  </script> -->
</body>

</html>
