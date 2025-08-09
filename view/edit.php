<?php
require_once '../koneksi/connection.php';
session_start();

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session after login

    $query = $conn->prepare("SELECT * FROM tugas WHERE id = ? AND user_id = ?");
    $query->bind_param("ii", $id, $user_id);
    $query->execute();
    $result = $query->get_result();

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();
    } else {
        echo "No task found.";
        exit();
    }
} else {
    echo "not found";
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];

    $updateQuery = $conn->prepare("UPDATE tugas SET judul = ?, tugas = ?, deadline = ? WHERE id = ?");
    $updateQuery->bind_param("sssi", $title, $description, $deadline, $id);

    if($updateQuery->execute()){
        header("location: task.php?message=Data berhasil diupdate");
        exit;
    } else {
        echo "Error: " . $updateQuery->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data</title>
  <!-- Panggil file hasil build Tailwind -->
  <link rel="stylesheet" href="../src/output.css">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-lg">
    <h1 class="text-3xl font-bold mb-6 text-center">Edit Data Diri</h1>

    <form action="" method="post" class="space-y-5">
      
      <div>
        <label for="title" class="block mb-1 font-semibold text-gray-700">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($data['judul']) ?>" 
               required
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <div>
        <label for="" class="block mb-1 font-semibold text-gray-700">Description</label>
        <textarea class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" name="description" id="description" required><?= htmlspecialchars($data['tugas'])?></textarea>
      </div>

      <div>
        <label for="" class="block mb-1 font-semibold text-gray-700">Deadline</label>
        <input type="date" id="deadline" name="deadline" value="<?= htmlspecialchars($data['deadline']) ?>" 
               required
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>

      <button type="submit" 
              class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
        Update
      </button>
    </form>
  </div>

</body>
</html>
