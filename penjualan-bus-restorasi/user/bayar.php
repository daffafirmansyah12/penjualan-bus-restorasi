<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_pelanggan();

$uid  = $_SESSION['user_id'];
$tipe = $_GET['tipe'] ?? $_POST['tipe'] ?? '';
$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($tipe === 'pesanan') {
    $t = db_row("SELECT p.*, b.nama AS item FROM pesanan p JOIN bus b ON b.id = p.bus_id WHERE p.id = ? AND p.user_id = ?", "ii", [$id, $uid]);
    $total     = $t ? (float)$t['total_harga'] : 0;
    $bisa      = $t && $t['status'] !== 'batal';
    $alasan    = "Pesanan ini sudah dibatalkan.";
    $judul_tag = "Pesanan #$id";
    $kembali   = '/user/riwayat.php';
} elseif ($tipe === 'restorasi') {
    $t = db_row("SELECT r.*, l.nama_layanan AS item FROM pengajuan_restorasi r JOIN layanan_restorasi l ON l.id = r.layanan_id WHERE r.id = ? AND r.user_id = ?", "ii", [$id, $uid]);
    $total     = ($t && $t['estimasi_biaya'] !== null) ? (float)$t['estimasi_biaya'] : 0;
    $bisa      = $t && $t['estimasi_biaya'] !== null && in_array($t['status'], ['disetujui', 'dikerjakan', 'selesai'], true);
    $alasan    = "Pembayaran restorasi dibuka setelah estimasi biaya kamu setujui.";
    $judul_tag = "Restorasi #$id";
    $kembali   = '/user/restorasi_riwayat.php';
} else {
    redirect('/index.php');
}

if (!$t) {
    set_flash("Data tagihan tidak ditemukan.", "danger");
    redirect('/index.php');
}

$diterima = (float)db_row("SELECT COALESCE(SUM(jumlah_bayar),0) AS s FROM pembayaran WHERE tipe = ? AND referensi_id = ? AND status_verifikasi = 'diterima'", "si", [$tipe, $id])['s'];
$menunggu = (float)db_row("SELECT COALESCE(SUM(jumlah_bayar),0) AS s FROM pembayaran WHERE tipe = ? AND referensi_id = ? AND status_verifikasi = 'menunggu'", "si", [$tipe, $id])['s'];
$sisa = $total - $diterima - $menunggu;
$error = "";
$qris = gambar_pertama('qris');
$metode_aktif = array_filter(METODE_BAYAR, fn($m, $k) => ($k !== 'qris' || $qris) && strpos($m[1], 'ISI-') !== 0, ARRAY_FILTER_USE_BOTH);
$minimal = ($diterima + $menunggu) > 0 ? 1 : min($sisa, ceil($total * DP_MINIMAL));

if (isset($_POST['bayar'])) {
    $jumlah = (float)($_POST['jumlah_bayar'] ?? 0);
    $metode = (string)($_POST['metode'] ?? '');
    if (!$bisa) {
        $error = $alasan;
    } elseif (!isset($metode_aktif[$metode])) {
        $error = "Pilih metode pembayaran.";
    } elseif ($jumlah < $minimal) {
        $error = "Pembayaran minimal " . rupiah($minimal) . ".";
    } elseif ($jumlah <= 0) {
        $error = "Jumlah pembayaran harus lebih dari 0.";
    } elseif ($jumlah > $sisa) {
        $error = "Jumlah melebihi sisa tagihan (" . rupiah($sisa) . ").";
    } else {
        $bukti = upload_gambar($_FILES['bukti'] ?? [], 'bukti_bayar', $error);
        if ($bukti === null) {
            $error = "Bukti pembayaran wajib diunggah.";
        } elseif ($bukti !== false) {
            db_exec("INSERT INTO pembayaran (tipe, referensi_id, jumlah_bayar, metode, bukti_bayar) VALUES (?, ?, ?, ?, ?)",
                    "sidss", [$tipe, $id, $jumlah, $metode, $bukti]);
            set_flash("Pembayaran tercatat. Menunggu verifikasi admin.");
            redirect('/user/bayar.php?tipe=' . $tipe . '&id=' . $id);
        }
    }
}

$riwayat = db_all("SELECT * FROM pembayaran WHERE tipe = ? AND referensi_id = ? ORDER BY id DESC", "si", [$tipe, $id]);

$judul = "Pembayaran";
require_once __DIR__ . '/../includes/header.php';
?>

<nav class="small mb-3"><a href="<?= BASE_URL . $kembali ?>">&laquo; Kembali</a></nav>
<h3 class="mb-3">Pembayaran: <?= e($judul_tag) ?></h3>

<?php $persen = $total > 0 ? min(100, $diterima / $total * 100) : 0;
$persen_tunggu = $total > 0 ? min(100 - $persen, $menunggu / $total * 100) : 0; ?>
<div class="card mb-4 bayar-hero"><div class="card-body">
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <div><small><?= e($t['item']) ?></small><div class="fs-3 fw-bold"><?= rupiah(max(0, $sisa)) ?></div><small>sisa dari <?= rupiah($total) ?></small></div>
        <a class="btn btn-light btn-sm align-self-start" href="<?= BASE_URL ?>/user/invoice.php?tipe=<?= e($tipe) ?>&id=<?= $id ?>">Lihat invoice</a>
    </div>
    <div class="progress mt-3">
        <div class="progress-bar bg-success" style="width:<?= $persen ?>%"></div>
        <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" style="width:<?= $persen_tunggu ?>%"></div>
    </div>
    <small>Terverifikasi <?= rupiah($diterima) ?> · Menunggu <?= rupiah($menunggu) ?></small>
</div></div>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$bisa): ?>
    <div class="alert alert-warning"><?= e($alasan) ?></div>
<?php elseif ($sisa <= 0): ?>
    <div class="alert alert-success">Tagihan lunas atau sedang diverifikasi.</div>
<?php else: ?>
<form method="POST" enctype="multipart/form-data" class="card mb-4"><div class="card-body">
    <?= csrf_field() ?>
    <input type="hidden" name="tipe" value="<?= e($tipe) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <h5>1. Pilih skema</h5>
    <div class="d-flex flex-wrap gap-2 mb-2">
        <?php if ($minimal > 1 && $minimal < $sisa): ?><button type="button" class="btn btn-outline-danger skema" data-n="<?= (int)$minimal ?>">DP <?= DP_MINIMAL * 100 ?>%</button><?php endif; ?>
        <?php foreach ([3, 6] as $x): $c = ceil($sisa / $x); if ($c >= $minimal): ?>
            <button type="button" class="btn btn-outline-danger skema" data-n="<?= (int)$c ?>">Bagi <?= $x ?> termin</button>
        <?php endif; endforeach; ?>
        <button type="button" class="btn btn-outline-danger skema active" data-n="<?= (int)$sisa ?>">Lunas</button>
    </div>
    <input type="number" id="jumlah" name="jumlah_bayar" class="form-control" min="<?= (int)$minimal ?>" max="<?= (int)$sisa ?>" value="<?= (int)$sisa ?>" required>
    <div class="form-text mb-3">Minimal <?= rupiah($minimal) ?>. Termin dibayar manual, satu per satu.</div>

    <h5>2. Pilih metode</h5>
    <div class="row g-2 mb-3">
        <?php foreach ($metode_aktif as $k => $m): ?>
        <div class="col-6 col-md-3"><label class="metode">
            <input type="radio" name="metode" value="<?= $k ?>" data-no="<?= e($m[1]) ?>" required>
            <span><b><?= $m[2] ?></b><?= e($m[0]) ?></span>
        </label></div>
        <?php endforeach; ?>
    </div>

    <div id="instruksi" class="alert alert-light border d-none">
        <div>Bayar tepat <b id="nominal"></b></div>
        <div id="rek">ke <b class="fs-5" id="no"></b> a.n. <?= e(APP_NAME) ?>
            <button type="button" id="salin" class="btn btn-sm btn-outline-dark">Salin</button></div>
        <?php if ($qris): ?><img id="qr" src="<?= e($qris) ?>" alt="QRIS" class="d-none mt-2" style="max-width:220px"><?php endif; ?>
    </div>

    <div id="unggah">
        <h5>3. Unggah bukti</h5>
        <input type="file" id="bukti" name="bukti" class="form-control" accept="image/jpeg,image/png,image/webp" required>
        <div class="form-text">Klik atau seret gambar ke sini, maks 2 MB.</div>
        <img id="pratinjau" alt="Pratinjau bukti" class="d-none mt-2" style="max-height:180px">
    </div>
    <button name="bayar" class="btn btn-danger mt-3">Konfirmasi Pembayaran</button>
</div></form>
<script>
(() => {
    const $ = i => document.getElementById(i), j = $('jumlah');
    const tombol = document.querySelectorAll('.skema');
    const nominal = () => $('nominal').textContent = 'Rp ' + Number(j.value).toLocaleString('id-ID');
    tombol.forEach(b => b.onclick = () => {
        tombol.forEach(x => x.classList.toggle('active', x === b));
        j.value = b.dataset.n; nominal();
    });
    j.oninput = () => { tombol.forEach(x => x.classList.remove('active')); nominal(); };
    document.querySelectorAll('[name=metode]').forEach(r => r.onchange = () => {
        const v = r.value;
        $('instruksi').classList.remove('d-none');
        $('rek').classList.toggle('d-none', !r.dataset.no);
        $('no').textContent = r.dataset.no;
        $('qr')?.classList.toggle('d-none', v !== 'qris');
        nominal();
    });
    $('salin').onclick = () => navigator.clipboard?.writeText($('no').textContent).then(() => $('salin').textContent = 'Tersalin ✓');
    $('bukti').onchange = e => {
        const f = e.target.files[0];
        $('pratinjau').classList.toggle('d-none', !f);
        if (f) $('pratinjau').src = URL.createObjectURL(f);
    };
})();
</script>
<?php endif; ?>

<div>
        <h5>Riwayat Pembayaran</h5>
        <?php if (!$riwayat): ?>
            <p class="text-muted">Belum ada pembayaran.</p>
        <?php else: ?>
            <table class="table table-bordered align-middle">
                <thead class="table-light"><tr><th>Tanggal</th><th>Jumlah</th><th>Metode / Bukti</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td><?= tgl($r['tanggal']) ?></td>
                        <td><?= rupiah($r['jumlah_bayar']) ?></td>
                        <td><?= e(METODE_BAYAR[$r['metode']][0] ?? $r['metode']) ?><?php if ($r['bukti_bayar']): ?> · <a href="<?= e(img_url('bukti_bayar', $r['bukti_bayar'])) ?>" target="_blank">Lihat</a><?php endif; ?></td>
                        <td><?= status_badge($r['status_verifikasi']) ?><div class="small text-muted"><?= e($r['catatan']) ?></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
