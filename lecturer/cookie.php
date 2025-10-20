<?php 
session_start();
include ("config.php");
if (!isset($_COOKIE['lecturer'])){
    header('location: ../login.php');
    exit;
}
$sql="SELECT * FROM `lecturer` WHERE email LIKE '".$_COOKIE['lecturer']."'";
$user = array();

if($mysqli->query($sql) == TRUE){
    $sql="SELECT * FROM `lecturer` WHERE email LIKE '".$_COOKIE['lecturer']."'";
        $result = $mysqli->query($sql);
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
           $user = $row; 
        }
    }else{
        header('location: student_login.php');
        exit;
    }
    
}else{
    echo "Error: " .$sql."<br>".$mysqli->error;
}

?>