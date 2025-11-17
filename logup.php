<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Linking CSS -->
    <link rel="stylesheet" href="styless.css">
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- Main Title Icon -->
    <link rel="icon" type="image/gif/png" href="./images/Main Tab Image-Logo.png">
    <title>Responsive Login Slider</title>
</head>

<body>
    <div class="containter">
        <div class="bluebg">
            <div class="box signin">
                <!-- Sign In Button -->
                <h2>Already Have an Account?</h2>
                <button class="signinbtn">Sign In
                </button>
            </div>
            <div class="box signup">
                <!-- Sign Up Button -->
                <h2>Don't Have an Account?</h2>
                <button class="signupbtn">Sign Up</button>
            </div>
        </div>
        <div class="formBx">
            <!------------ Slider ------------->
            <div class="form signinForm">
                <!-- Sign In Form -->
                <form action="loginn.php" id="form" method="post">
                    <i class='bx bx-log-in signinimage'></i>
                    <h3>Sign In</h3>
                    <input type="text" name="rollno" placeholder=" Enter your Rollno">
                    <input type="password" name ="password" placeholder=" Enter your Password">
                    <input type="submit" value="Login">
                    
                </form>
            </div>
            <div class="form signupForm">
                <!-- Sign Up Form -->
                <form action="login.php" id="form" method="post">
                    <i class='bx bxs-user signupimage'></i>
                    <h3>Sign Up</h3>
                    <input type="text" name="name" placeholder=" Enter your Name" required>
                    <input type="text" name="rollno" placeholder="Enter your  Rollno" required>
                    <input type="text" name="mobilenumber" placeholder=" Enter your Mobilenumber" required>
                    <input type="text" name="location" placeholder="Enter your Location" required>
                    <input type="password"  name="password" placeholder="Enter your Password"required >
                    <input type="submit" name="name" value="Register">
                </form>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>