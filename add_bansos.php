<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch warga for dropdown
$warga_sql = "SELECT id, Nama_lengkap FROM warga";
$warga_result = $conn->query($warga_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $warga_id = $_POST['warga_id'];
    $jenis_bansos = $_POST['jenis_bansos'];
    $tanggal_pemberian = $_POST['tanggal_pemberian'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    $sql = "INSERT INTO bansos (warga_id, jenis_bansos, tanggal_pemberian, jumlah, keterangan) VALUES ('$warga_id', '$jenis_bansos', '$tanggal_pemberian', '$jumlah', '$keterangan')";

    if ($conn->query($sql) === TRUE) {
        header("Location: bansos.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bansos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Tambah Bansos</h1>
        <form method="post" action="">
            <label for="warga_id">Pilih Warga:</label>
            <select id="warga_id" name="warga_id" required>
                <option value="">-- Pilih Warga --</option>
                <?php
                if ($warga_result->num_rows > 0) {
                    while($warga = $warga_result->fetch_assoc()) {
                        echo "<option value='" . $warga['id'] . "'>" . $warga['Nama_lengkap'] . "</option>";
                    }
                }
                ?>
            </select><br><br>

            <label for="jenis_bansos">Jenis Bansos:</label>
            <input type="text" id="jenis_bansos" name="jenis_bansos" required><br><br>

            <label for="tanggal_pemberian">Tanggal Pemberian:</label>
            <input type="date" id="tanggal_pemberian" name="tanggal_pemberian" required><br><br>

            <label for="jumlah">Jumlah:</label>
            <input type="text" id="jumlah" name="jumlah" required><br><br>

            <label for="keterangan">Keterangan:</label>
            <textarea id="keterangan" name="keterangan"></textarea><br><br>

            <input type="submit" value="Simpan">
            <a href="bansos.php">Batal</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
