<?php
require_once __DIR__ . '/../includes/auth_check.php';

$q    = trim($_GET['q'] ?? '');
$kat  = (int)($_GET['kategori'] ?? 0);
$hmin = ($_GET['harga_min'] ?? '') !== '' ? (float)$_GET['harga_min'] : null;
$hmax = ($_GET['harga_max'] ?? '') !== '' ? (float)$_GET['harga_max'] : null;
$urut = $_GET['urut'] ?? 'terbaru';

$where = ['1=1']; $types = ''; $params = [];
if ($q !== '')       { $where[] = 'b.nama LIKE ?';     $types .= 's'; $params[] = '%' . $q . '%'; }
if ($kat > 0)        { $where[] = 'b.kategori_id = ?'; $types .= 'i'; $params[] = $kat; }
if ($hmin !== null)  { $where[] = 'b.harga >= ?';      $types .= 'd'; $params[] = $hmin; }
if ($hmax !== null)  { $where[] = 'b.harga <= ?';      $types .= 'd'; $params[] = $hmax; }

$urutan = [
    'terbaru'   => 'b.id DESC',
    'termurah'  => 'b.harga ASC',
    'termahal'  => 'b.harga DESC',
    'kapasitas' => 'b.kapasitas DESC',
];
$order = $urutan[$urut] ?? $urutan['terbaru'];

$per_hal = 10;
$hal   = max(1, (int)($_GET['hal'] ?? 1));
$total = (int)db_row("SELECT COUNT(*) n FROM bus b WHERE " . implode(' AND ', $where), $types, $params)['n'];
$jml_hal = max(1, (int)ceil($total / $per_hal));
$hal   = min($hal, $jml_hal);
$offset = ($hal - 1) * $per_hal;

$bus = db_all(
    "SELECT b.*, k.nama_kategori FROM bus b JOIN kategori k ON k.id = b.kategori_id
     WHERE " . implode(' AND ', $where) . " ORDER BY $order LIMIT $per_hal OFFSET $offset", $types, $params);
$kategori = db_all("SELECT * FROM kategori ORDER BY nama_kategori");

// Bus yang sudah ada di wishlist user
$wish = [];
if (is_login() && !is_admin()) {
    foreach (db_all("SELECT bus_id FROM wishlist WHERE user_id = ?", "i", [$_SESSION['user_id']]) as $w) {
        $wish[$w['bus_id']] = true;
    }
}

$judul = "Katalog Bus";
require_once __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Katalog Bus</h3>

<form method="GET" class="card card-body mb-4" style="border-top:3px solid var(--merah)">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Cari nama</label>
            <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="mis. Medium">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="0">Semua</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Harga min</label>
            <input type="number" name="harga_min" class="form-control" value="<?= e($_GET['harga_min'] ?? '') ?>" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Harga maks</label>
            <input type="number" name="harga_max" class="form-control" value="<?= e($_GET['harga_max'] ?? '') ?>" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Urutkan</label>
            <select name="urut" class="form-select">
                <option value="terbaru" <?= $urut == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                <option value="termurah" <?= $urut == 'termurah' ? 'selected' : '' ?>>Harga termurah</option>
                <option value="termahal" <?= $urut == 'termahal' ? 'selected' : '' ?>>Harga termahal</option>
                <option value="kapasitas" <?= $urut == 'kapasitas' ? 'selected' : '' ?>>Kapasitas terbanyak</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button class="btn btn-dark">Cari</button>
        </div>
    </div>
</form>

<form method="GET" action="<?= BASE_URL ?>/pages/bandingkan.php" id="formBandingkan" class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small"><?= $total ?> bus ditemukan. Centang 2 sampai 3 bus untuk dibandingkan.</span>
    <button class="btn btn-outline-dark btn-sm">Bandingkan yang dicentang</button>
</form>

<?php if (!$bus): ?>
    <div class="alert alert-secondary">Tidak ada bus yang cocok dengan pencarianmu.</div>
<?php endif; ?>

<div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5">
<?php $kartu_aksi = true; foreach ($bus as $b): ?>
    <div class="col">
        <?php include __DIR__ . '/../includes/kartu_bus.php'; ?>
    </div>
<?php endforeach; ?>
</div>

<?php if ($jml_hal > 1):
    $qs = $_GET; unset($qs['hal']);
    $base = '?' . ($qs ? http_build_query($qs) . '&' : '');
?>
<nav class="pagination-kotak mt-4">
    <?php for ($p = 1; $p <= $jml_hal; $p++): ?>
        <a class="hal <?= $p === $hal ? 'aktif' : '' ?>" href="<?= e($base . 'hal=' . $p) ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($hal < $jml_hal): ?>
        <a class="hal lebar" href="<?= e($base . 'hal=' . ($hal + 1)) ?>">Berikutnya <i class="fa fa-angle-right"></i></a>
    <?php endif; ?>
</nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
