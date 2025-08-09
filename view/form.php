<?php
session_start();
require_once '../koneksi/connection.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];

    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

    $query = $conn->prepare("INSERT INTO tugas (user_id, judul, tugas, deadline) VALUES (?, ?, ?, ?)");
    $query->bind_param("isss", $user_id, $title, $description, $deadline);

    if($query->execute()){
        $sukses = "Task added successfully!";
        header("Location: form.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
    $query->close(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href=".././src/output.css">
</head>
<body class="min-h-screen flex">
    <aside class="bg-sky-700 w-50">
        <div class="w-50 text-white">
            <ul>
                <li><p class="text-3xl font-bold mt-5 ml-5">To Do List!</p></li>
                <li><a class="block ml-5 mt-5" href="dashboard.php">Home</a></li>
                <li><a class="block ml-5 mt-5" href="form.php">Form</a></li>
                <li><a class="block ml-5 mt-5" href="task.php">Task</a></li>
                <a class="bg-red-600 hover:bg-red-300 fixed bottom-0 ml-20 my-10 p-2 w-20 rounded-2xl text-center " href="logout.php">logout</a>
            </ul>
        </div>
    </aside>
    <main class="flex-1 p-6">
        <p class="p-5 font-bold text-3xl">Input Your to do list!</p>
        <form class="p-8 bg-white shadow-2xl rounded-2xl" action="" method="post">
            <input class="border-2 flex w-100" type="text" placeholder="Title" name="title" required>
            <textarea class="border-2 mt-5 w-100" placeholder="description" name="description" required></textarea>
            <input class="border-2 flex mt-5 w-100" type="date" placeholder="Deadline" name="deadline" required>
            <button class="p-2 rounded-2xl bg-sky-700 text-center block w-64 mt-5 text-white hover:bg-sky-600">Submit</button>
            <?php if(isset($sukses)) echo "<p class='text-green-500 mt-10'>$sukses</p>" ?>
        </form>
    </main>
</body>
</html>