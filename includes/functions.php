<?php 

 function isUserLogin(){
    if(isset($_SESSION['userID']) && $_SESSION['userID'] != "" && isset($_SESSION['userName']) && $_SESSION['userName'] != "" && isset($_SESSION['userEmail']) && $_SESSION['userEmail'] !="" && isset($_SESSION['userType']) && $_SESSION['userType'] !=""){
        return true;
    }else{
      return false;
    }
  }

function checkUserEmail($userEmail,$userID=""){
    global $con;
    $sql = "SELECT count(`user_email`) as `totalEmails` FROM `tbl_users` WHERE `user_email` = '$userEmail' AND `user_id` != '$userID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['totalEmails'];
        }
    }
}

function checkChallengePassed($challengeID){
    global $con;
    $userID = $_SESSION['userID'];
    $sql = "SELECT count(`challenge_passed_id`) as `tot` FROM `tbl_challenges_passed` WHERE `challenge_passed_challengeID` = '$challengeID' AND `challenge_passed_userID` = '$userID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['tot'];
        }
    }
}


function checkTotalChallengePassed(){
    global $con;
    $userID = $_SESSION['userID'];
    $sql = "SELECT count(`challenge_passed_id`) as `tot` FROM `tbl_challenges_passed` WHERE `challenge_passed_userID` = '$userID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['tot'];
        }
    }
}

?>