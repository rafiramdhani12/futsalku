<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin - FutsalKu' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --hijau: #16a34a; --hijau-tua: #15803d; --hijau-muda: #dcfce7;
            --sidebar: #0f172a; --sidebar-hover: #1e293b;
            --abu: #f8fafc; --teks: #0f172a; --teks-soft: #64748b; --border: #e2e8f0;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--abu); display: flex; min-height: 100vh; }

        /* SIDEBAR */
        #sidebar {
            width: 240px; min-height: 100vh; background: var(--sidebar);
            position: fixed; top: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
        }
        .sidebar-brand { padding: 20px 20px 16px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-brand a { color: #fff; font-weight: 800; font-size: 1.15rem; text-decoration: none; letter-spacing: -.5px; }
        .sidebar-brand span { color: #22c55e; }
        .sidebar-nav { padding: 12px 0; flex: 1; }
        .sidebar-label { font-size: .68rem; font-weight: 700; color: rgba(255,255,255,.3); letter-spacing: 1.5px; text-transform: uppercase; padding: 8px 20px 4px; }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px; color: rgba(255,255,255,.65); text-decoration: none;
            font-size: .88rem; font-weight: 500; transition: all .15s; border-radius: 0;
        }
        .sidebar-link:hover, .sidebar-link.active { background: var(--sidebar-hover); color: #fff; }
        .sidebar-link.active { border-left: 3px solid #22c55e; }
        .sidebar-link i { width: 18px; text-align: center; font-size: 1rem; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-footer a { color: rgba(255,255,255,.5); text-decoration: none; font-size: .83rem; }
        .sidebar-footer a:hover { color: #fff; }

        /* MAIN */
        #main { margin-left: 240px; flex: 1; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid var(--border); padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .topbar-title { font-weight: 800; font-size: 1.15rem; letter-spacing: -.3px; }
        .content { padding: 28px 24px; }

        /* CARDS */
        .stat-card { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
        .card { border: 1px solid var(--border); border-radius: 12px; box-shadow: none; }
        .card-header { background: #fff; border-bottom: 1px solid var(--border); font-weight: 700; padding: 14px 20px; }

        /* TABLE */
        .table { font-size: .88rem; }
        .table th { font-weight: 700; color: var(--teks-soft); font-size: .78rem; text-transform: uppercase; letter-spacing: .5px; border-color: var(--border); }
        .table td { border-color: var(--border); vertical-align: middle; }

        /* BADGE */
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-disetujui { background: #dcfce7; color: #166534; }
        .badge-selesai { background: #dbeafe; color: #1e40af; }
        .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
        .badge-tersedia { background: #dcfce7; color: #166534; }
        .badge-maintenance { background: #fee2e2; color: #991b1b; }
        .badge-lunas { background: #dcfce7; color: #166534; }
        .badge-menunggu { background: #fef3c7; color: #92400e; }
        .badge-gagal { background: #fee2e2; color: #991b1b; }
        .badge-status { padding: 3px 10px; border-radius: 99px; font-size: .75rem; font-weight: 600; }

        .btn-hijau { background: var(--hijau); color: #fff; border: none; font-weight: 600; }
        .btn-hijau:hover { background: var(--hijau-tua); color: #fff; }
        .alert { border-radius: 10px; border: none; }

        @media (max-width: 768px) {
            #sidebar { width: 0; overflow: hidden; }
            #main { margin-left: 0; }
        }
    </style>
</head>
<body>
<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-brand"><a href="index.php">⚽ Futsal<span>Ku</span></a></div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu</div>
        <a href="index.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <div class="sidebar-label mt-2">Kelola</div>
        <a href="lapangan.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'lapangan.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-3x3-gap"></i> Data Lapangan
        </a>
        <a href="booking.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'booking.php' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Data Booking
        </a>
        <a href="user.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'user.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Data User
        </a>
        <a href="pembayaran.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'pembayaran.php' ? 'active' : '' ?>">
            <i class="bi bi-credit-card"></i> Pembayaran
        </a>
        <a href="laporan.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF']) === 'laporan.php' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i> Laporan
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="color:rgba(255,255,255,.4); font-size:.78rem; margin-bottom:6px;">Login sebagai</div>
        <div style="color:#fff; font-weight:600; font-size:.88rem;"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></div>
        <a href="../logout.php" class="mt-2 d-block"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</div>
<!-- MAIN -->
<div id="main">
<div class="topbar">
    <div class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></div>
    <a href="../index.php" style="font-size:.85rem; color:var(--teks-soft); text-decoration:none;"><i class="bi bi-house"></i> Lihat Website</a>
</div>
<div class="content">
