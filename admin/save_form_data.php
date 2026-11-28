<?php require "includes/connection.php"; 



// Retrieve dynamic form data
$inputFields = array();
$expectedOutputs = array();
$statuses = array();

foreach ($_POST as $key => $value) {
    if (strpos($key, 'input_') === 0) {
        $inputFields[] = $value;
    } elseif (strpos($key, 'expected_input_') === 0) {
        $expectedOutputs[] = $value;
    } elseif (strpos($key, 'expected_result_') === 0) {
        $statuses[] = $value;
    }
}
// Loop through dynamic form fields and insert data into database
for ($i = 0; $i < count($expectedOutputs); $i++) {
    $input = $inputFields[$i];
    $expectedOutput = $expectedOutputs[$i];
    $status = $statuses[$i];

    print_r($expectedOutputs);
    
    // // Insert data into database
    // $sql = "INSERT INTO your_table_name (input_field, expected_output, status) VALUES ('$input', '$expectedOutput', '$status')"; // Adjust table and column names accordingly

    // if ($conn->query($sql) !== TRUE) {
    //     echo json_encode(array('success' => false, 'error' => $conn->error));
    //     $conn->close();
    //     exit; // Exit script if insertion fails
    // }
}
// print_r($inputFields);
echo json_encode(array('success' => true));

?>