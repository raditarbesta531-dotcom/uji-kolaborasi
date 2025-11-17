<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $NIK = $_POST['NIK'];
    $Nama_lengkap = $_POST['Nama_lengkap'];
    $Jenis_kelamin = $_POST['Jenis_kelamin'];
    $TTL = $_POST['TTL'];
    $Alamat_lengkap = $_POST['Alamat_lengkap'];
    $Nomor_KK = $_POST['Nomor_KK'];
    $Agama = $_POST['Agama'];
    $Nomor_HP = $_POST['Nomor_HP'];

    $sql = "INSERT INTO warga (NIK, Nama_lengkap, Jenis_kelamin, TTL, Alamat_lengkap, Nomor_KK, Agama, Nomor_HP) VALUES ('$NIK', '$Nama_lengkap', '$Jenis_kelamin', '$TTL', '$Alamat_lengkap', '$Nomor_KK', '$Agama', '$Nomor_HP')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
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
    <title>Tambah Data Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Tambah Data Warga</h1>
    <form method="post" action="">
        <label for="NIK">NIK:</label>
        <input type="text" id="NIK" name="NIK" required><br><br>

        <label for="Nama_lengkap">Nama lengkap:</label>
        <input type="text" id="Nama_lengkap" name="Nama_lengkap" required><br><br>

        <label for="Jenis_kelamin">Jenis kelamin:</label>
        <select id="Jenis_kelamin" name="Jenis_kelamin" required>
            <option value="">Pilih</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>

        <label for="TTL">TTL:</label>
        <input type="text" id="TTL" name="TTL" placeholder="Contoh: Jakarta, 01-01-1990" required><br><br>

        <label for="Alamat_lengkap">Alamat lengkap:</label>
        <input type="text" id="Alamat_lengkap" name="Alamat_lengkap" required><br><br>

        <label for="Nomor_KK">Nomor KK:</label>
        <input type="text" id="Nomor_KK" name="Nomor_KK" required><br><br>

        <label for="Agama">Agama:</label>
        <select id="Agama" name="Agama" required>
            <option value="">Pilih</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Budha">Budha</option>
            <option value="Konghucu">Konghucu</option>
        </select><br><br>

        <label for="Nomor_HP">Nomor HP:</label>
        <input type="text" id="Nomor_HP" name="Nomor_HP" required><br><br>

        <input type="submit" value="Simpan">
        <a href="index.php">Batal</a>
    </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
