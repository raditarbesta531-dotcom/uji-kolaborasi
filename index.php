<?php
include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get total warga
$sql_warga = "SELECT COUNT(*) as total FROM warga";
$result_warga = $conn->query($sql_warga);
$total_warga = $result_warga->fetch_assoc()['total'];

// Get total bansos
$sql_bansos = "SELECT COUNT(*) as total FROM bansos";
$result_bansos = $conn->query($sql_bansos);
$total_bansos = $result_bansos->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-cards {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 200px;
            text-align: center;
        }
        .card h3 {
            margin-top: 0;
            color: #333;
        }
        .card a {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .card a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_menu.php'; ?>
    <div class="main-content">
        <h1>Selamat Datang di Dashboard Admin</h1>

        <div class="dashboard-cards">
            <div class="card">
                <h3>Kelola Data Warga</h3>
                <p>Total Warga: <?php echo $total_warga; ?></p>
                <a href="data_warga.php">Kelola Warga</a>
            </div>
            <div class="card">
                <h3>Kelola Data Bansos</h3>
                <p>Total Bansos: <?php echo $total_bansos; ?></p>
                <a href="bansos.php">Kelola Bansos</a>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
