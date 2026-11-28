<?php 
 function isAdminLogin(){
    if(isset($_SESSION['userID']) && $_SESSION['userID'] != "" && isset($_SESSION['userName']) && $_SESSION['userName'] != "" && isset($_SESSION['userEmail']) && $_SESSION['userEmail'] !="" && isset($_SESSION['userType']) && $_SESSION['userType'] !="" && $_SESSION['userType'] =="A"){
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

function getCurrentPageName(){
    
  $curPageName = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);  
  return $curPageName;
}
  function getStatsuTitle($status){
	if ($status == "A") {
		return "Active";
	}else if ($status == "B") {
		return "Block";
	}else{
		return "N/A";
	}
}


  function getResultTitle($status){
    if ($status == "T") {
        return "True";
    }else if ($status == "F") {
        return "False";
    }else{
        return "N/A";
    }
}


function checkChallengeTitleExist($challengeTitle,$challengeID=""){
    global $con;
    $sql = "SELECT count(`challenge_title`) as `totalChallenges` FROM `tbl_challenges` WHERE `challenge_title` = '$challengeTitle' AND `challenge_id` != '$challengeID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['totalChallenges'];
        }
    }
}

function totalChallenges(){
    global $con;
    $sql = "SELECT count(`challenge_title`) as `totalChallenges` FROM `tbl_challenges` ";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['totalChallenges'];
        }
    }
}

function totalUsers($status = ""){
    global $con;
    if ($status == "") {
        $sql = "SELECT count(`user_id`) as `totalUsers` FROM `tbl_users` WHERE `user_type` = 'U' ";     
    }else{
        $sql = "SELECT count(`user_id`) as `totalUsers` FROM `tbl_users` WHERE `user_type` = 'U' AND `user_status` = '$status'";
    }
    
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['totalUsers'];
        }
    }
}


function checkTotalChallengePassed($userID){
    global $con;
    $sql = "SELECT count(`challenge_passed_id`) as `tot` FROM `tbl_challenges_passed` WHERE `challenge_passed_userID` = '$userID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if ($row = mysqli_fetch_array($result)) {
            return $row['tot'];
        }
    }
}
 ?>