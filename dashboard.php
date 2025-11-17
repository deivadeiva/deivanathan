<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("location: index.php");
    exit();
}
require 'connection.php';

$sql ="SELECT * FROM student";
$result = mysqli_query($conn,$sql);

if(!$result){
    echo "Error: " .mysqli_error($conn);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN DASHBOARD</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-color:#f4f4f4;
            margin:0;
        }
        .side.nav{
            height: 100%;
            width: 200px;
            position: fixed;
            top:0;
            left:0;
            background-color:#111;
            padding-top:20px;

        }
        .sidenav a{
            padding:10px 15px;
            text-decoration:none;
            font-size:18px;
            color:white;
            display:block;
        }
        .sidenav a:hover{
            background-color:#575757;
        }
        .main-content{
            margin-left:200px;
            padding: 20px;
        }
        .main-content h2{
            margin-top:0;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            background-color:#fff;
            box-shadow:0 0 10px rgba(o, 0, 0, 0.1);
        }
        table,th, td{
            border:1px solid #ddd;
        }
        th, td{
            padding:12px;
            text-align: left;
        }
        th{
            background-color:#4CAF50;
            color:White;
        }
        tr:nth-child(even) {
            background-color:#f2f2f2;
        }
        </style>
</head>
<body>
    
<div class="sidenav">
    <a href="dashboard.php">Registered Students</a>
    <a href="logoutt.php">LOGOUT</a>
    </div>

    
<div class="main-content">
    <h2>Registered Students</h2>
    <table>
        <th>name</th>
        <th>Registeration no</th>
        <th>Email</th>
        <th>department</th>
        <th>complaint</th>
    </tr>

    <?php
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo"<td>" .htmlspecialchars($row["stuname"]) ."</td>";
        echo"<td>" .htmlspecialchars($row["regno"]) ."</td>";
        echo"<td>" .htmlspecialchars($row["email"]) ."</td>";
        echo"<td>" .htmlspecialchars($row["department"]) ."</td>";
        echo"<td>" .htmlspecialchars($row["complaint"]) ."</td>";
    }
?>
</table>
</div>

<?php
mysqli_close($conn);
?>
</body>
</html>