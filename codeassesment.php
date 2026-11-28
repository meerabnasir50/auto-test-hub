<?php require 'includes/head.php'; 

$challengeQuestion = $challengeTitle = $challengeInstruction = $challengeStatus = $challengeUpdatedDate = $challengeID = $userCode = ""; 

if (isset($_GET['challengeID'])) {
    $challengeID = $_GET['challengeID'];
    $sql = "SELECT * FROM `tbl_challenges` WHERE `challenge_id` = '$challengeID' AND `challenge_status` = 'A'";
    $result = mysqli_query($con,$sql);
    if($result){
        if(mysqli_num_rows($result) == 1){
            if ($row = mysqli_fetch_array($result)) {
                $challengeTitle = $row['challenge_title'];
                $challengeQuestion = $row['challenge_question'];
                $challengeInstruction = $row['challenge_instructions'];
               
            }

          $tCases = [];
          $testCases = [];

          $sql = "SELECT * FROM `tbl_test_cases` WHERE `test_case_challengeID` = '$challengeID' AND `test_case_status` = 'A' ORDER BY `test_case_id` ASC";
          $result = mysqli_query($con,$sql);
          if ($result) {
              if (mysqli_num_rows($result)>0) {
                  $srNo=1;
                  while($row = mysqli_fetch_array($result)){
                      $inputs = $row['test_case_input'];
                      //$inputArray = explode(",",$inputs);
                      if (strpos($inputs, '[') === 0 && strpos($inputs, ']') === (strlen($inputs) - 1)) {
    
                        $inputArray = $inputs;
                      }else{
                        $inputArray = explode(",",$inputs);

                      }
                      
                      $tCases['input'] = $inputArray;
                      $tCases['expected_output'] = $row['test_case_output'];
                      $tCases['result'] = $row['test_case_result'];

                      array_push($testCases,$tCases);


                  }


                  // create generic code for no of inputs-starts
                  $input = $testCases[0]["input"];
                  if (is_array($input)) {
                    
                    // Determine the number of parameters
                    $numParams = count($input);

                    // Generate function code dynamically
                    $functionCode = "function myFunction(";
                    for ($i = 0; $i < $numParams; $i++) {
                        $functionCode .= '$arg' . ($i + 1);
                        if ($i < $numParams - 1) {
                            $functionCode .= ', ';
                        }
                    }
                    $functionCode .= ") { ";
                    $functionCode .= '//add your logic here';
                    $functionCode .= " }";

                    // Evaluate the generated function code
                    $userCode = $functionCode;
                    // create generic code for no of inputs-end
 
                  }else{
                    // Generate function code dynamically
                      $functionCode = "function myFunction(";
                      $functionCode .= '$arg1';
                      $functionCode .= ") { ";
                      $functionCode .= '//add your logic here';
                      $functionCode .= " }";

                      // Evaluate the generated function code
                      $userCode = $functionCode;
                      // create generic code for no of inputs-end
                  }
              }
          }
        }else{
            $_SESSION['errorMessage'] = "Access Denied...!";
            header("location:solvechallenges.php");
            exit();
        }
    }
}else{
    $_SESSION['errorMessage'] = "Access Denied...!";
    header("location:solvechallenges.php");
    exit();
}


if (checkChallengePassed($challengeID) > 0) {
  header("location:solvechallenges.php");
  exit();
}
// Function to execute user's code against test cases
function runTests($userCode, $testCases) {
    $output = [];

    // Evaluate the user's code
    eval($userCode);

    // Loop through each test case
    foreach ($testCases as $index => $testCase) {
        $input = $testCase["input"];
        $expectedOutput = $testCase["expected_output"];
        
        if (is_array($input)) {
          $numInputs = count($input);

          // Prepare the arguments for myFunction
          $args = [];
          for ($i = 0; $i < $numInputs; $i++) {
              $args[] = '$input[' . $i . ']'; // Construct argument string like '$input[0]', '$input[1]', etc.
          }

          // Prepare the function call dynamically
        $functionCall = 'myFunction(' . implode(', ', $args) . ')';

        // Call the user's function with the input dynamically
        $result = eval('return ' . $functionCall . ';');

        }else{
          // $args[] = $input;

          // Prepare the function call dynamically
          $functionCall = 'myFunction(' . $input . ')';

          // Call the user's function with the input dynamically
          $result = eval('return ' . $functionCall . ';');
        }
        
        // print_r($args);

        

        
        // Call the user's function with the input
        // $result = myFunction($input[0], $input[1]);
        
        // Check if the output matches the expected output
        

        if ($result == "") {
            $result = 'false';
        }
        //$output[] = ($result == $expectedOutput) ? "Test case " . ($index + 1) . " passed" : "Test case " . ($index + 1) . " failed";

        // echo $expectedOutput;

        if (is_array($result)) {
          // Remove spaces and brackets from the string
          $expectedOutput = str_replace(['[', ']', ' '], '', $expectedOutput);

          // Convert the string into an array
          $expectedOutput = explode(',', $expectedOutput);

          //print_r($expectedOutput); // Output the array
        }

        $status = ($result == $expectedOutput) ? "passed" : "failed";

        // Add information to the output array
        // print_r($result);
        $output[] = [
            "input" => $input,
            "expected_output" => $expectedOutput,
            "generated_result" => $result,
            "status" => $status
        ];
    }

    return $output;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userCode = $_POST['php_code']; // Assuming you're getting user code from a form
    
    // Run the tests
    $results = runTests($userCode, $testCases);

     
}

function checkAllPassed($output) {
    foreach ($output as $testCase) {
        if ($testCase["status"] !== "passed") {
            return false;
        }
    }
    return true;
}



?>
<style>
    /* Add Poppins font */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      padding: 0;
    }

    

    h1 {
      font-family: "Poppins", sans-serif;
      font-size: 34px; /* Adjusted font size */
      font-weight:light;
      margin: 0px; /* Remove default margin */
    }

    

    #container {
      display: flex;
      flex-direction: row;
      margin-top: 10px;
      position: relative;
      top: 75px;
    }

    .column {
      flex: 1;
    }

    .box {
      background-color: white;
      border: 2px solid #333;
      padding: 20px;
      outline: none;
    }

    #left-column .box {
      min-height: 300px;
      margin-left: 10px;
    }

    #right-column {
      margin-left: 5px;
    }

    #output-container {
      margin-top: 20px;
      padding: 20px;
      border: 2px solid #333;
    }

    #output-table {
      width: 100%;
      border-collapse: collapse;
    }

    #output-table th, #output-table td {
      border: 1px solid #333;
      padding: 8px;
      text-align: center;
    }

    #run-button, #result-button {
      background-color: #333;
      color: white;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      margin-top: 10px;
    }

    #result-button.failed {
      background-color: #dc3545;
    }

    #result-button.passed {
      background-color: #28a745;
    }

    textarea {
      width: 100%;
      height: 400px;
    }

.fas.fa-times.text-danger {
  color: red;
}

/* Tick icon color */
.fas.fa-check.text-success {
  color: green;
}

  ol,ul{
    padding-left: 50px !important;
  }
  </style>
  <!-- Header -->
<?php require 'includes/header.php'; ?>
  

  <!-- Main Content -->
  <div id="container">
    <div class="column" id="left-column">
      <div class="box">
        <h2><?php echo $challengeTitle; ?></h2>
        <h3>Question</h3>
        <p><?php echo $challengeQuestion; ?></p>
        <br>
        <h3>Instructions</h3>
        <p style="padding-left: 50px;"><?php echo $challengeInstruction; ?></p>
      </div>
    </div>

    <div class="column" id="right-column">
      <form action="codeassesment.php?challengeID=<?php echo $challengeID; ?>" method="POST">
        <div class="box">
          <h2>Code</h2>
          <textarea id="code-editor" name="php_code" style="padding: 10px;"><?php echo $userCode; ?></textarea>
          <button id="run-button" type="submit" >Run Code</button>
        </div>
      </form>

      <?php if (isset($results)) {
        if (is_array($results)) {
          // Output the results
          ?>
          <div id="output-container">
            <table id="output-table">
              <thead>
                <tr>
                  <th>Input</th>
                  <th>Expectations</th>
                  <th>Got Ans</th>
                  <th>Result</th>
                </tr>
              </thead>
              <tbody id="output-body">
          <?php
            foreach ($results as $result) {
              ?>
              <tr>
                <td><?php  if (is_array($result['input'])) {
                  echo  implode(", ",$result['input']); 
                }else{
                  echo $result['input'];
                } ?></td>
                <td>
                  <?php  if (is_array($result['expected_output'])) {
                    echo  implode(", ",$result['expected_output']); 
                  }else{
                    echo $result['expected_output'];
                  } ?>

                </td>
                <td><?php //echo $result['generated_result']; ?>
                  <?php  if (is_array($result['generated_result'])) {
                    echo  implode(", ",$result['generated_result']); 
                  }else{
                    echo $result['generated_result'];
                  } ?>
                </td>
                <td>
                  <?php if($result['status'] == "passed"){
                    ?>
                    <i class="fas fa-check text-success"></i>
                    <?php 
                  }else{
                    ?>
                    <i class="fas fa-times text-danger"></i>
                    <?php
                  } ?>
                </td>

              </tr>
              <?php
                
            }  
          ?>
              </tbody>
            </table>
            <?php if (checkAllPassed($results)) { 
              $userID = $_SESSION['userID'];
              $createdDate = date("Y-m-d h:i:s");
              $sql = "INSERT INTO `tbl_challenges_passed` (`challenge_passed_challengeID`,`challenge_passed_userID`,`challenge_passed_createdDate`) VALUES ('$challengeID','$userID','$createdDate')";
              $result = mysqli_query($con,$sql);

              ?>
                      <button id="result-button" class="btn">All test cases passed!</button>
            <?php } else { ?>
                      <button id="result-button" class="btn">Some test cases failed!</button>
            <?php } ?>
          </div>
          <?php
        }
      } ?>
      
            <!-- JavaScript will generate rows here -->
          
    </div>
  </div>

  <div id="output-container" style="margin-top: 100px;">
    <div id="output"></div>
  </div>

  <?php require 'includes/footer.php'; ?>

  <script>
    // function toggleDropdown() {
    //   var dropdownContent = document.getElementById("dropdown-content");
    //   dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
    // }

    function runCode() {
      // Remove existing rows
      var outputBody = document.getElementById("output-body");
      outputBody.innerHTML = "";

      // Add new random rows
      var numRows = 5; // Number of rows to add
      var testData = generateTestData(numRows); // Generate random test data

      var allPassed = true;

      testData.forEach(function(data) {
        var row = document.createElement("tr");
        var inputCell = document.createElement("td");
        inputCell.textContent = data.input;
        var expectationsCell = document.createElement("td");
        expectationsCell.textContent = data.expectations;
        var gotAnsCell = document.createElement("td");
        gotAnsCell.textContent = data.gotAns;
        var resultCell = document.createElement("td");

        var resultIcon = document.createElement("i");
        resultIcon.setAttribute("class", data.passed ? "fas fa-check text-success" : "fas fa-times text-danger");

        resultCell.appendChild(resultIcon);
        row.appendChild(inputCell);
        row.appendChild(expectationsCell);
        row.appendChild(gotAnsCell);
        row.appendChild(resultCell);

        outputBody.appendChild(row);

        if (!data.passed) {
          allPassed = false;
        }
      });

      var resultButton = document.getElementById("result-button");
      resultButton.textContent = allPassed ? "Passed All Tests" : "Failed All Tests";
    }

    function generateTestData(numRows) {
      var testData = [];
      for (var i = 0; i < numRows; i++) {
        var input = Math.floor(Math.random() * 10) + 1; // Random number between 1 and 10
        var expectations = Math.floor(Math.random() * 10) + 1; // Random number between 1 and 10
        var gotAns = Math.floor(Math.random() * 10) + 1; // Random number between 1 and 10
        var passed = (input === expectations && expectations === gotAns); // Check if all values are equal
        testData.push({ input: input, expectations: expectations, gotAns: gotAns, passed: passed });
      }
      return testData;
    }
  </script>
</body>

</html>
