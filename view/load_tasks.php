<?php
require_once '../koneksi/connection.php';
session_start();

// Ambil parameter filter
$status = isset($_GET['status']) ? $_GET['status'] : '';
$order = isset($_GET['order']) ? $_GET['order'] : '';

// Base query
$sql = "SELECT * FROM tugas WHERE 1=1";

// Filter status
if ($status === 'complete') {
    $sql .= " AND status = 1";
} elseif ($status === 'not_complete') {
    $sql .= " AND status = 0";
}

// Urutkan deadline
if ($order === 'nearest') {
    $sql .= " ORDER BY deadline ASC";
} elseif ($order === 'farthest') {
    $sql .= " ORDER BY deadline DESC";
} else {
    $sql .= " ORDER BY id DESC";
}

$query = $conn->query($sql);
$no = 1;

// Cetak setiap baris
while ($data = $query->fetch_assoc()) {
    ?>
    <tr class="hover:bg-gray-100 transition-colors">
        <td class="p-4"><?= $no++ ?></td>
        <td class="p-4"><?= htmlspecialchars($data['judul']) ?></td>
        <td class="p-4"><?= htmlspecialchars($data['tugas']) ?></td>
        <td class="p-4"><?= htmlspecialchars($data['deadline']) ?></td>
        <td class="p-4">
            <?= $data['status'] == 1 ? 'Complete' : 'Not Complete' ?>
        </td>
        <td class="flex gap-5">
            <div class="border-spacing-y-2 p-5">
                <a class="bg-green-500 text-white rounded-lg px-3 py-1 hover:bg-green-400 transition-colors ml-2" href="toggle.php?id=<?= $data['id'] ?>">Complete</a>
                <a class="bg-sky-700 text-white px-3 py-1 rounded-lg hover:bg-sky-600 transition-colors ml-2" href="edit.php?id=<?= $data['id'] ?>">Edit</a>
                <a class="bg-red-700 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition-colors ml-2" href="delete.php?id=<?= $data['id'] ?>">Delete</a>
            </div>
        </td>
    </tr>
    <?php
}
