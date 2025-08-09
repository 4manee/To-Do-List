<?php
session_start();
require_once '../koneksi/connection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['name'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $query = $conn->prepare("INSERT INTO user (name, pass) VALUES (?, ?)");
        $query->bind_param("ss", $nama, $password);
        
        if ($query->execute()) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Registration failed: " . $conn->error;
        }
        $query->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel="stylesheet" href=".././src/output.css">
</head>
<body class="bg-sky-700 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-sm p-8">
        <p class="text-2xl text-center">Register</p>
        <br>
        <form action="" method="post">
            <input class="focus:outline-none border-b-1 w-full" type="text" placeholder="username" name="name">
            <input class="focus:outline-none border-b-1 w-full mt-5" type="password" placeholder="password" name="password">
            <input class="focus:outline-none border-b-1 w-full mt-5" type="password" placeholder="confirm password" name="confirm_password">
            <p class="mt-5">back to <a class="underline text-blue-500" href="login.php">login</a></p>
            <button class="p-2 rounded-2xl bg-sky-700 text-center block w-full mt-5 text-white">Register</button>
        </form>
    </div>
</body>
</html>