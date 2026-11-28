<?php require 'includes/head.php'; ?>
<style>
    /* Add Poppins font */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');


    .main {
        padding: 20px;
    }

    .challenge {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid white; /* Changed border color to white */
        margin-left: 4%; /* Increased left-side margin */
        padding: 10px 0;
        font-size: 24px;
        margin-bottom: 0px;
    }

    .solve {
        background-color: #333;
        color: white;
        border: none;
        padding: 10px 50px;
        cursor: pointer;
    }

    .solved{
        background-color: green;
        color: white;
        border: none;
        padding: 10px 50px;
        cursor: pointer;
    }
    .footer {
        background-color: white; /* Changed to white */
        padding: 10px 20px;
    }

    .progress-wrapper {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 10px;
    }

    .progress-label,
    .challenges-count {
        margin-left: 10px;
    }

    .progress-bar {
        background-color: grey; /* Grey color */
        height: 10px; /* Height unchanged */
        width: 10%; /* 30% width */
    }

    .language {
        font-weight: bold; /* Bold font for language */
        /* margin-left: 50px; Set margin to auto to align right */
        position: relative;
        top: 75px;
    }

    .challenge-details {
        display: flex;
        align-items: center;
        margin-top: 1px;
    }

    .sub-challenge {
        background-color: white; /* Changed background color to white */
        border: 1px solid white; /* Changed border color to white */
        padding: 5px 10px;
        border-radius: 5px;
        margin-left: 10px;
    }
    .rectangle {
        width: 50%; /* Full width */
        height: 80px; /* Increased height */
        background-color: white; /* Changed to white */
        border: 1px solid black;
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 50px;
        margin-left: 50px;
    }
    
    
        .language {
            font-weight: bold; /* Bold font for language */
            /* margin-left: 50px; Set margin to auto to align right */
        }
    
        .challenge-details {
            display: flex;
            align-items: center;
            margin-top: 1px;
        }
    
        .sub-challenge {
            background-color: white; /* Changed background color to white */
            border: 1px solid white; /* Changed border color to white */
            padding: 5px 10px;
            border-radius: 5px;
            margin-left: 10px;
        }
        .rectangle {
            width: 50%; /* Full width */
            height: 80px; /* Increased height */
            background-color: white; /* Changed to white */
            border: 1px solid black;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 50px;
            margin-left: 50px;
        }
        .profile-icon {
            font-size: 32px; /* Increased font size */

        }
        

      </style>
     <!-- Header -->
    <?php require "includes/header.php" ?>
    
  
    <main class="main">
        <div class="challenges">
            <div class="challenge">
                <span class="language">Php Challenges</span>
            </div>
            <div class="progress-wrapper">
                <span class="progress-label">Progress</span>
            </div>
            

            <?php 
            $sql = "SELECT * FROM `tbl_challenges` WHERE `challenge_status` = 'A' ORDER BY `challenge_id` DESC";
            $result = mysqli_query($con,$sql);

            if ($result) {
                $total = mysqli_num_rows($result);
                $totalPassed = checkTotalChallengePassed();

                $percentage = round((($totalPassed/$total)*100))."%";
                ?>
                <div style="width: 200px; float: right; border: 2px solid gray; border-radius: 10px;">
                    <div style="width:<?php echo $percentage; ?> !important; background: green; padding: 5px;"></div>
                </div>
                <div class="progress-wrapper">
                    <span class="challenges-count">Challenges <?php echo $totalPassed; ?>/<?php echo $total; ?></span>
                </div>
                <?php
                if (mysqli_num_rows($result)>0) {
                    while($row = mysqli_fetch_array($result)){
                        ?>
                        <div class="challenge-details">
                            <div class="rectangle">
                                <?php echo $row['challenge_title']; ?>
                                <?php if (checkChallengePassed($row['challenge_id']) > 0) {
                                    ?>
                                    <a href="javascript:;" class="solved">Challenge Passed</a>

                                    <?php
                                }else{
                                    ?>
                                    <a href="codeassesment.php?challengeID=<?php echo $row['challenge_id']; ?>" class="solve">Solve Challenge</a>

                                    <?php
                                } ?>
                            </div>
                        </div>
                        <?php
                    }
                }else{
                    echo "No Challanges Found";
                }
            }

             ?>
            
            
            
        </div>
    </main>

    <?php require "includes/footer.php" ?>
</body>

</html>
