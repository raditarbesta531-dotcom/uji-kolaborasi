<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM warga WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $NIK = $_POST['NIK'];
    $Nama_lengkap = $_POST['Nama_lengkap'];
    $Jenis_kelamin = $_POST['Jenis_kelamin'];
    $TTL = $_POST['TTL'];
    $Alamat_lengkap = $_POST['Alamat_lengkap'];
    $Nomor_KK = $_POST['Nomor_KK'];
    $Agama = $_POST['Agama'];
    $Nomor_HP = $_POST['Nomor_HP'];

    $sql = "UPDATE warga SET NIK='$NIK', Nama_lengkap='$Nama_lengkap', Jenis_kelamin='$Jenis_kelamin', TTL='$TTL', Alamat_lengkap='$Alamat_lengkap', Nomor_KK='$Nomor_KK', Agama='$Agama', Nomor_HP='$Nomor_HP' WHERE id=$id";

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
    <title>Edit Data Warga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Edit Data Warga</h1>
    <form method="post" action="">
        <label for="NIK">NIK:</label>
        <input type="text" id="NIK" name="NIK" value="<?php echo htmlspecialchars($row['NIK']); ?>" required><br><br>

        <label for="Nama_lengkap">Nama lengkap:</label>
        <input type="text" id="Nama_lengkap" name="Nama_lengkap" value="<?php echo htmlspecialchars($row['Nama_lengkap']); ?>" required><br><br>

        <label for="Jenis_kelamin">Jenis kelamin:</label>
        <select id="Jenis_kelamin" name="Jenis_kelamin" required>
            <option value="">Pilih</option>
            <option value="Laki-laki" <?php echo ($row['Jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
            <option value="Perempuan" <?php echo ($row['Jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
        </select><br><br>

        <label for="TTL">TTL:</label>
        <input type="text" id="TTL" name="TTL" placeholder="Contoh: Jakarta, 01-01-1990" value="<?php echo htmlspecialchars($row['TTL']); ?>" required><br><br>

        <label for="Alamat_lengkap">Alamat lengkap:</label>
        <input type="text" id="Alamat_lengkap" name="Alamat_lengkap" value="<?php echo htmlspecialchars($row['Alamat_lengkap']); ?>" required><br><br>

        <label for="Nomor_KK">Nomor KK:</label>
        <input type="text" id="Nomor_KK" name="Nomor_KK" value="<?php echo htmlspecialchars($row['Nomor_KK']); ?>" required><br><br>

        <label for="Agama">Agama:</label>
        <select id="Agama" name="Agama" required>
            <option value="">Pilih</option>
            <option value="Islam" <?php echo ($row['Agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
            <option value="Kristen" <?php echo ($row['Agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
            <option value="Katolik" <?php echo ($row['Agama'] == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
            <option value="Hindu" <?php echo ($row['Agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
            <option value="Budha" <?php echo ($row['Agama'] == 'Budha') ? 'selected' : ''; ?>>Budha</option>
            <option value="Konghucu" <?php echo ($row['Agama'] == 'Konghucu') ? 'selected' : ''; ?>>Konghucu</option>
        </select><br><br>

        <label for="Nomor_HP">Nomor HP:</label>
        <input type="text" id="Nomor_HP" name="Nomor_HP" value="<?php echo htmlspecialchars($row['Nomor_HP']); ?>" required><br><br>

        <input type="submit" value="Update">
        <a href="index.php">Batal</a>
    </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
