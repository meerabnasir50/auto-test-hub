<?php 
require 'includes/connection.php';

if (isset($_GET['challengeID'])) {
    $challengeID = $_GET['challengeID'];
    $sql = "DELETE FROM `tbl_challenges` WHERE `challenge_id` = '$challengeID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        $sql = "DELETE FROM `tbl_test_cases` WHERE `test_case_challengeID` = '$challengeID'";
        $result = mysqli_query($con,$sql);
        if ($result) {
            $_SESSION['successMessage'] = "Challenge Deleted successfully";
            header("location:challengesList.php");
            exit();
        }    
    }
    
}else{
    $_SESSION['errorMessage'] = 'Access Denied...!';
    header("location:challengesList.php");
    exit();
}
?>