<?php 
require 'includes/connection.php';

if (isset($_GET['challengeID']) && $_GET['testCaseID']) {
    $challengeID = $_GET['challengeID'];
    $testCaseID = $_GET['testCaseID'];

    $sql = "DELETE FROM `tbl_test_cases` WHERE `test_case_id` = '$testCaseID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        $_SESSION['successMessage'] = "Test Case Deleted successfully";
        header("location:challengesTestCaseList.php?challengeID=".$challengeID);
        exit();
    }
}else{
    $_SESSION['errorMessage'] = 'Access Denied...!';
    header("location:challengesList.php");
    exit();
}
?>