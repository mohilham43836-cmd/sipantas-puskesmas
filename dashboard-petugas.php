<?php
// File: dashboard-petugas.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'petugas') {
    echo "<script>alert('Akses khusus Petugas!'); window.location.href = 'login.html';</script>";
    exit;
}

require_once 'api/koneksi.php';

$klaster_filter = $_GET['klaster_id'] ?? '';

// Ambil daftar klaster untuk filter
$klasters = $pdo->query("SELECT id, nama_klaster FROM klaster ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

// Statistik antrean hari ini
$total_menunggu  = $pdo->query("SELECT COUNT(*) FROM antrean WHERE tanggal = CURDATE() AND status = 'menunggu'")->fetchColumn();
$total_dipanggil = $pdo->query("SELECT COUNT(*) FROM antrean WHERE tanggal = CURDATE() AND status = 'dipanggil'")->fetchColumn();
$total_selesai   = $pdo->query("SELECT COUNT(*) FROM antrean WHERE tanggal = CURDATE() AND status = 'selesai'")->fetchColumn();

// Ambil antrean yang sedang dipanggil sekarang
$sedang_dipanggil = $pdo->query("
    SELECT a.*, u.nama AS nama_warga, k.nama_klaster, l.klaster_id 
    FROM antrean a 
    JOIN users u ON a.user_id = u.id 
    JOIN layanan l ON a.layanan_id = l.id 
    JOIN klaster k ON l.klaster_id = k.id 
    WHERE a.tanggal = CURDATE() AND a.status = 'dipanggil' 
    ORDER BY a.id DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

// Query daftar antrean hari ini
$sql = "
    SELECT a.*, u.nama AS nama_warga, k.nama_klaster, l.klaster_id 
    FROM antrean a 
    JOIN users u ON a.user_id = u.id 
    JOIN layanan l ON a.layanan_id = l.id 
    JOIN klaster k ON l.klaster_id = k.id 
    WHERE a.tanggal = CURDATE()
";
$params = [];

if (!empty($klaster_filter)) {
    $sql .= " AND l.klaster_id = :klaster_id";
    $params[':klaster_id'] = (int) $klaster_filter;
}

$sql .= " ORDER BY FIELD(a.status, 'dipanggil', 'menunggu', 'selesai'), a.nomor_antrean ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftar_antrean = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIPANTAS</title>
    <link rel="stylesheet" href="css/dashboard-admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .call-banner {
            background: linear-gradient(135deg, #008037, #00a848);
            color: #fff;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .call-number {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .btn-panggil {
            background: #f59e0b;
            color: #fff;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-selesai {
            background: #008037;
            color: #fff;
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }
        .badge-dipanggil {
            background: #fef3c7;
            color: #b45309;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="gambar/logo-puskesmas.png" alt="Logo">
            <div>
                <h2>SIPANTAS</h2>
                <p>Puskesmas Sei Taiwan</p>
            </div>
        </div>
        <div class="sidebar-menu">
            <div class="menu-category">Menu Petugas</div>
            <a href="dashboard-petugas.php" class="active"><i class="fa-solid fa-bullhorn"></i> Pemanggilan Antrean</a>
        </div>
        <div class="sidebar-footer">
            <a href="api/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </aside>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title">
                <h2>Dashboard Petugas</h2>
                <p>Panggil nomor antrean dan perbarui status pelayanan pasien hari ini</p>
            </div>
            <div class="header-user">
                <span><i class="fa-regular fa-calendar"></i> <?php echo date('d F Y'); ?></span>
                <div class="user-profile">
                    <i class="fa-solid fa-user-nurse" style="color: #008037;"></i>
                    <span><strong><?php echo htmlspecialchars($_SESSION['nama'] ?? $_SESSION['username']); ?></strong></span>
                </div>
            </div>
        </header>

        <div class="container-body">
            <!-- Panel Nomor Sedang Dipanggil -->
            <div class="call-banner">
                <div>
                    <small style="opacity: 0.9;">NOMOR ANTREAN SEDANG DIPANGGIL</small>
                    <?php if ($sedang_dipanggil): ?>
                        <div class="call-number">
                            K<?php echo $sedang_dipanggil['klaster_id'] . '-' . sprintf('%03d', $sedang_dipanggil['nomor_antrean']); ?>
                        </div>
                        <p style="margin-top: 4px;">
                            Pasien: <strong><?php echo htmlspecialchars($sedang_dipanggil['nama_warga']); ?></strong> | 
                            <?php echo htmlspecialchars($sedang_dipanggil['nama_klaster']); ?> 
                            (<?php echo htmlspecialchars($sedang_dipanggil['jenis_kunjungan'] ?? 'Umum'); ?>)
                        </p>
                    <?php else: ?>
                        <div class="call-number">-</div>
                        <p style="margin-top: 4px;">Belum ada nomor antrean yang sedang dipanggil.</p>
                    <?php endif; ?>
                </div>
                <?php if ($sedang_dipanggil): ?>
                    <form method="POST" action="api/proses-petugas.php">
                        <input type="hidden" name="antrean_id" value="<?php echo (int) $sedang_dipanggil['id']; ?>">
                        <input type="hidden" name="aksi" value="selesai">
                        <button type="submit" class="btn-selesai" style="background: #fff; color: #008037; padding: 10px 18px;">
                            <i class="fa-solid fa-check-double"></i> Tandai Selesai Dilayani
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Statistik Ringkas -->
            <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
                <div class="stat-card">
                    <div class="stat-header">
                        <span>Menunggu</span>
                        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                    </div>
                    <h3><?php echo $total_menunggu; ?></h3>
                    <small>Belum dipanggil</small>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span>Sedang Dipanggil</span>
                        <div class="stat-icon"><i class="fa-solid fa-volume-high"></i></div>
                    </div>
                    <h3><?php echo $total_dipanggil; ?></h3>
                    <small>Di loket / poli</small>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span>Selesai</span>
                        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                    </div>
                    <h3><?php echo $total_selesai; ?></h3>
                    <small>Sudah dilayani</small>
                </div>
            </div>

            <!-- Tabel Antrean Hari Ini -->
            <div class="card-section">
                <div class="card-header-flex" style="margin-bottom: 15px;">
                    <h3>Daftar Antrean Hari Ini</h3>
                    <form method="GET" style="display: flex; gap: 8px; align-items: center;">
                        <select name="klaster_id" class="form-input" onchange="this.form.submit()">
                            <option value="">Semua Klaster</option>
                            <?php foreach ($klasters as $k): ?>
                                <option value="<?php echo $k['id']; ?>" <?php echo ($klaster_filter == $k['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($k['nama_klaster']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Antrean</th>
                                <th>Nama Pasien</th>
                                <th>Klaster</th>
                                <th>Jenis Kartu</th>
                                <th>Status</th>
                                <th>Aksi Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftar_antrean)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 20px;">Belum ada antrean untuk hari ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftar_antrean as $row): 
                                    $kode = 'K' . $row['klaster_id'] . '-' . sprintf('%03d', $row['nomor_antrean']);
                                    $jenis = $row['jenis_kunjungan'] ?? 'Umum';
                                    $noBpjs = $row['no_bpjs'] ?? '';
                                ?>
                                    <tr>
                                        <td><strong><?php echo $kode; ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama_warga']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_klaster']); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($jenis); ?></strong>
                                            <?php if ($jenis === 'BPJS' && !empty($noBpjs)): ?>
                                                <br><small><?php echo htmlspecialchars($noBpjs); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo htmlspecialchars($row['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] === 'menunggu'): ?>
                                                <form method="POST" action="api/proses-petugas.php" style="display:inline;">
                                                    <input type="hidden" name="antrean_id" value="<?php echo (int) $row['id']; ?>">
                                                    <input type="hidden" name="aksi" value="panggil">
                                                    <button type="submit" class="btn-panggil">
                                                        <i class="fa-solid fa-bullhorn"></i> Panggil
                                                    </button>
                                                </form>
                                            <?php elseif ($row['status'] === 'dipanggil'): ?>
                                                <form method="POST" action="api/proses-petugas.php" style="display:inline;">
                                                    <input type="hidden" name="antrean_id" value="<?php echo (int) $row['id']; ?>">
                                                    <input type="hidden" name="aksi" value="selesai">
                                                    <button type="submit" class="btn-selesai">
                                                        <i class="fa-solid fa-check"></i> Selesai
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #64748b; font-size: 13px;"><i class="fa-solid fa-check-double"></i> Tuntas</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>