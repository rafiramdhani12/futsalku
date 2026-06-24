<?php 
require 'views/includes/header.php'; 

$id_lapangan_default = isset($_GET['id_lapangan']) ? (int)$_GET['id_lapangan'] : 0;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// Kunci utama: Ambil semua data booking yang aktif untuk divalidasi di JavaScript
// Variabel $allBookings ini harus lu kirim dari BookingController@create
$jsBookings = json_encode($allBookings ?? []);
?>

<div class="container py-5">
    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="mb-4">
                <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Form Booking</div>
                <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Pesan Lapangan</h2>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 10px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <form method="POST" action="index.php?action=booking-create">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Pilih Lapangan</label>
                        <select name="id_lapangan" id="id_lapangan" class="form-select" required onchange="renderJadwalDanTotal()">
                            <option value="">-- Pilih Lapangan --</option>
                            <?php if (!empty($availableLapangan)): ?>
                                <?php foreach ($availableLapangan as $l): ?>
                                <option value="<?= $l['id_lapangan'] ?>" data-harga="<?= $l['harga_per_jam'] ?>"
                                    <?= ($id_lapangan_default == $l['id_lapangan']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($l['nama_lapangan']) ?> — Rp <?= number_format($l['harga_per_jam'], 0, ',', '.') ?>/jam
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tanggal Main</label>
                        <input type="date" name="tanggal" id="tanggal_booking" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" onchange="renderJadwalDanTotal()">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required value="08:00" onchange="renderJadwalDanTotal()">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required value="09:00" onchange="renderJadwalDanTotal()">
                        </div>
                    </div>

                    <div id="preview-total" style="background:var(--hijau-muda); border-radius:10px; padding:14px 16px; margin-bottom:20px; display:none;">
                        <div style="font-size:.85rem; color:var(--teks-soft);">Estimasi Total Bayar</div>
                        <div id="total-harga" style="font-size:1.5rem; font-weight:800; color:var(--hijau);"></div>
                        <div id="durasi-info" style="font-size:.8rem; color:var(--teks-soft);"></div>
                    </div>

                    <button type="submit" class="btn btn-hijau w-100 py-2 fw-bold" style="border-radius:10px;">
                        <i class="bi bi-calendar-check me-1"></i> Konfirmasi Booking
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="mb-4">
                <div style="font-size:.8rem; font-weight:700; color:#3b82f6; letter-spacing:1px; text-transform:uppercase;">Live Status</div>
                <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Ketersediaan Jadwal</h2>
            </div>

            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <p class="text-muted small mb-3">Warna <span class="badge bg-danger">Merah</span> menandakan jam tersebut sudah dipesan oleh tim lain pada tanggal yang lu pilih.</p>
                
                <div class="row g-2" id="schedule-slots-container">
                    </div>
            </div>
        </div>

    </div>
</div>

<script>
// Lempar data transaksi booking dari PHP ke JavaScript array
const dataBookings = <?= $jsBookings ?>;

function renderJadwalDanTotal() {
    const idLapangan = document.getElementById('id_lapangan').value;
    const tanggalSelected = document.getElementById('tanggal_booking').value;
    const container = document.getElementById('schedule-slots-container');
    
    if (!idLapangan || !tanggalSelected) {
        container.innerHTML = '<div class="col-12 text-center py-4 text-muted small">Silakan pilih lapangan & tanggal terlebih dahulu.</div>';
        return;
    }

    // 1. GENERATE PAPAN JAM OPERASIONAL (08:00 - 22:00)
    container.innerHTML = '';
    for (let hour = 8; hour < 22; hour++) {
        const timeStringStart = String(hour).padStart(2, '0') + ':00';
        const timeStringEnd = String(hour + 1).padStart(2, '0') + ':00';
        
        // Cek apakah jam ini bentrok dengan data booking di database
        let isBooked = false;
        dataBookings.forEach(b => {
            // KUNCI REFACTOR: Jam ditandai merah HANYA jika pesanan berstatus 'pending' atau 'disetujui'
            const statusAktif = (b.status === 'pending' || b.status === 'disetujui');
            
            if (parseInt(b.id_lapangan) === parseInt(idLapangan) && b.tanggal === tanggalSelected && statusAktif) {
                if (timeStringStart >= b.jam_mulai.substring(0,5) && timeStringStart < b.jam_selesai.substring(0,5)) {
                    isBooked = true;
                }
            }
        });

        // Buat komponen grid kotakan jam
        const col = document.createElement('div');
        col.className = 'col-4 col-sm-3';
        col.innerHTML = `
            <div class="p-2.5 text-center rounded-3 border small fw-bold ${isBooked ? 'bg-danger text-white border-danger' : 'bg-light text-dark'}" style="font-size: 0.8rem;">
                ${timeStringStart} - ${timeStringEnd}
                <div class="fw-normal" style="font-size: 0.7rem; opacity: 0.8;">${isBooked ? 'Booked' : 'Kosong'}</div>
            </div>
        `;
        container.appendChild(col);
    }

    // 2. HITUNG ESTIMASI TOTAL HARGA
    const sel = document.getElementById('id_lapangan');
    const opt = sel.options[sel.selectedIndex];
    const harga = parseInt(opt?.dataset?.harga || 0);
    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    const preview = document.getElementById('preview-total');

    if (!harga || !mulai || !selesai) { preview.style.display='none'; return; }

    const [jm, mm] = mulai.split(':').map(Number);
    const [js, ms] = selesai.split(':').map(Number);
    const durasi = (js * 60 + ms - jm * 60 - mm) / 60;

    if (durasi <= 0) { preview.style.display='none'; return; }

    const total = harga * durasi;
    document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('durasi-info').textContent = durasi + ' jam × Rp ' + harga.toLocaleString('id-ID') + '/jam';
    preview.style.display = 'block';
}

document.addEventListener("DOMContentLoaded", function() {
    renderJadwalDanTotal();
});
</script>

<?php require 'views/includes/footer.php'; ?>