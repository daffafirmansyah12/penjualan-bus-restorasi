<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();

function hitung($sql) {
    $r = db_row($sql);
    return $r ? (float)array_values($r)[0] : 0;
}

$masuk = ['pesanan' => 0, 'restorasi' => 0];
foreach (db_all("SELECT tipe, SUM(jumlah_bayar) AS total FROM pembayaran WHERE status_verifikasi = 'diterima' GROUP BY tipe") as $m) {
    $masuk[$m['tipe']] = (float)$m['total'];
}

$angka = [
    ['Pelanggan', hitung("SELECT COUNT(*) FROM users WHERE role = 'pelanggan'"), 'user'],
    ['Jenis bus', hitung("SELECT COUNT(*) FROM bus"), 'bus'],
    ['Pesanan', hitung("SELECT COUNT(*) FROM pesanan"), 'pesanan'],
    ['Restorasi', hitung("SELECT COUNT(*) FROM pengajuan_restorasi"), 'restorasi'],
];

$tugas = array_filter([
    [hitung("SELECT COUNT(*) FROM pembayaran WHERE status_verifikasi = 'menunggu'"), 'pembayaran belum diverifikasi', 'Periksa', 'pembayaran/index.php?status=menunggu'],
    [hitung("SELECT COUNT(*) FROM pesanan WHERE status = 'menunggu'"), 'pesanan belum dikonfirmasi', 'Konfirmasi', 'pesanan/index.php?status=menunggu'],
    [hitung("SELECT COUNT(*) FROM pengajuan_restorasi WHERE status = 'menunggu_survei'"), 'restorasi belum disurvei', 'Jadwalkan', 'restorasi/index.php'],
], fn($t) => $t[0] > 0);

$terbaru = db_all("SELECT p.id, p.tanggal, p.total_harga, p.status, u.nama AS pelanggan, b.nama AS bus, b.gambar,
                     (SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran WHERE tipe = 'pesanan' AND referensi_id = p.id AND status_verifikasi = 'diterima') AS terbayar
                   FROM pesanan p JOIN users u ON u.id = p.user_id JOIN bus b ON b.id = p.bus_id
                   ORDER BY p.id DESC LIMIT 5");

// Foto latar samar (sama dengan beranda): uploads/latar/
$latar_url = null;
$latar = glob(__DIR__ . '/../uploads/latar/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
if ($latar) { sort($latar); $latar_url = img_url('latar', basename($latar[0])); }
$body_class = 'admin-latar';

$judul = "Dashboard Admin";
require_once __DIR__ . '/../includes/header.php';
$menu_aktif = 'dashboard';
require_once __DIR__ . '/../includes/admin_menu.php';
$admin = BASE_URL . '/admin/';
?>
<style>
.dsb { background: #fff; border: 1px solid #e4e4e4; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
.dsb-atas { display: grid; grid-template-columns: 3fr 2fr; }
.dsb-atas > div { padding: 24px; }
.dsb-atas > div + div { border-left: 4px solid var(--merah, #dd3333); background: #fdf7f6; }
.dsb-label { color: #777; }
.dsb-uang { font-size: clamp(28px, 4vw, 44px); font-weight: 700; letter-spacing: -1px; margin: 4px 0 16px; }
.dsb-rinci { display: flex; gap: 32px; flex-wrap: wrap; }
.dsb-rinci b { display: block; font-size: 16px; }
.dsb-tugas { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #eedcda; color: inherit; }
.dsb-tugas span:last-child { color: var(--merah, #dd3333); font-weight: 600; white-space: nowrap; }
.dsb-angka { display: grid; grid-template-columns: repeat(4, 1fr); }
.dsb-angka a { padding: 14px 24px; color: inherit; }
.dsb-angka a + a { border-left: 1px solid #e4e4e4; }
.dsb-angka a:hover { background: #f6f6f6; }
.dsb-angka b { font-size: 22px; margin-right: 8px; }
.dsb-tabel td, .dsb-tabel th { padding: 12px 20px; border-bottom: 1px solid #eee; vertical-align: middle; }
.dsb-tabel th { color: #777; font-weight: 400; }
.dsb-foto { width: 64px; height: 44px; object-fit: cover; margin-right: 12px; }
@media (max-width: 768px) {
    .dsb-atas { grid-template-columns: 1fr; }
    .dsb-angka { grid-template-columns: 1fr 1fr; }
}
</style>

<h3 class="mb-3">Ringkasan <small class="text-muted fs-6">per <?= date('d/m/Y') ?></small></h3>

<div class="dsb">
    <div class="dsb-atas">
        <div>
            <div class="dsb-label">Pendapatan terverifikasi</div>
            <div class="dsb-uang"><?= rupiah(array_sum($masuk)) ?></div>
            <div class="dsb-rinci">
                <div><span class="dsb-label">Penjualan bus</span><b><?= rupiah($masuk['pesanan']) ?></b></div>
                <div><span class="dsb-label">Jasa restorasi</span><b><?= rupiah($masuk['restorasi']) ?></b></div>
            </div>
        </div>
        <div>
            <h5>Perlu ditindak</h5>
            <?php foreach ($tugas as [$n, $teks, $aksi, $url]): ?>
                <a class="dsb-tugas" href="<?= $admin . $url ?>"><span><b><?= (int)$n ?></b> <?= $teks ?></span><span><?= $aksi ?> &rarr;</span></a>
            <?php endforeach; ?>
            <?php if (!$tugas): ?><p class="dsb-label mb-0">Tidak ada yang perlu ditindak.</p><?php endif; ?>
        </div>
    </div>
</div>

<div class="dsb dsb-angka">
    <?php foreach ($angka as [$label, $n, $folder]): ?>
        <a href="<?= $admin . $folder ?>/index.php"><b><?= (int)$n ?></b><?= $label ?></a>
    <?php endforeach; ?>
</div>

<div class="dsb">
    <div class="d-flex justify-content-between align-items-center p-3">
        <h5 class="mb-0">Pesanan terbaru</h5>
        <a href="<?= $admin ?>pesanan/index.php">Lihat semua &rarr;</a>
    </div>
    <div class="table-responsive">
    <table class="w-100 dsb-tabel">
        <tr><th>Bus</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th></tr>
        <?php foreach ($terbaru as $p): $sisa = $p['total_harga'] - $p['terbayar']; ?>
        <tr>
            <td><div class="d-flex align-items-center">
                <?php if ($p['gambar']): ?><img class="dsb-foto" src="<?= e(img_url('bus', $p['gambar'])) ?>" alt=""><?php endif; ?>
                <div><b><?= e($p['bus']) ?></b><div class="dsb-label">#<?= (int)$p['id'] ?> · <?= tgl($p['tanggal']) ?></div></div>
            </div></td>
            <td><?= e($p['pelanggan']) ?></td>
            <td><?= rupiah($p['total_harga']) ?></td>
            <td><?php if ($p['status'] === 'batal'): ?>-<?php elseif ($sisa <= 0): ?><span class="text-success fw-bold">Lunas</span><?php else: ?>Sisa <?= rupiah($sisa) ?><?php endif; ?></td>
            <td><?= status_badge($p['status']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$terbaru): ?><tr><td colspan="5" class="dsb-label">Belum ada pesanan.</td></tr><?php endif; ?>
    </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
