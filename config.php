<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uji_kolaborasi";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Database created successfully or already exists
} else {
    echo "Error creating database: " . $conn->error;
}

// Select database
$conn->select_db($dbname);

// Create warga table if not exists
$table_sql = "CREATE TABLE IF NOT EXISTS warga (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no VARCHAR(50) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    rt_rw VARCHAR(50) NOT NULL,
    no_hp VARCHAR(20) NOT NULL
)";

    // Function to check if column exists
    function columnExists($conn, $table, $column) {
        $result = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
        return $result->num_rows > 0;
    }

    if ($conn->query($table_sql) === TRUE) {
        // Table created successfully or already exists
        // Update columns to new structure
        if (columnExists($conn, 'warga', 'no')) {
            $conn->query("ALTER TABLE warga CHANGE COLUMN no NIK VARCHAR(50) NOT NULL");
        }
        if (columnExists($conn, 'warga', 'nama')) {
            $conn->query("ALTER TABLE warga CHANGE COLUMN nama Nama_lengkap VARCHAR(100) NOT NULL");
        }
        if (!columnExists($conn, 'warga', 'Jenis_kelamin')) {
            $conn->query("ALTER TABLE warga ADD COLUMN Jenis_kelamin VARCHAR(10)");
        }
        if (!columnExists($conn, 'warga', 'TTL')) {
            $conn->query("ALTER TABLE warga ADD COLUMN TTL VARCHAR(150)");
        }
        if (!columnExists($conn, 'warga', 'Alamat_lengkap') && columnExists($conn, 'warga', 'rt_rw')) {
            $conn->query("ALTER TABLE warga CHANGE COLUMN rt_rw Alamat_lengkap VARCHAR(255) NOT NULL");
        }
        if (!columnExists($conn, 'warga', 'Nomor_KK')) {
            $conn->query("ALTER TABLE warga ADD COLUMN Nomor_KK VARCHAR(50)");
        }
        if (!columnExists($conn, 'warga', 'Agama')) {
            $conn->query("ALTER TABLE warga ADD COLUMN Agama VARCHAR(20)");
        }
        if (columnExists($conn, 'warga', 'no_hp')) {
            $conn->query("ALTER TABLE warga CHANGE COLUMN no_hp Nomor_HP VARCHAR(20) NOT NULL");
        }

        // Optionally, combine tempat_lahir and tanggal_lahir into TTL if columns exist
        if (columnExists($conn, 'warga', 'tempat_lahir') && columnExists($conn, 'warga', 'tanggal_lahir')) {
            $conn->query("UPDATE warga SET TTL = CONCAT(tempat_lahir, ', ', DATE_FORMAT(tanggal_lahir, '%d-%m-%Y')) WHERE TTL IS NULL OR TTL = ''");
        }

        // Drop old columns if they are no longer needed
        $conn->query("ALTER TABLE warga DROP COLUMN IF EXISTS tempat_lahir");
        $conn->query("ALTER TABLE warga DROP COLUMN IF EXISTS tanggal_lahir");

} else {
    echo "Error creating table: " . $conn->error;
}

// Create users table if not exists
$user_table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($user_table_sql) === TRUE) {
    // Check if default user exists
    $check_user = "SELECT id FROM users WHERE username='admin'";
    $result = $conn->query($check_user);
    if ($result->num_rows == 0) {
        // Insert default user
        $insert_user = "INSERT INTO users (username, password) VALUES ('admin', MD5('admin'))";
        $conn->query($insert_user);
    }
} else {
    echo "Error creating users table: " . $conn->error;
}

// Create bansos table if not exists
$bansos_table_sql = "CREATE TABLE IF NOT EXISTS bansos (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    warga_id INT(6) UNSIGNED NOT NULL,
    jenis_bansos VARCHAR(100) NOT NULL,
    tanggal_pemberian DATE NOT NULL,
    jumlah VARCHAR(100) NOT NULL,
    keterangan TEXT,
    FOREIGN KEY (warga_id) REFERENCES warga(id) ON DELETE CASCADE
)";

if ($conn->query($bansos_table_sql) === TRUE) {
    // Table created successfully or already exists
    // Alter jumlah to VARCHAR if it's still DECIMAL
    $alter_sql = "ALTER TABLE bansos MODIFY jumlah VARCHAR(100)";
    $conn->query($alter_sql); // Ignore error if already VARCHAR
} else {
    echo "Error creating bansos table: " . $conn->error;
}
?>
