<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            width: 300px;
            padding: 16px;
            background-color: white;
            margin: 0 auto;
            margin-top: 100px;
            border: 1px solid black;
            border-radius: 4px;
            box-sizing: border-box; /* Ensure padding and border are included in the width */
        }

        input[type="text"] {
            width: calc(100% - 30px); /* Adjust the width to account for padding */
            padding: 10px;
            margin: 5px 0 22px 0;
            border: none;
            border-bottom: 1px solid #ddd; /* Add a bottom border for separation */
            background: #f1f1f1;
            box-sizing: border-box; /* Ensure padding and border are included in the width */
        }

        input[type="text"]:focus {
            background-color: #ddd;
            outline: none;
        }

        .btn {
            background-color: #333;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            cursor: pointer;
            width: 100%;
            opacity: 0.9;
        }

        .btn:hover {
            opacity: 1;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="title">Forgot Password</div>
        <form method="post" action="/forgot_password">
            <!-- Change the action to the route where your password reset logic will be -->
            <label for="username"><b>Email</b></label>
            <input type="text" placeholder="Enter Email" name="username" required>
    
            <button class="btn" type="submit">Reset Password</button>
        </form>
    </div>

    <script>
        function validateForm() {
            var username = document.getElementById("username").value;
            var usernameRegex = /^[a-zA-Z0-9]+$/;
            
            if (!usernameRegex.test(username)) {
                alert("Please enter a valid username.");
                return false;
            }
            
            return true;
        }
    </script>

</body>
</html>
