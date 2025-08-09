<?php
require_once '../koneksi/connection.php';

session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = $_POST['name'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM user WHERE name = ?");
    $query->bind_param("s", $nama);
    $query->execute();

    $result = $query->get_result();
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(($password === $user['pass'])){
            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
        } else {
            $error = "Login failed: Incorrect password.";
        }
    } else {
        $error = "Login failed: User not found.";
    }
    $query->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href=".././src/output.css">
</head>
<body class="bg-sky-700 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-sm p-8">
        <?php if (isset($_GET['registered']) && $_GET['registered'] == 1) {
        echo "<p class='text-blue-400 text-center mt-4'>Registrasi berhasil! Silakan login.</p>";}?>
        <p class="text-2xl text-center">Login</p>
        <br>
        <form action="" method="post">
            <input class="focus:outline-none border-b-1 w-full" type="text" placeholder="username" name="name">
            <input class="focus:outline-none border-b-1 w-full mt-5" type="password" placeholder="password" name="password">
            <?php if(isset($error)) echo "<p >$error</p>"?>
            <p class="mt-5">dont have account? <a class="underline text-blue-500" href="register.php">register</a></p>
            <button class="p-2 rounded-2xl bg-sky-700 text-center block w-full mt-5 text-white hover:bg-sky-600">Login</button>
        </form>
    </div>
</body>
</html>