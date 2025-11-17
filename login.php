<?php
require 'connection.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST["name"];
    $rollno = $_POST["rollno"];
    $mobilenumber = $_POST["mobilenumber"];
    $location = $_POST["location"];
    $password= $_POST["password"];

    $sql = "INSERT INTO signup (name,rollno,mobilenumber,location,password)
    values ('$name', '$rollno', '$mobilenumber', '$location', '$password')";
    
     if(mysqli_query( $conn,$sql)){

        header("location:indexx.php");
    }
     else{
        echo "Error" .$sql . "<br>" .mysqli_error( $conn);
    }
    mysqli_close($conn);
}
?>