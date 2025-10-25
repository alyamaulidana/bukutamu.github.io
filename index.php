<?php
// Status kunjungan 
$status_kunjungan = [
    "Done" => 1,
    "Approved" => 5,
    "Pending" => 8,
    "Declined" => 2,
    "Process" => 0
];

// Data dummy awal
$daftar_tamu = [
    ["nama" => "Tamu 1", "organisasi" => "Organisasi 1", "waktu" => "09:00 - 10:00", "tanggal" => "11 Nov 2024"],
    ["nama" => "Tamu 2", "organisasi" => "Organisasi 2", "waktu" => "09:00 - 10:00", "tanggal" => "11 Nov 2024"],
    ["nama" => "Tamu 3", "organisasi" => "Organisasi 3", "waktu" => "09:00 - 10:00", "tanggal" => "11 Nov 2024"],
    ["nama" => "Tamu 4", "organisasi" => "Organisasi 4", "waktu" => "09:00 - 10:00", "tanggal" => "11 Nov 2024"],
];

// Tambah data tamu dari form_janji.php jika ada POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama       = $_POST['nama'] ?? '';
    $organisasi = $_POST['organisasi'] ?? '';
    $tanggal    = $_POST['tanggal'] ?? '';
    $durasi     = $_POST['durasi'] ?? '';
    
    // ambil jam dari durasi
    $waktu = $durasi != '' ? $durasi : "Tidak ditentukan";
    
    $daftar_tamu[] = [
        "nama" => $nama,
        "organisasi" => $organisasi,
        "waktu" => $waktu,
        "tanggal" => $tanggal
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Buku Tamu - SMK PGRI 1 Giri</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<?php include 'loader.php'; ?>

<header>
    <img src="./img/smkgiri.png" alt="Logo SMK">
    <h1>SMK PGRI 1 Giri</h1>
    <button><a href="login.php" class="btn btn-danger" style="margin-left:auto; margin-right:10px; ">Logout</button></a>
</header>

<div class="banner">
    <div class="banner-overlay">
        <h2>Selamat datang di aplikasi buku tamu daring</h2>
        <p>Semoga harimu cerah selalu</p>
    </div>
</div>

<div class="buttons">
    <a href="form_janji.php"><button class="buat">Buat Janji</button></a>
    <a href="cek_janji.php"><button class="cek">Cek Janji</button></a>
</div>

<div class="status">
    <?php foreach($status_kunjungan as $key => $value): ?>
        <div>
            <strong><?= $key ?></strong><br>
            <?= $value ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="daftar-tamu">
    <?php foreach($daftar_tamu as $tamu): ?>
        <div class="tamu">
            <div>
                <strong><?= htmlspecialchars($tamu['nama']) ?></strong><br>
                <?= htmlspecialchars($tamu['organisasi']) ?>
            </div>
            <div>
                <?= htmlspecialchars($tamu['waktu']) ?><br>
                <?= htmlspecialchars($tamu['tanggal']) ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
