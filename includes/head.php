<?php 
require 'connection.php'; //database connection
require 'functions.php'; //userdefined functions
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto test hub</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha384-GLhlTQ8iNl4DkOWrtNHWGCmXM9UZb1bqIuM9myFN/6trPyjLa2/vPzO1Ld+qfm2" crossorigin="anonymous">
    <script src="script.js"></script>

    <style type="text/css">
        .dropdown {
          position: relative;
          display: inline-block;
        }

        .dropdown-content {
          display: none;
          position: absolute;
          background-color: #f9f9f9;
          min-width: 160px;
          box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
          z-index: 1;
          font-family: "Poppins", sans-serif;
        }

        .dropdown-content a {
          color: black !important;
          padding: 12px 16px;
          text-decoration: none;
          display: block;

        }

        .dropdown-content a:hover {
          background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
          display: block;
        }

        .dropdown-toggle {
/*      display: inline-flex;*/
      align-items: center;
      cursor: pointer;
/*      margin-right: 120px; /* Adjusted margin-right */*/
/*      margin-top: 10px;*/
    }


        .dropdown-toggle svg {
          fill: white;
/*          margin-left: 5px;*/
        }

        .dropdown-content svg {
          fill: black;
/*          margin-right: 5px;*/
        }
    </style>
</head>