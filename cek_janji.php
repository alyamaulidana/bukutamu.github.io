<?php
require_once 'db.php';

$hasil = null;
$not_found = false;
$token_input = trim($_GET['token'] ?? '');

if ($token_input !== '') {
    $stmt = $conn->prepare("
        SELECT j.id AS janji_id, j.token, j.tanggal_waktu, j.durasi, j.bertemu_dengan, j.keperluan, j.status,
               t.id AS tamu_id, t.nama, t.organisasi, t.alamat, t.telepon, t.email
        FROM janji j
        LEFT JOIN tamu t ON j.tamu_id = t.id
        WHERE j.token = ?
        LIMIT 1
    ");
    $stmt->bind_param('s', $token_input);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $hasil = $row;
    } else {
        $not_found = true;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Janji - Buku Tamu</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="cek-janji">
    <header style="background:#223c7a; color:#fff; padding:12px 24px; display:flex; align-items:center;">
        <img src="./img/smkgiri.png" alt="Logo" style="height:40px; margin-right:12px;">
        <span style="font-size:1.2rem; font-weight:600;">SMK PGRI 1 GIRI</span>
    </header>
    <div class="container py-4">
        <div class="cek-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="cek-header"><i class="bi bi-search"></i> Cek Janji</div>
                <a href="index.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-house"></i> Home</a>
            </div>
            <form class="row g-2" method="get">
                <div class="col-md-10">
                    <input type="text" name="token" class="form-control cek-token" placeholder="Masukkan guest token Anda" value="<?= htmlspecialchars($token_input) ?>">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary cek-btn w-100" type="submit"><i class="bi bi-search"></i> Cari</button>
                </div>
            </form>
            <?php if($token_input !== '' && $not_found): ?>
                <div class="alert alert-warning mt-3 mb-0 py-2">Token tidak ditemukan.</div>
            <?php endif; ?>
        </div>

        <div class="cek-card">
            <div class="cek-header mb-3"><i class="bi bi-calendar-check"></i> Janji Temu Anda</div>

            <?php if($hasil): ?>
                <div class="cek-detail mb-2">
                    <div class="row">
                        <div class="col-md-2">
                            <span class="cek-status"><?= htmlspecialchars($hasil['status']) ?></span>
                        </div>
                        <div class="col-md-7">
                            <div class="fw-bold"><?= htmlspecialchars($hasil['nama']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($hasil['organisasi']) ?> &nbsp; <i class="bi bi-arrow-right"></i> &nbsp; <?= htmlspecialchars($hasil['bertemu_dengan']) ?></div>
                            <div class="small text-muted mt-1">Keperluan: <?= htmlspecialchars($hasil['keperluan']) ?></div>
                        </div>
                        <div class="col-md-3 text-end">
                            <div class="fw-bold"><?= date('H:i, d M Y', strtotime($hasil['tanggal_waktu'])) ?></div>
                            <div class="small text-muted">Token: <code><?= htmlspecialchars($hasil['token']) ?></code></div>
                        </div>
                    </div>
                    <div class="mt-2 text-end">
                        <a href="#" class="text-decoration-none small">Klik untuk melihat detail lengkap <i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-muted">Silakan masukkan token untuk melihat detail janji kunjungan Anda.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
