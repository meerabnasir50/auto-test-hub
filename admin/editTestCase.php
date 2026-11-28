<?php require 'includes/head.php'; 
//Error Array
if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}

$challengeQuestion = $challengeTitle = $challengeInstruction = $challengeStatus = $challengeUpdatedDate = $challengeID = ""; 
$noOfInputs = 1;
if (isset($_GET['challengeID'])) {
    $challengeID = $_GET['challengeID'];
    $sql = "SELECT * FROM `tbl_challenges` WHERE `challenge_id` = '$challengeID'";
    $result = mysqli_query($con,$sql);
    if($result){
        if(mysqli_num_rows($result) == 1){
            if ($row = mysqli_fetch_array($result)) {
                $challengeTitle = $row['challenge_title'];
                
            }
        }else{
            $_SESSION['errorMessage'] = "Access Denied...!";
            header("location:challengesList.php");
            exit();
        }
    }
}else{
    $_SESSION['errorMessage'] = "Access Denied...!";
    header("location:challengesList.php");
    exit();
}

$testCaseID = "";
$inputs = $expected_input = $expected_result = $status = $inputArray = "";
if(isset($_GET['testCaseID'])){
    $testCaseID = $_GET['testCaseID'];
    $sql = "SELECT * FROM `tbl_test_cases` WHERE `test_case_id` = '$testCaseID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if (mysqli_num_rows($result) == 1 ) {

            if ($row = mysqli_fetch_array($result)) {
               
                $inputs = $row['test_case_input'];
                $expected_input = $row['test_case_output'];
                $inputArray = explode(",",$inputs);
                $expected_result = $row['test_case_result'];
                $status = $row['test_case_status'];

            }else{
                $_SESSION['errorMessage'] = "Access Denied...!";
                header("location:challengesTestCaseList.php?challengeID=".$challengeID);
                exit();
            }
        }else{
            $_SESSION['errorMessage'] = "Access Denied...!";
            header("location:challengesTestCaseList.php?challengeID=".$challengeID);
            exit();
        }
    }else{
        $_SESSION['errorMessage'] = "Access Denied...!";
        header("location:challengesTestCaseList.php?challengeID=".$challengeID);
        exit();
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

        .table-container {
            padding: 20px;
            margin-left: 250px;
            margin-top: 10px; /* Updated */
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

        .btn-info{
            background-color: skyblue;
            color: black;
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
            padding-bottom: 50px;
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

        .no_inputs{
            width: 85%; 
            display: block;
            height: 30px;
            border-color: #ccced1 !important;
            float: left;
            margin-right: 10px;
        }

        .inputs,.inputs2,.inputs3{
            width: 15%; 
            display: block;
            height: 30px;
            border-color: #ccced1 !important;
            float: left;
            margin-right: 10px;
        }
        .mb-20{
            margin-bottom: 20px;
        }
        .mb-60{
            margin-bottom: 60px;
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
        .form-row{
            margin-bottom: 20px;
            clear: both;
        }
    </style>

    <?php  


    if(isset($_POST['save'])){
        $length = count($inputArray); 


        $inputs = "";

        for ($i=1; $i <= $length ; $i++) { 

            $name = "input_".$i;
            if($i == $length){
                $inputs .= trim($_POST[$name]);    
            }else{
                $inputs .= trim($_POST[$name]).",";
            }
             
            
        }
        $expected_input = $_POST['expected_input'];
        $expected_result = $_POST['expected_result'];
        $status = $_POST['status'];

        $updatedDate = date("Y-m-d h:i:s");

        $sql = "UPDATE `tbl_test_cases` SET `test_case_input` = '$inputs',`test_case_output` = '$expected_input',`test_case_result` = '$expected_result',`test_case_status` = '$status',`test_case_updatedDate` = '$updatedDate' WHERE `test_case_id` = '$testCaseID'";
        $result = mysqli_query($con,$sql);
        if ($result) {
            $_SESSION['successMessage'] = "Test Case Updated Successfully";
            header("location:challengesTestCaseList.php?challengeID=".$challengeID);
            exit();
        }
    }

    ?>

    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">Update Test Cases of <?php echo $challengeTitle; ?></h2>


        <div class="box">
            
            <form action="" method="POST" class="content" id="form-container" > 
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
                <div class="title-box mb-60">
                    <span class="box-heading">Test Case Details</span>
                    <div class="no_inputs-container mt-10">

                        <div class="form-row">
                            <?php 
                                $length = count($inputArray); 
                                for ($i=0; $i < $length ; $i++) {
                                    $index = $i+1;
                                    ?>
                                    <input type="text" class="inputs" id="input_<?php echo $index; ?>" name="input_<?php echo $index; ?>" required="" value="<?php echo $inputArray[$i]; ?>" placeholder="Input <?php echo $index; ?>">

                                    <?php
                                }


                            ?>
                            <input type="text" required="" placeholder="Expected Output" class="inputs2" id="expected_input" name="expected_input" value="<?php echo $expected_input; ?>">
                            <select class="inputs3" id="expected_result" name="expected_result" required="">
                                <option <?php if($expected_result == "T"){echo "selected";} ?> value="T">True</option>
                                <option <?php if($expected_result == "F"){echo "selected";} ?> value="F">False</option>
                            </select>

                            <select class="inputs3" id="status" name="status" required="">
                                <option <?php if($status == "A"){echo "selected";} ?> value="A">Active</option>
                                <option <?php if($status == "B"){echo "selected";} ?> value="B">Block</option>
                            </select>
                            <input name="save" type="submit" class="btn-success">
                        </div>

                    </div>
                </div>
                
                
            
                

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
