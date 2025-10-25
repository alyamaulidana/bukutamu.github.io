<?php
// Jalankan sekali lewat browser: http://localhost/project/init_db.php
$host = 'localhost';
$user = 'root';
$pass = ''; // ubah jika perlu
$db   = 'buku_tamu';

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_error) {
    die('Koneksi gagal: ' . $mysqli->connect_error);
}
$mysqli->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$mysqli->select_db($db);

$queries = [

"CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;",

"CREATE TABLE IF NOT EXISTS tamu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  organisasi VARCHAR(150),
  alamat VARCHAR(255),
  telepon VARCHAR(50),
  email VARCHAR(120),
  nik VARCHAR(50),
  ktp_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;",

"CREATE TABLE IF NOT EXISTS janji (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tamu_id INT NULL,
  token VARCHAR(64) UNIQUE,
  tanggal_waktu DATETIME,
  durasi VARCHAR(50),
  bertemu_dengan VARCHAR(150),
  keperluan TEXT,
  status ENUM('Done','Approved','Pending','Declined','Process') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (tamu_id) REFERENCES tamu(id) ON DELETE SET NULL
) ENGINE=InnoDB;"
];

foreach ($queries as $q) {
    $mysqli->query($q);
}

// buat akun admin default jika belum ada
$adminUser = 'admin';
$adminPass = 'admin123';
$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param('s', $adminUser);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $hash = password_hash($adminPass, PASSWORD_DEFAULT);
    $ins = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $ins->bind_param('ss', $adminUser, $hash);
    $ins->execute();
    $ins->close();
    echo "Admin dibuat: admin / admin123 (ubah segera)<br>";
} else {
    echo "Admin sudah ada.<br>";
}
$stmt->close();

echo "Inisialisasi selesai.";
$mysqli->close();
?>