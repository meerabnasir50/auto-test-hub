<?php 
require 'includes/head.php'; 
//Error Array
if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}

$challengeQuestion = $challengeTitle = $challengeInstruction = $challengeStatus = $challengeUpdatedDate = $challengeID = ""; 

if (isset($_GET['challengeID'])) {
    $challengeID = $_GET['challengeID'];
    $sql = "SELECT * FROM `tbl_challenges` WHERE `challenge_id` = '$challengeID'";
    $result = mysqli_query($con,$sql);
    if($result){
        if(mysqli_num_rows($result) == 1){
            if ($row = mysqli_fetch_array($result)) {
                $challengeTitle = $row['challenge_title'];
                $challengeQuestion = $row['challenge_question'];
                $challengeInstruction = $row['challenge_instructions'];
                $challengeStatus = $row['challenge_status'];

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


if(isset($_POST['updateChallengeBtn'])){
    if(empty($_POST['challengeTitle'])){
        array_push($_SESSION['errors'], "Challenge Title is Required");
    }else{
        $challengeTitle = mysqli_real_escape_string($con,$_POST['challengeTitle']);
        if (checkChallengeTitleExist($challengeTitle,$challengeID)>0) {
            array_push($_SESSION['errors'],"Challenge Already Exist.");
        }
    }

    if(empty($_POST['challengeQuestion'])){
        array_push($_SESSION['errors'], "Challenge Question is Required");
    }else{
        $challengeQuestion = mysqli_real_escape_string($con,$_POST['challengeQuestion']);
    }

    if(empty($_POST['challengeInstruction'])){
        array_push($_SESSION['errors'], "Challenge Instruction is Required");
    }else{
        $challengeInstruction = mysqli_real_escape_string($con,$_POST['challengeInstruction']);
    }       

    if(empty($_POST['challengeStatus'])){
        array_push($_SESSION['errors'], "Challenge Status is Required");
    }else{
        $challengeStatus = mysqli_real_escape_string($con,$_POST['challengeStatus']);
    }
    if(isset($_SESSION['errors']) && count($_SESSION['errors']) == 0){
        $challengeUpdatedDate = date("Y-m-d h:i:s");
        $sql = "UPDATE `tbl_challenges` SET `challenge_title` = '$challengeTitle',`challenge_question` = '$challengeQuestion',`challenge_instructions` = '$challengeInstruction',`challenge_status` = '$challengeStatus',`challenge_updatedDate` = '$challengeUpdatedDate' WHERE `challenge_id` = '$challengeID'";
        $result = mysqli_query($con,$sql);
        if ($result) {
            $_SESSION['successMessage'] = "Challenge Updated Successfully";
            header("location:challengesList.php");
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

        .title-details,.status-details{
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
    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">Update Challenge</h2>

        <div class="box">
            <form action="editChallenge.php?challengeID=<?php echo $challengeID; ?>" method="POST"> 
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
                    <span class="box-heading">Title</span>
                    <div class="title-details-container mt-10">
                        <input type="text" class="title-details" placeholder="Add title" name="challengeTitle" value="<?php echo $challengeTitle; ?>" required />
                    </div>
                </div>
                <span class="box-heading">Add Challenge</span>
                <div class="challenge-details-container  mt-10 mb-20">
                    <textarea class="challenge-details " name="challengeQuestion" placeholder="Add question"><?php echo $challengeQuestion; ?></textarea>
                </div>

                <div class="challenge-instructions-box mb-20">
                    <span class="box-heading">Related Guidelines</span>
                    <div class="  mt-10">
                        <textarea id="instructionsTextarea instructions-container" class="instructions-text" name="challengeInstruction" placeholder="Add instructions"><?php echo $challengeInstruction; ?></textarea>
                        
                    </div>
                </div>

                <div class="challenge-instructions-box mb-20">
                    <span class="box-heading">Status</span>
                    <div class="  mt-10">
                       <select class="status-details" name="challengeStatus" id="challengeStatus">
                           <option value="">Select Status</option>
                           <option <?php if ($challengeStatus === "A") {echo "selected";} ?> value="A">Active</option>
                           <option <?php if ($challengeStatus === "B") {echo "selected";} ?> value="B">Blocked</option>

                       </select>
                        
                    </div>
                </div>
                <button class="add-button" type="submit" name="updateChallengeBtn">Submit</button>
                        
            </form>
            
        </div>

        
    </div>

    <script>
        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/classic/ckeditor.js"></script>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) { 
        ClassicEditor
            .create(document.querySelector('.instructions-text'), {
                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        '|',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'undo',
                        'redo'
                    ]
                },
                language: 'en',
                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'imageStyle:inline',
                        'imageStyle:block',
                        'imageStyle:side'
                    ]
                },
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                },
                fontSize: {
                    options: [12], // Set font size to 12px
                    supportAllValues: true
                },
                fontFamily: {
                    options: ['default', 'Poppins, sans-serif', 'Arial, sans-serif', 'Georgia, serif', 'Tahoma, sans-serif', 'Verdana, sans-serif']
                },
                licenseKey: '',
            })
            .then(editor => {
                editor.ui.getEditableElement().parentElement.insertBefore(editor.ui.view.toolbar.element, editor.ui.getEditableElement());
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
            });
    });
    </script>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) { 
        ClassicEditor
            .create(document.querySelector('.challenge-details'), {
                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        '|',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'undo',
                        'redo'
                    ]
                },
                language: 'en',
                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'imageStyle:inline',
                        'imageStyle:block',
                        'imageStyle:side'
                    ]
                },
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                },
                fontSize: {
                    options: [12], // Set font size to 12px
                    supportAllValues: true
                },
                fontFamily: {
                    options: ['default', 'Poppins, sans-serif', 'Arial, sans-serif', 'Georgia, serif', 'Tahoma, sans-serif', 'Verdana, sans-serif']
                },
                licenseKey: '',
            })
            .then(editor => {
                editor.ui.getEditableElement().parentElement.insertBefore(editor.ui.view.toolbar.element, editor.ui.getEditableElement());
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
            });
    });
    </script>

</body>
</html>
