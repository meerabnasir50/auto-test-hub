<link rel="stylesheet" href="styles.css"> <!-- Link to your external CSS file -->
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            background-color: #333; /* Background color for the navbar */
            color: #fff; /* Text color */
            position: fixed; /* Fixed positioning */
            width: 100%; /* Full width */
            top: 0; /* Stick to the top */
            z-index: 1000; /* Ensure it stays above other content */
        }

        .menu {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .logo a {
            color: #fff;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        ul li {
            margin-left: 20px;
        }

        ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: normal;
        }

        ul li a:hover {
            text-decoration: underline;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #333;
            min-width: 160px;
            z-index: 1;
        }

        .dropdown-content a {
            color: #fff;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #555;
        }
    </style>
</head>
<body>

<nav>
    <div class="menu">
        <div class="logo">
            <a href="index.php">AutoTestHub</a>
        </div>
        <ul>
            <?php if (isUserLogin() === true) { ?>
                <li><a href="codeassesment.php">Code assessment</a></li>
                <li class="dropdown">
                    <div class="dropdown-toggle" onclick="toggleDropdown()">
                        <a href="javascript:;"><?php echo $_SESSION['userName']; ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 3.646a.5.5 0 0 1 .708 0L8 9.293l5.646-5.647a.5.5 0 1 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </a>
                    </div>
                    <div class="dropdown-content" id="dropdown-content">
                        <a href="settings.php">Settings</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </li>
            <?php } else { ?>
                <li><a href="signup.php">Login/Signup</a></li>
            <?php } ?>
        </ul>
    </div>
</nav>