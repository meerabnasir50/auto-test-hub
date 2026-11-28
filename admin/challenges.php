<?php require "includes/head.php"; ?>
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

        .navbar-brand a {

            color: white;
            text-decoration: none;
        }

        .navbar-brand a:hover {
            text-decoration: none;
        }

        .navbar-menu {
            display: flex;
            align-items: center;

        }

        .navbar-menu-item {
            margin-right: 20px;
            cursor: pointer;
            position: relative;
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
    justify-content: top center;
    height: 100%; /* Set a fixed height */
    padding-top: 20px; /* Add this line */
    position: relative; /* Added */
    overflow-y: auto; /* Enable overflow scrolling */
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
        .fixed-height-sidebar {
    height: 100%;
    overflow-y: auto;
}

        .box {
            background-color: white;
            border: 2px solid black;
            width: 600px; /* Adjusted width */
            position: absolute;
            top: 100px; /* Adjusted from 50px */
            left: 240px; /* Adjust as needed */
            padding: 20px; /* Added */
        }

        .box-heading {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px; /* Added */
            display: flex;
            align-items: center;
            justify-content: space-between; /* Added */
        }

        .add-button {
            background-color: green;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            cursor: pointer;
            border: none;
            font-family: 'Poppins', sans-serif; /* Set font family */
            margin-left: 270px;

        }

        .add-button:hover {
            background-color: #008000; /* Darker green on hover */
        }

        .challenge-box {
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative; /* Added */
        }

        .challenge-name {
            font-size: 16px;
        }

        .btn-edit,
        .btn-delete {
            background-color: orange; /* Changed to orange by default */
            color: white;
            padding: 5px 10px;
            border-radius: 20px; /* Changed to fully rounded */
            cursor: pointer;
            border: none; /* Removed black border */
            font-family: 'Poppins', sans-serif; /* Set font family */

        }

        .btn-delete {
            background-color: red; /* Changed to red by default */
        }

        .btn-edit:hover {
            background-color: #ff8c00; /* Adjusted hover color for edit button */
        }

        .btn-delete:hover {
            background-color: #dc143c; /* Adjusted hover color for delete button */
        }

        /* Added new style for positioning buttons */
        .btn-group {
            display: flex;
            align-items: center;
        }

        .btn-group button {
            margin-right: 5px;
        }
        .btn-add-test-case {
            background-color: rgb(0, 153, 255);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            cursor: pointer;
            border: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-add-test-case:hover {
            background-color: rgb(1, 144, 239); /* Lighter green on hover */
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

    </style>


    <?php require 'includes/header.php'; ?>

    <?php require "includes/sidebar.php"; ?>
<!-- Box positioned below the header and after the sidebar -->
<div class="box">
    <?php
      if (isset($_SESSION['successMessage'])) {
          ?>
          <div class="alert alert-success p-2">
            <?php echo $_SESSION['successMessage']; ?>
          </div>
          <?php
          unset($_SESSION['successMessage']);
      }
      ?>

     
    <span class="box-heading">
        Python Challenges
        <button class="add-button" onclick="redirectToAddChallenges()">Add</button>
        <button class="btn-add-test-case" onclick="redirectToTestCasesPage()">Test Cases</button>
    </span>
    
    <?php 
    $sql = "SELECT * FROM `tbl_challenges` ORDER BY `challenge_id` DESC";
    $result = mysqli_query($con,$sql);
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_array($result)){
                ?>
                <div class="challenge-box">
                    <span class="challenge-name"><?php echo $row['challenge_title']; ?></span>
                    <span class="challenge-name"><?php echo getStatsuTitle($row['challenge_status']); ?></span>

                    <div class="btn-group">
                  
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
                        <button class="btn-delete">Delete</button>
                    </div>
                </div>
                <?php
            }
        }
    }

    ?>
    
    
    
    <!-- 
    <div class="challenge-box">
        <span class="challenge-name">Arthematics operations (+ - *) </span>
        <div class="btn-group">
      
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Division</span>
        <div class="btn-group">
      
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Loops</span>
        <div class="btn-group">
       
                     <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Write a function</span>
        <div class="btn-group">
     
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Print Fuction</span>
        <div class="btn-group">
      
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Find a string</span>
        <div class="btn-group">
       
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Even or Odd</span>
<div class="btn-group">
  
             <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Prime numbers</span>
        <div class="btn-group">
      
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Count vowels</span>
        <div class="btn-group">
       
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Count words</span>
        <div class="btn-group">
    
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Maximum number</span>
        <div class="btn-group">
     
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Minimum number</span>
        <div class="btn-group">
     
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Square root</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Find the percentage</span>
        <div class="btn-group">
       
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Factorial</span>
        <div class="btn-group">
       
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Fibonacci sequence </span>
        <div class="btn-group">
      
                        <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Palindrome</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Leap Year</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Temperature converter</span>
        <div class="btn-group">
     
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">List comprehension</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Lists</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Nested Lists</span>
        <div class="btn-group">
     
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Swap case</span>
        <div class="btn-group">
       
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Tuples</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Text Alignment</span>
        <div class="btn-group">
       
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Text Wrap</span>
        <div class="btn-group">
      
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    
    <div class="challenge-box">
        <span class="challenge-name">String Formating</span>
        <div class="btn-group">
        
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Word Order</span>
        <div class="btn-group">
          
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Anagram</span>
        <div class="btn-group">
           
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Decoders</span>
        <div class="btn-group">
           
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    <div class="challenge-box">
        <span class="challenge-name">Default arguments</span>
        <div class="btn-group">
           
            <button class="btn-edit" onclick="redirectToEditPage()">Edit</button>
            <button class="btn-delete">Delete</button>
        </div>
    </div>
    -->
</div>
    <script>
        // Function to toggle dropdown menu
        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }

        // Function to handle logout
        function logout() {
            alert('Logout clicked');
            // Add logout functionality here
        }

        // Function to redirect to add challenges page
        function redirectToAddChallenges() {
            console.log("Redirecting to addchallenges.html");
            // Redirect to add challenges page
            window.location.href = "addchallenges.php";
        }

        // Define the URL of the edit page
        var editPageURL = "editchallenges.html";

        // Function to redirect to edit page
        function redirectToEditPage() {
            console.log("Redirecting to edit page");
            // Redirect to edit page
            window.location.href = editPageURL;
        }

        // Define the URL of the edit page
        var editPageURL = "editchallenges.html";

        // Function to dynamically add a new challenge box
        // Function to dynamically add a new challenge box and redirect to addchallenges page
function addNewChallenge() {
    console.log("Redirecting to addchallenges.html");
    // Redirect to addchallenges page
    window.location.href = "addchallenges.html";
}
function redirectToTestCasesPage() {
    console.log("Redirecting to testcases.html");
    // Redirect to testcases.html
    window.location.href = "testcases.html";
}
</script>
</body>
</html>
