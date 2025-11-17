
<?php
 session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST["username"];
        $password = $_POST["password"];
       
        // set your admin username and password
        $admin_username = "deiva";
        $admin_password = "deiva5645";
  
 
  
  if ($username == $admin_username && $password == $admin_password){
    $_SESSION["admin_logged_in"] = true;
    header("location: dashboard.php");
    exit();

  }
  else{
    $error_messasge = "INVALID USER NAME OR PASSWORD";
    }
}





  

  
?>


