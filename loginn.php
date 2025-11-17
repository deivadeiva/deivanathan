
<?php

require 'connection.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $rollno = $_POST['rollno'];
        $password = $_POST['password'];
        $showerror=false;
        $showlogin=false;
   
  
  $sql = "SELECT * from signup WHERE rollno='$rollno' AND password='$password' ";
  $result = mysqli_query($conn,$sql);
  $num=mysqli_num_rows($result);
 
  
  if($num==1){
  $showlogin=true;
    session_start();
    $_SESSION['loggedin']=true;
    $_SESSION['name']=$name;
    header("location:indexx.php");

  }
  else{
    $showerror=true;
  }

  if($showlogin==true){
    echo '<div class="alert alert-success alert-dismissible" role="alert">
    <strong>Success!</strong> You are successfully LOGGED IN ! And we are happy to inform that your account is LOGGED IN!
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">×</span>
    </button>
  </div>';
  }
  if($showerror==true){
      // echo "The record was not inserted successfully because of this error ---> ". mysqli_error($conn);
      echo '<div class="alert alert-warning alert-dismissible" role="alert">
    <strong>Error!</strong> INVALID ROLL NO or PASSWORD 
 
      
  </div>';
  }



}
    

    
?>