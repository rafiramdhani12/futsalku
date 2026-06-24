<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'FutsalKu' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --hijau: #16a34a;
            --hijau-tua: #15803d;
            --hijau-muda: #dcfce7;
            --abu: #f8fafc;
            --teks: #0f172a;
            --teks-soft: #64748b;
            --border: #e2e8f0;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--abu); color: var(--teks); }

        /* NAVBAR */
        .navbar { background: #fff; border-bottom: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .navbar-brand { font-weight: 800; color: var(--hijau) !important; font-size: 1.3rem; letter-spacing: -0.5px; }
        .navbar-brand span { color: var(--teks); }
        .nav-link { font-weight: 500; color: var(--teks-soft) !important; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: var(--hijau) !important; }

        /* BUTTONS */
        .btn-hijau { background: var(--hijau); color: #fff; border: none; font-weight: 600; }
        .btn-hijau:hover { background: var(--hijau-tua); color: #fff; }
        .btn-outline-hijau { border: 2px solid var(--hijau); color: var(--hijau); font-weight: 600; background: transparent; }
        .btn-outline-hijau:hover { background: var(--hijau); color: #fff; }

        /* CARD */
        .card { border: 1px solid var(--border); border-radius: 14px; box-shadow: none; }
        .card-header { background: #fff; border-bottom: 1px solid var(--border); font-weight: 700; border-radius: 14px 14px 0 0 !important; }

        /* BADGE STATUS */
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-disetujui { background: #dcfce7; color: #166534; }
        .badge-selesai { background: #dbeafe; color: #1e40af; }
        .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
        .badge-tersedia { background: #dcfce7; color: #166534; }
        .badge-maintenance { background: #fee2e2; color: #991b1b; }
        .badge-status { padding: 4px 10px; border-radius: 99px; font-size: .78rem; font-weight: 600; }

        /* FOOTER */
        footer { border-top: 1px solid var(--border); margin-top: 60px; }

        /* ALERT */
        .alert { border-radius: 10px; border: none; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php?action=dashboard">⚽ Futsal<span>Ku</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php?action=dashboard">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?action=lapangan">Daftar Lapangan</a></li>
                
                <?php if (AuthMiddleware::isLoggedIn()): ?>
                <li class="nav-item"><a class="nav-link" href="index.php?action=booking">Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?action=pembayaran">Riwayat</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (AuthMiddleware::isLoggedIn()): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=users"><i class="bi bi-speedometer2"></i> daftar pelanggan  </a></li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?action=profil"><i class="bi bi-person-gear"></i> Edit Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?action=logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-outline-hijau me-2" href="index.php?action=login">Login</a></li>
                    <li class="nav-item"><a class="btn btn-hijau" href="index.php?action=register">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>