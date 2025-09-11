<?php

$link=mysqli_connect("localhost","root","","medical_subscription");
if($link===false){

    die("Error:".mysqli_connect_error());
}

$name=$_POST["name"];
$specialization=$_POST["specialization"];

$sql_query="INSERT INTO doctors (name,specialization) VALUES ('$name','$specialization')";

if(mysqli_query($link,$sql_query)){
    $url = "http://localhost/medical-subscription-model/index.php"; header('Location: '. $url);
    mysqli_close($link);
}else{
    mysqli_error($link);
    mysqli_close($link);
}

















?>