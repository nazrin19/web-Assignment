<?php
session_start();
require "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    if (empty($email) || empty($password)) {
        header("Location: loginpage.html?error=empty");
        exit();
    }

    $sql  = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["name"]    = $user["name"];
            $conn->close();
            header("Location: Homepage.html");
            exit();
        } else {
            header("Location: loginpage.html?error=password");
            exit();
        }
    } else {
        header("Location: loginpage.html?error=notfound");
        exit();
    }
}
$conn->close();
header("Location: loginpage.html");
exit();
?>
