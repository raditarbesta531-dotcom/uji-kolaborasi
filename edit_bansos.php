<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM bansos WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Fetch warga for dropdown
$warga_sql = "SELECT id, Nama_lengkap FROM warga";
$warga_result = $conn->query($warga_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $warga_id = $_POST['warga_id'];
    $jenis_bansos = $_POST['jenis_bansos'];
    $tanggal_pemberian = $_POST['tanggal_pemberian'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    $sql = "UPDATE bansos SET warga_id='$warga_id', jenis_bansos='$jenis_bansos', tanggal_pemberian='$tanggal_pemberian', jumlah='$jumlah', keterangan='$keterangan' WHERE id=$id";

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
    <title>Edit Bansos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Edit Bansos</h1>
        <form method="post" action="">
            <label for="warga_id">Pilih Warga:</label>
            <select id="warga_id" name="warga_id" required>
                <option value="">-- Pilih Warga --</option>
                <?php
                if ($warga_result->num_rows > 0) {
                    while($warga = $warga_result->fetch_assoc()) {
                        $selected = ($warga['id'] == $row['warga_id']) ? 'selected' : '';
                        echo "<option value='" . $warga['id'] . "' $selected>" . $warga['Nama_lengkap'] . "</option>";
                    }
                }
                ?>
            </select><br><br>

            <label for="jenis_bansos">Jenis Bansos:</label>
            <input type="text" id="jenis_bansos" name="jenis_bansos" value="<?php echo $row['jenis_bansos']; ?>" required><br><br>

            <label for="tanggal_pemberian">Tanggal Pemberian:</label>
            <input type="date" id="tanggal_pemberian" name="tanggal_pemberian" value="<?php echo $row['tanggal_pemberian']; ?>" required><br><br>

            <label for="jumlah">Jumlah:</label>
            <input type="text" id="jumlah" name="jumlah" value="<?php echo $row['jumlah']; ?>" required><br><br>

            <label for="keterangan">Keterangan:</label>
            <textarea id="keterangan" name="keterangan"><?php echo $row['keterangan']; ?></textarea><br><br>

            <input type="submit" value="Update">
            <a href="bansos.php">Batal</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
