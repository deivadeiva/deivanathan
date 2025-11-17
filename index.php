<!DOCTYPE html>
<html>

<head>
    <title>HTML Login Form</title>
    <link rel="stylesheet" href="stylesss.css">
</head>

<body>
    <div class="main">
        <h1>ADMIN</h1>
        <h3>DASHBOARD</h3>

        <form action="adlogin.php" method="post">
            <label for="first">
                Username:
            </label>
            <input type="text" id="first" name="username" 
                placeholder="Enter your Username" required>

            <label for="password">
                Password:
            </label>
            <input type="password" id="password" name="password" 
                placeholder="Enter your Password" required>

            <div class="wrap">
                <button type="submit" value="login">
                    LOGIN
                </button>
            </div>
        </form>
        
     
    </div>
</body>

</html>

