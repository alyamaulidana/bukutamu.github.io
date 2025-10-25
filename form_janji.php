<?php
require_once 'db.php';

$notif = false;
$err_msg = '';

// buat waktu sekarang default untuk input (format HTML datetime-local)
$waktu_sekarang = date('Y-m-d\TH:i');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ambil data form
    $nama       = trim($_POST['nama'] ?? '');
    $alamat     = trim($_POST['alamat'] ?? '');
    $organisasi = trim($_POST['organisasi_tamu'] ?? '');
    $tanggal_raw= $_POST['tanggal_waktu_kunjungan'] ?? '';
    $bertemu    = trim($_POST['bertemu_dengan'] ?? '');
    $keperluan  = trim($_POST['keperluan'] ?? '');

    if ($nama === '' || $tanggal_raw === '') {
        $err_msg = "Nama dan tanggal/waktu harus diisi.";
    } else {
        // konversi dari format HTML (YYYY-MM-DDTHH:MM) ke MySQL DATETIME
        $tanggal_waktu = str_replace('T', ' ', $tanggal_raw) . ':00';

        try {
            $conn->begin_transaction();

            // insert ke tabel tamu
            $stmt = $conn->prepare("INSERT INTO tamu (nama, organisasi, alamat) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $nama, $organisasi, $alamat);
            $stmt->execute();
            $tamu_id = $conn->insert_id;
            $stmt->close();

            // generate token unik
            $token = bin2hex(random_bytes(6)); // 12 karakter hex

            // insert ke tabel janji
            $durasi = ''; // kosong jika form tidak punya durasi
            $status = 'Process';
            $stmt2 = $conn->prepare("INSERT INTO janji (tamu_id, token, tanggal_waktu, durasi, bertemu_dengan, keperluan, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param('issssss', $tamu_id, $token, $tanggal_waktu, $durasi, $bertemu, $keperluan, $status);
            $stmt2->execute();
            $stmt2->close();

            $conn->commit();

            // redirect ke halaman cek janji dengan token agar user langsung melihat entry-nya
            header("Location: cek_janji.php?token=" . urlencode($token));
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $err_msg = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
    $notif = $err_msg === '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Janji - Buku Tamu</title>
  <link rel="stylesheet" href="index.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body>
  <header>
    <img src="./img/smkgiri.png" alt="Logo SMK">
    <h1>SMK PGRI 1 Giri</h1>
  </header>

  <div class="container bg-white p-4 rounded shadow">
    <?php if($notif && !$err_msg): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        Pesan telah dikirim. Anda akan diarahkan ke detail janji.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php elseif($err_msg): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($err_msg) ?></div>
    <?php endif; ?>

    <a href="index.php" class="btn btn-outline-primary btn-sm mb-2"><i class="bi bi-house"></i> Home</a>
    <h3 class="text-danger mt-1">Formulir Janji Tamu</h3>

    <form method="POST" action="">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label"><i class="bi bi-person"></i> Nama</label>
          <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label"><i class="bi bi-geo-alt"></i> Alamat</label>
          <input type="text" class="form-control" name="alamat" placeholder="Alamat" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>">
        </div>
      </div>

      <div class="p-3 rounded" style="background:#f8f9fa; border:1px solid #e0e0e0;">
        <h5 class="mb-3">Detail Kunjungan</h5>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label"><i class="bi bi-building"></i> Nama Organisasi Tamu</label>
            <input type="text" class="form-control" name="organisasi_tamu" placeholder="Nama Organisasi Tamu" value="<?= htmlspecialchars($_POST['organisasi_tamu'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label"><i class="bi bi-calendar-event"></i> Tanggal dan Waktu Kunjungan</label>
            <input type="datetime-local" class="form-control" name="tanggal_waktu_kunjungan" value="<?= htmlspecialchars($_POST['tanggal_waktu_kunjungan'] ?? $waktu_sekarang) ?>" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-12">
            <label class="form-label"><i class="bi bi-person"></i> Bertemu Dengan</label>
            <select class="form-select" name="bertemu_dengan" required>
              <option value="">Pilih Pihak yang Dituju</option>
              <option value="Kepala Sekolah">Kepala Sekolah</option>
              <option value="Wakil Kepala Sekolah">Wakil Kepala Sekolah</option>
              <option value="Sekretaris Sekolah">Sekretaris Sekolah</option>
              <option value="Bendahara Sekolah">Bendahara Sekolah</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="bi bi-clipboard"></i> Keperluan</label>
          <textarea class="form-control" name="keperluan" rows="2" placeholder="Keperluan"><?= htmlspecialchars($_POST['keperluan'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="text-center mb-4 mt-3">
        <button type="submit" class="btn btn-success">Kirim</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
