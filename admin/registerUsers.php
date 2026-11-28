<?php require 'includes/head.php'; 

if (isset($_GET['userID']) && isset($_GET['userStatus'])) {
    $userID = $_GET['userID'];
    $userStatus = $_GET['userStatus'];

    $sql = "UPDATE `tbl_users` SET `user_status` = '$userStatus' WHERE `user_id` = '$userID'";
    $result = mysqli_query($con,$sql);
    if ($result) {
        $_SESSION['successMessage'] = "User Status has been updated successfully";
        header("location:registerUsers.php");
        exit();
    }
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

        .progress-bar-container {
            width: 100%;
            text-align: center;
        }

        .progress-bar {
            width: 50%;
            height: 12px;
            background-color: #ccc; 
            border-radius: 50px;
            overflow: hidden;
            display: inline-block;
        }

        .progress-bar-fill {
            width: 50%;
            height: 100%;
            background-color: #5cb85c;
        }

        .progress-text {
            font-size: 14px;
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
        <h2 style="margin-top: 10px;">Registered Users</h2>
        <table>
            <thead>
                <tr>
                    <th>Sr #</th>
                    <th>Name</th>
                    <th>Email</th>
                    <!-- <th>Password</th>
                    <th>Confirm Password</th> -->
                    <th>User Progress Track</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Change Status</th>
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
            $sql = "SELECT * FROM `tbl_users` WHERE `user_type` = 'U' ORDER BY `user_id` DESC";
            $result = mysqli_query($con,$sql);
            if ($result) {
                if (mysqli_num_rows($result)>0) {
                    $srNo=1;
                    while($row = mysqli_fetch_array($result)){
                        $totalPassed = checkTotalChallengePassed($row['user_id']);
                        $totalChallenges = totalChallenges();

                        $percentage = round((($totalPassed/$totalChallenges)*100))."%";

                        ?>
                        <tr>
                            <td><?php echo $srNo; ?></td>
                            <td><?php echo $row['user_name']; ?></td>
                            <td><?php echo $row['user_email']; ?></td>
                            
                            <td>
                                <div class="progress-bar-container">
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" style="width:<?php echo $percentage; ?> !important;"></div>
                                    </div>
                                    <span class="progress-text"><?php echo $totalPassed; ?>/<?php echo $totalChallenges; ?></span>
                                </div>
                            </td>

                            <td><?php echo getStatsuTitle($row['user_status']); ?></td>
                            <td><?php echo date("d-m-Y",strtotime($row['user_createdDate'])); ?></td>
                            <td>
                                <?php if ($row['user_status'] == "B") {
                                    ?>
                                        <a class="btn-success" href="registerUsers.php?userID=<?php echo $row['user_id']; ?>&userStatus=A">Active</a>

                                    <?php
                                }else if ($row['user_status'] == "A") {
                                    ?>
                                    <a class="btn-danger" href="registerUsers.php?userID=<?php echo $row['user_id']; ?>&userStatus=B">Block</a>

                                    <?php
                                } ?>
                            </td>
                        </tr>
                        <?php
                        $srNo++;
                    }    
                }else{
                    ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">No User Found</td>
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

</body>
</html>
