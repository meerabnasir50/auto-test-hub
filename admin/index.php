<?php require 'includes/head.php'; ?>
<style>
      body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    height: 150vh;
}

.navbar {
    background-color: #333;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 20px;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 2; /* Ensures navbar stays above the sidebar */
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
    width: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    position: fixed;
    top: 10px; /* Adjust to match the height of the navbar */
    left: 0;
    height: calc(100% - 50px); /* Adjust the height to fill remaining space below the navbar */
    z-index: 1; /* Ensure the sidebar is below the navbar */
    overflow-y: auto; /* Enable overflow scrolling */
    padding-top: 80px; /* Add padding to the top */
}

.sidebar a {
    color: white;
    text-decoration: none;
    margin-bottom: 4px;
    font-weight: 500;
    font-size: 16px;
    white-space: nowrap;
    margin-top: 30px;
}

.sidebar a:hover {
    color: #999;
}


/* Add the styles for the boxes */
.box {
    width: 420px;
    height: 120px;
    margin: 20px;
    display: inline-block;
    text-align: left center;
    padding: 10px;
    border-radius: 6px;
    position: absolute;
    z-index: 1; /* Set a higher z-index */
}

.sky-blue {
    background-color: skyblue;
}

.orange {
    background-color: orange;
}

.light-green {
    background-color: lightgreen;
}

/* Adjust the position of the boxes */
.box.sky-blue {
    top: 100px; /* Adjust the top position as needed */
    left: 220px;
}

.box.orange {
    top: 100px; /* Adjust the top position as needed */
    left: 920px; /* Adjust the left position as needed */
    transform: translateX(-50%);
}

/* Add the styles for the chart container */
.chart-container {
    width: 600px; /* Adjust the width as needed */
    height: 300px; /* Adjust the height as needed */
    margin: 20px auto;
    position: absolute;
    z-index: 1;
    left: 50%;
    transform: translateX(-50%);
    top: 300px; /* Adjust the top position as needed */
}

.graph-box {
    width: 700px; /* Adjust the width as needed */
    height: 310px; /* Adjust the height as needed */
    background-color: #f0f0f0;
    border-radius: 10px;
    padding: 20px;
    position: relative;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    top: 0px; /* Adjust the top position as needed */
}

.graph-box-text {
    font-size: 20px;
    font-weight: bold;
    position: absolute;
    top: 20px;
    left: 19%;
    transform: translateX(-50%);
    margin-bottom: 20px; /* Add margin-bottom to create space */
}

.circle {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    margin-right: 5px;
}

.green-circle {
    background-color: green;
}

.orange-circle {
    background-color: orange;
}

    </style>

    <?php require 'includes/header.php'; ?>

    <?php require 'includes/sidebar.php'; ?>

    <!-- Add the boxes here -->
    <div class="box sky-blue">
        <h2>Total Users</h2>
        <p id="totalUsers"><?php echo totalUsers(); ?></p>
    </div>
    <div class="box orange">
        <h2>Total Challenges</h2>
        <p><?php echo totalChallenges(); ?></p>
    </div>

    <!-- Add the chart container here -->
    <div class="chart-container">
        <div class="graph-box">
            <!-- <div class="graph-box-text">Website Traffic Comparison</div> -->
            <canvas id="myChart"></canvas>
        </div>
    </div>

   <!--  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sample data for users and visitors
        var usersData = [120, 150, 180, 200, 220];
        var visitorsData = [100, 130, 160, 180, 200];
        var days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        // Create a new Chart instance
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: days,
                datasets: [
                    {
                        label: 'Users',
                        data: usersData,
                        backgroundColor: 'green',
                        borderColor: 'green',
                        borderWidth: 1
                    },
                    {
                        label: 'Visitors',
                        data: visitorsData,
                        backgroundColor: 'orange',
                        borderColor: 'orange',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        display: false
                    },
                    x: {
                        ticks: {
                            display: true
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        function toggleDropdown() {
            var dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        }

        
    </script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

    <script>
    function toggleDropdown() {
        var dropdownMenu = document.querySelector('.dropdown-menu');
        dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
    }
    const xValues = ["Active", "Block"];
    const yValues = [<?php echo totalUsers("A"); ?>, <?php echo totalUsers("B"); ?>];
    const barColors = [
      "green",
      "red"
    ];

    new Chart("myChart", {
      type: "pie",
      data: {
        labels: xValues,
        datasets: [{
          backgroundColor: barColors,
          data: yValues
        }]
      },
      options: {
        title: {
          display: true,
          text: "Active and Blocked Users of Website"
        }
      }
    });
    </script>

</body>
</html>
