<?php
$servername = "sql***.infinityfree.com";  // their host
$username   = "if0_xxxxxxx";              // their username
$password   = "yourpassword";             // your password
$dbname     = "if0_xxxxxxx_lumini";       // their db name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>