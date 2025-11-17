<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all data
$sql = "SELECT * FROM warga";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>KELOLA DATA WARGA</h1>
        <a href="add.php" class="action-btn">Tambah Data</a>
        <a href="print.php" target="_blank" class="action-btn">Cetak</a>
    <table>
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama lengkap</th>
                <th>Jenis kelamin</th>
                <th>TTL</th>
                <th>Alamat lengkap</th>
                <th>Nomor KK</th>
                <th>Agama</th>
                <th>Nomor HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . (isset($row["NIK"]) ? $row["NIK"] : "") . "</td>";
                    echo "<td>" . (isset($row["Nama_lengkap"]) ? $row["Nama_lengkap"] : "") . "</td>";
                    echo "<td>" . (isset($row["Jenis_kelamin"]) ? $row["Jenis_kelamin"] : "") . "</td>";
                    echo "<td>" . (isset($row["TTL"]) ? $row["TTL"] : "") . "</td>";
                    echo "<td>" . (isset($row["Alamat_lengkap"]) ? $row["Alamat_lengkap"] : "") . "</td>";
                    echo "<td>" . (isset($row["Nomor_KK"]) ? $row["Nomor_KK"] : "") . "</td>";
                    echo "<td>" . (isset($row["Agama"]) ? $row["Agama"] : "") . "</td>";
                    echo "<td>" . (isset($row["Nomor_HP"]) ? $row["Nomor_HP"] : "") . "</td>";
                    echo "<td><a href='edit.php?id=" . $row["id"] . "' class='edit-btn'>Edit</a> | <a href='delete.php?id=" . $row["id"] . "' class='delete-btn' onclick='return confirm(\"Apakah Anda yakin?\")'>Hapus</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>
