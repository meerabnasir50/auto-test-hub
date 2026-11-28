<?php 
require "connection.php"; 
require "functions.php"; 
if (isAdminLogin() === false) {
    header("location:login.php");
    exit();
}
$pageName = getCurrentPageName();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style type="text/css">
        <?php if ($pageName != "index.php") { ?>
        .navbar{
            position: fixed !important;
            width: 98% !important;
        }

        <?php } ?>
    </style>
</head>
<body>