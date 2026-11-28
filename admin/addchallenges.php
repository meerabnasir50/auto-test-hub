<?php 
require 'includes/head.php'; 
//Error Array
if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}

$challengeQuestion = $challengeTitle = $challengeInstruction = $challengeStatus = $challengeCreatedDate = ""; 

if(isset($_POST['addNewChallengeBtn'])){
    if(empty($_POST['challengeTitle'])){
        array_push($_SESSION['errors'], "Challenge Title is Required");
    }else{
        $challengeTitle = mysqli_real_escape_string($con,$_POST['challengeTitle']);
        if (checkChallengeTitleExist($challengeTitle)>0) {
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

    if(isset($_SESSION['errors']) && count($_SESSION['errors']) == 0){
        $challengeStatus = "A";
        $challengeCreatedDate = date("Y-m-d h:i:s");

        $sql = "INSERT INTO `tbl_challenges` (`challenge_title`,`challenge_question`,`challenge_instructions`,`challenge_status`,`challenge_createdDate`) VALUES ('$challengeTitle','$challengeQuestion','$challengeInstruction','$challengeStatus','$challengeCreatedDate')";
        $result = mysqli_query($con,$sql);
        if ($result) {
            $challengeID = mysqli_insert_id($con);
            $_SESSION['successMessage'] = "Challenge Added Successfully";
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
    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">Add New Challenge</h2>

        <div class="box">
            <form action="" method="POST"> 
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
                        <!-- onclick="submitInstructions()" -->
                        <!-- <button class="add-button add-test-cases-button" onclick="redirectToTestCases()">Add Test Cases</button> -->
                    </div>
                </div>
                <button class="add-button" type="submit" name="addNewChallengeBtn">Submit</button>
                        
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
