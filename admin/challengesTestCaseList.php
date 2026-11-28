<?php require 'includes/head.php'; 
//Error Array
if(!isset($_SESSION['errors']) || count($_SESSION['errors']) == 0){
  $_SESSION['errors'] = array();
}

$challengeQuestion = $challengeTitle = $challengeInstruction = $challengeStatus = $challengeUpdatedDate = $challengeID = ""; 

if (isset($_GET['challengeID'])) {
    $challengeID = $_GET['challengeID'];
    $sql = "SELECT * FROM `tbl_challenges` WHERE `challenge_id` = '$challengeID'";
    $result = mysqli_query($con,$sql);
    if($result){
        if(mysqli_num_rows($result) == 1){
            if ($row = mysqli_fetch_array($result)) {
                $challengeTitle = $row['challenge_title'];
                $challengeQuestion = $row['challenge_question'];
                $challengeInstruction = $row['challenge_instructions'];
                $challengeStatus = $row['challenge_status'];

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

        .table-container table {
            border-collapse: collapse;
            border: 2px solid black;
            width: 100%;
        }

        .table-container th, .table-container td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        .table-container th {
            background-color: #f2f2f2;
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
    </style>
    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <div class="table-container">
        <h2 style="margin-top: 10px;">All Test Cases of <?php echo $challengeTitle; ?> Challenge

            <a href="addTestCase1.php?challengeID=<?php echo $challengeID; ?>" style="float:right; font-size: 12px;" class="btn-success">Add New Test Case</a>

        </h2>
        <table>
            <thead>
                <tr>
                    <th>Sr #</th>
                    <th>Title</th>
                    <th>Inputs</th>
                    <th>Output</th>
                    <th>Result</th>

                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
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
            <?php 
            $sql = "SELECT * FROM `tbl_test_cases` WHERE `test_case_challengeID` = '$challengeID' ORDER BY `test_case_id` ASC";
            $result = mysqli_query($con,$sql);
            if ($result) {
                if (mysqli_num_rows($result)>0) {
                    $srNo=1;
                    while($row = mysqli_fetch_array($result)){

                        ?>
                        <tr>
                            <td><?php echo $srNo; ?></td>
                            <td><?php echo "Test Case # ".$srNo; ?></td>
                            <td><?php echo $row['test_case_input']; ?></td>
                            <td><?php echo $row['test_case_output']; ?></td>
                            <td><?php echo getResultTitle($row['test_case_result']); ?></td>



                            
                            <td><?php echo getStatsuTitle($row['test_case_status']); ?></td>
                            <td><?php echo date("d-m-Y",strtotime($row['test_case_createdDate'])); ?></td>
                            <td>
                                <a class="btn-success" href="editTestCase.php?challengeID=<?php echo $challengeID; ?>&testCaseID=<?php echo $row['test_case_id']; ?>">Edit</a>
                                <a class="btn-danger delete-confirm" href="deleteTestCase.php?challengeID=<?php echo $challengeID; ?>&testCaseID=<?php echo $row['test_case_id']; ?>">Delete</a>

                                   
                            </td>
                        </tr>
                        <?php
                        $srNo++;
                    }    
                }else{
                    ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">No Test Case Found</td>
                    </tr>
                    <?php
                }
            }
            ?>
                
            </tbody>
        </table>
    </div>

    <script>
        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }

        function profileSettings() {
            alert('Profile Settings clicked');
        }

        function logout() {
            alert('Logout clicked');
        }
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript">
        
    $('.delete-confirm').on('click', function (event) {
        event.preventDefault();
        const url = $(this).attr('href');
        swal({
            title: 'Are you sure?',
            text: 'This record and it`s details will be permanantly deleted!',
            icon: 'warning',
            buttons: ["No", "Yes!"],
        }).then(function(value) {
            if (value) {
                window.location.href = url;
            }
        });
    });
    </script>

</body>
</html>
