<?php
session_start();
require_once '../koneksi/connection.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil filter dari GET
$status = isset($_GET['status']) ? $_GET['status'] : '';
$order  = isset($_GET['order']) ? $_GET['order'] : '';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Hitung total data untuk pagination
$count_sql = "SELECT COUNT(*) as total FROM tugas WHERE user_id = ?";
$params = [$user_id];
$types  = "i";

// Filter status untuk count
if ($status === 'Complete') {
    $count_sql .= " AND status = ?";
    $params[] = 1;
    $types .= "i";
} elseif ($status === 'Not Complete') {
    $count_sql .= " AND status = ?";
    $params[] = 0;
    $types .= "i";
}

$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total_rows = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// Query utama
$sql = "SELECT * FROM tugas WHERE user_id = ?";
$params_main = [$user_id];
$types_main  = "i";

// Filter status
if ($status === 'Complete') {
    $sql .= " AND status = ?";
    $params_main[] = 1;
    $types_main .= "i";
} elseif ($status === 'Not Complete') {
    $sql .= " AND status = ?";
    $params_main[] = 0;
    $types_main .= "i";
}

// Urutkan deadline
if ($order === 'Nearest') {
    $sql .= " ORDER BY deadline ASC";
} elseif ($order === 'Farthest') {
    $sql .= " ORDER BY deadline DESC";
} else {
    $sql .= " ORDER BY id DESC";
}

// Tambahkan LIMIT & OFFSET
$sql .= " LIMIT ? OFFSET ?";
$params_main[] = $limit;
$params_main[] = $offset;
$types_main .= "ii";

// Prepare dan execute
$stmt = $conn->prepare($sql);
$stmt->bind_param($types_main, ...$params_main);
$stmt->execute();
$query = $stmt->get_result();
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
        <p class="font-bold text-3xl">This is your list!</p>

        <!-- Form Filter -->
        <form method="GET" class="flex gap-2 mb-4">
            <select name="status" class="border ml-auto rounded-2xl p-1">
                <option value="">Complete/Not Complete</option>
                <option value="Complete" <?= $status === 'Complete' ? 'selected' : '' ?>>Complete</option>
                <option value="Not Complete" <?= $status === 'Not Complete' ? 'selected' : '' ?>>Not Complete</option>
            </select>
            <select name="order" class="border rounded-2xl p-1">
                <option value="">Deadline</option>
                <option value="Nearest" <?= $order === 'Nearest' ? 'selected' : '' ?>>Nearest</option>
                <option value="Farthest" <?= $order === 'Farthest' ? 'selected' : '' ?>>Farthest</option>
            </select>
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">Filter</button>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-2xl w-full shadow-2xl overflow-hidden">
            <table class="w-full text-left border-collapse mt-10">
                <thead class="bg-sky-700 text-white">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Deadline</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if ($query->num_rows > 0): ?>
                        <?php $no = $offset + 1; while ($data = $query->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-100 transition-colors">
                            <td class="p-4"><?= $no++ ?></td>
                            <td class="p-4"><?= htmlspecialchars($data['judul']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($data['tugas']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($data['deadline']) ?></td>
                            <td class="p-4"><?= $data['status'] == 1 ? 'Complete' : 'Not Complete' ?></td>
                            <td class="flex gap-5 p-4">
                                <a class="bg-green-500 text-white rounded-lg px-3 py-1 hover:bg-green-400 transition-colors" href="toggle.php?id=<?= $data['id'] ?>">Complete</a>
                                <a class="bg-sky-700 text-white px-3 py-1 rounded-lg hover:bg-sky-600 transition-colors" href="edit.php?id=<?= $data['id'] ?>">Edit</a>
                                <a class="bg-red-700 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition-colors" href="delete.php?id=<?= $data['id'] ?>">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center p-4">No tasks found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex gap-2 mt-4">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a 
                    class="px-3 py-1 border rounded <?= $i == $page ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' ?>"
                    href="?page=<?= $i ?>&status=<?= urlencode($status) ?>&order=<?= urlencode($order) ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>

    </main>
</body>
</html>
