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

    // if(isset($_POST['save'])){
    //     $totalRows = $_POST['rowno'];
    //     $noOfInput = $_POST['noOfInputs'];
    //     $totaldata = $_POST['rowno'];

    //     $inputs = "";
        
    //     $totalInputs = [];
    //     for ($i = 1; $i <= $noOfInput; $i++) {
    //         echo  $name  = "input_".$i."_".$totalRows;
    //         if ($i < $noOfInput) {
    //             $inputs.=$_POST[$name].",";

    //         }else{
    //             $inputs.=$_POST[$name];
                
    //         }

    //         // if ($noOfInput == $i) {
    //         //     $totalRows = $totalRows - 1;
    //         // }



    //         array_push($totalInputs,$inputs);

    //     }

    //     print_r($totalInputs);
    //     for ($j=$totaldata; $j >0 ; $j--) {
    //         $oname = 'expected_input_'.$j;
    //         $output = $_POST[$oname];

    //         $rname = 'expected_result_'.$j;
    //         $result = $_POST[$rname];

    //         echo $inputs[$j]."<br>";
    //         echo $output."<br>";

    //         echo $result."<br>";

    //     }
    // }



    if(isset($_POST['save'])){
        $totalInputs= $_POST['totalInputs'];
        $rowno= $_POST['rowno'];


        $inputs = "";

        for ($i=1; $i <= $totalInputs ; $i++) { 

            $name = "input_".$i."_".$rowno;
            if($i == $totalInputs){
                $inputs .= trim($_POST[$name]);    
            }else{
                $inputs .= trim($_POST[$name]).",";
            }
             
            
        }
        $idExpetedInput = 'expected_input_'.$rowno;
        $expected_input = $_POST[$idExpetedInput];

        $idExpetedResult = 'expected_result_'.$rowno;
        $expected_result = $_POST[$idExpetedResult];
        $createdDate = date("Y-m-d h:i:s");

        $sql = "INSERT INTO `tbl_test_cases` (`test_case_challengeID`,`test_case_input`,`test_case_output`,`test_case_result`,`test_case_status`,`test_case_createdDate`) VALUES ('$challengeID','$inputs','$expected_input','$expected_result','A','$createdDate')";
        $result = mysqli_query($con,$sql);
        if ($result) {
            $_SESSION['successMessage'] = "Test Case Added Successfully";
            header("location:challengesTestCaseList.php?challengeID=".$challengeID);
            exit();
        }
    }

    ?>

    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">Add New Test Cases of <?php echo $challengeTitle; ?></h2>


        <div class="box">
            
            <form action="" method="POST" class="content" id="form-container" > 
                <div id="main" class="title-box mb-60">
                    <span class="box-heading">No of Inputs</span>
                    <div class="no_inputs-container mt-10">
                        <input type="hidden" name="rowno" id="rowno">
                        <input type="hidden" name="totalInputs" id="totalInputs">

                        <input type="number" min="1" class="no_inputs" id="no_inputs" placeholder="Enter no of Inputs" name="noOfInputs" value="<?php echo $noOfInputs; ?>" required />
                        <button class="btn-info " id="generate-btn" style="float:left; margin-right: 5px;" type="button">Add Row</button>
                        <!-- <button class="btn-success" name="save" id="submit-btn" style="float:left;" type="submit">Save</button> -->

                    </div>
                </div>
                
                
            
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

          </form>
            
        </div>
        
    </div>

    <script>
        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }




  // Function to generate inputs based on user input
  function generateInputs() {

 
    
    const numInputs = parseInt(document.getElementById('no_inputs').value);
    const formContainer = document.getElementById('form-container');
    let rowno = parseInt(document.getElementById('rowno').value);
    if (rowno == "" || rowno == undefined || isNaN(rowno)) {
        document.getElementById('rowno').value = 1;
        rowno = 1;
    }else{
        rowno = rowno + 1;
        document.getElementById('rowno').value = rowno;
    }
    document.getElementById('totalInputs').value = numInputs;



    // Clear existing inputs
    // formContainer.innerHTML = '';

    // Generate new inputs
    const newRow = document.createElement('div');
    newRow.classList.add('form-row');

    // Add input fields to the row

    for (let i = 1; i <= numInputs; i++) {
        id = i+"_"+rowno;
      const input = document.createElement('input');
      input.type = 'text';
      input.classList.add('inputs');
      input.id = `input_${id}`;
      input.name = `input_${id}`;
      input.required = "required";

      input.placeholder = "Input " + (i);
      newRow.appendChild(input);
    }

    var expectedOutputBox = document.createElement("input");
        expectedOutputBox.type = "text";
        expectedOutputBox.required = "required";

        expectedOutputBox.placeholder = "Expected Output";
        expectedOutputBox.classList.add("inputs2");
        expectedOutputBox.id = `expected_input_`+rowno;
        expectedOutputBox.name = `expected_input_`+rowno;

        newRow.appendChild(expectedOutputBox);

    var statusSelect = document.createElement("select");
        statusSelect.classList.add("inputs3");
        statusSelect.id = `expected_result_`+rowno;
        statusSelect.name = `expected_result_`+rowno;
        statusSelect.required = "required";


        var trueOption = document.createElement("option");
        trueOption.value = "T";
        trueOption.textContent = "True";
        var falseOption = document.createElement("option");
        falseOption.value = "F";
        falseOption.textContent = "False";
        statusSelect.appendChild(trueOption);
        statusSelect.appendChild(falseOption);
        newRow.appendChild(statusSelect);

        // newRow.appendChild(inputRow);

    // Add delete button at the end of the row
    const sumitBtn = document.createElement('input');
        sumitBtn.name = 'save';

    sumitBtn.type = 'submit';
    sumitBtn.classList.add('btn-success');
    sumitBtn.textContent = 'Save';

   

    newRow.appendChild(sumitBtn);

    // Append new row to form container
    formContainer.appendChild(newRow);


    document.getElementById('no_inputs').style.display = 'none';

     document.getElementById('generate-btn').style.display = 'none';
    
    var element = document.getElementById("main");
    element.classList.remove("mb-60");


  }

  // Serialize and submit the form
// function submitForm() {
//     const form = document.getElementById('form-container');
//     const formData = new FormData(form);
//     const serializedForm = {};
//     for (let [key, value] of formData.entries()) {
//         serializedForm[key] = value;
//     }


//     // Use serializedForm object for further processing or send it to the server
//     console.log(serializedForm);
// }


  // Serialize and submit the form
// function submitForm() {
//     const form = document.getElementById('form-container');
//     const formData = new FormData(form);
    
//     // Send form data to PHP script
//     fetch('save_form_data.php', {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => {
//         if (!response.ok) {
//             throw new Error('Network response was not ok');
//         }
//         return response.json(); // if expecting JSON response
//     })
//     .then(data => {
//         console.log('Form data saved successfully:', data);
//         // Optionally, perform any client-side actions after successful submission
//     })
//     .catch(error => {
//         console.error('Error while saving form data:', error);
//     });
// }


// document.getElementById('submit-btn').addEventListener('click', submitForm);


  // Event listener for Generate Inputs button
  document.getElementById('generate-btn').addEventListener('click', generateInputs);


    </script>

</body>
</html>
