<?php
$servername="127.0.0.1";
$username="root";
$password="banutuku1234";
$dbname="lumini_estore";

$conn= new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
    echo "connection failed";
}
else{
    echo "connection successful";
}
$conn->close();
?>