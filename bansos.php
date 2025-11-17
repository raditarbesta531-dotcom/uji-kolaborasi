<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all bansos data with warga name
$sql = "SELECT b.*, w.Nama_lengkap FROM bansos b JOIN warga w ON b.warga_id = w.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bansos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>KELOLA DATA BANSOS</h1>
        <a href="add_bansos.php" class="action-btn">Tambah Bansos</a>
    <table>
        <thead>
            <tr>
                <th>Nama Warga</th>
                <th>Jenis Bansos</th>
                <th>Tanggal Pemberian</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["Nama_lengkap"] . "</td>";
                    echo "<td>" . $row["jenis_bansos"] . "</td>";
                    echo "<td>" . date("d-m-Y", strtotime($row["tanggal_pemberian"])) . "</td>";
                    echo "<td>" . (is_numeric($row["jumlah"]) ? "Rp " . number_format($row["jumlah"], 0, ',', '.') : $row["jumlah"]) . "</td>";
                    echo "<td>" . $row["keterangan"] . "</td>";
                    echo "<td><a href='edit_bansos.php?id=" . $row["id"] . "' class='edit-btn'>Edit</a> | <a href='delete_bansos.php?id=" . $row["id"] . "' class='delete-btn' onclick='return confirm(\"Apakah Anda yakin?\")'>Hapus</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>
