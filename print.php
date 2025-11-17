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
    <title>Cetak Data Warga</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Data Warga</h1>
    <button class="no-print" onclick="window.print()">Cetak</button>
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
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["NIK"] . "</td>";
                    echo "<td>" . $row["Nama_lengkap"] . "</td>";
                    echo "<td>" . $row["Jenis_kelamin"] . "</td>";
                    echo "<td>" . $row["TTL"] . "</td>";
                    echo "<td>" . $row["Alamat_lengkap"] . "</td>";
                    echo "<td>" . $row["Nomor_KK"] . "</td>";
                    echo "<td>" . $row["Agama"] . "</td>";
                    echo "<td>" . $row["Nomor_HP"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>
