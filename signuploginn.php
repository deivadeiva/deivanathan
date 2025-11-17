<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="styles.css">
 
 <title>Register</title>
</head>
<body>
 <div class="container">
 <form action="signup.php" id="form" method="post">
 <h1>Student Registartion Form</h1>
 <div class="input-group">
 <label for="username">Student Name</label>
 <input type="text"  name="stuname" required>
 <div class="error"></div>
 </div>
 <div class="input-group">
 <label for="email">Student Register Number</label>
 <input type="text"  name="regno"required >
 <div class="error"></div>
 </div>
 <div class="input-group">
 <label for="password">Email</label>
 <input type="text"  name="email" required>
 <div class="error"></div>
 </div>
 <div class="input-group">
 <label for="cpassword">Department</label>
 <input type="text"  name="department" required>
 <div class="error"></div>
 </div>
 <div class="input-group">
 <label for="cpassword">Complaint</label>
 <input type="text"  name="complaint"required>
 <div class="error"></div>
 </div>
 <button type="submit">Register</button>
 </form>
 </div>
</body>
</html>