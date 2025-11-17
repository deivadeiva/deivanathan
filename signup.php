<?php
require 'connection.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $stuname = $_POST["stuname"];
    $regno = $_POST["regno"];
    $email = $_POST["email"];
    $department = $_POST["department"];
    $complaint= $_POST["complaint"];

    $sql = "INSERT INTO student (stuname,regno,email,department,complaint)
    values ('$stuname', '$regno', '$email', '$department', '$complaint')";
    
     if(mysqli_query( $conn,$sql)){

        echo "Students complaint Registerd sucessfully";
    
    }
     else{
        echo "Error" .$sql . "<br>" .mysqli_error( $conn);
    }
    mysqli_close($conn);
}
?>