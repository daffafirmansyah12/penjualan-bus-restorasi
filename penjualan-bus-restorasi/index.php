<?php
require_once __DIR__ . '/includes/auth_check.php';

if (is_admin()) {
    redirect('/admin/dashboard.php');
}

$terbaru = db_all(
    "SELECT b.*, k.nama_kategori FROM bus b JOIN kategori k ON k.id = b.kategori_id ORDER BY b.id DESC LIMIT 12");

$banner = [];
foreach (glob(__DIR__ . '/uploads/banner/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [] as $f) {
    $banner[] = basename($f);
}
sort($banner);

$latar_url = null;
$latar = glob(__DIR__ . '/uploads/latar/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
if ($latar) { sort($latar); $latar_url = img_url('latar', basename($latar[0])); }
$body_class = 'home-overlay';

$judul = "Beranda";
$lebar_penuh = true;
require_once __DIR__ . '/includes/header.php';
?>

<section class="banner">
<?php if ($banner): ?>
    <div id="carouselBanner" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <?php foreach ($banner as $n => $f): ?>
                <div class="carousel-item <?= $n === 0 ? 'active' : '' ?>">
                    <img src="<?= e(img_url('banner', $f)) ?>" class="d-block w-100 banner-img" alt="Banner <?= $n + 1 ?>">
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($banner) > 1): ?>
        <div class="banner-ctrl-wrap"><div class="container">
        <div class="d-flex justify-content-between align-items-center banner-ctrl">
            <div class="carousel-indicators">
                <?php foreach ($banner as $n => $f): ?>
                    <button type="button" data-bs-target="#carouselBanner" data-bs-slide-to="<?= $n ?>"<?= $n === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $n + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
        </div></div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="banner-kosong">
        <div><i class="fa fa-picture-o"></i><br>Taruh foto banner di folder <code>uploads/banner/</code><br><small>Rekomendasi 1920&times;700 px (JPG/PNG/WebP, maks 2 MB)</small></div>
    </div>
<?php endif; ?>
</section>

<section class="kontak-strip">
    <div class="container">
        <div class="orang-kartu d-none d-lg-block">
            <?php $admin_foto = gambar_pertama('admin'); ?>
            <?php if ($admin_foto): ?>
                <div class="orang-foto"><img src="<?= e($admin_foto) ?>" alt="<?= e(NAMA_KONTAK) ?>"></div>
            <?php else: ?>
                <div class="orang-foto"><i class="fa fa-user"></i></div>
            <?php endif; ?>
            <div class="orang-nama"><?= e(NAMA_KONTAK) ?></div>
            <div class="orang-pesan" role="note">"...Apa yang ingin Anda tanyakan? Kami siap membantu untuk menemukan pilihan yang paling tepat sesuai kebutuhan..."</div>
        </div>
        <h2>Ingin Info Lebih Cepat? Hubungi Kami Disini</h2>
        <div class="row g-3 kontak-baris">
            <div class="col-md-6 col-lg-4">
                <div class="kontak-kartu">
                    <i class="fa fa-phone"></i>
                    <div><a href="tel:<?= e(KONTAK_WA) ?>"><?= e(KONTAK_TELP) ?></a> - <em>Phone</em><br><b>-</b> - <em>FAX</em></div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="kontak-kartu">
                    <i class="fa fa-envelope"></i>
                    <div><small><?= e(KONTAK_EMAIL) ?></small><a href="mailto:<?= e(KONTAK_EMAIL) ?>"><?= e(KONTAK_EMAIL) ?></a></div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="kontak-kartu">
                    <i class="fa fa-facebook"></i>
                    <div><small>Facebook</small><a href="https://facebook.com/<?= e(KONTAK_FB) ?>" target="_blank" rel="noopener"><?= e(KONTAK_FB) ?></a></div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="kontak-kartu">
                    <i class="fa fa-instagram"></i>
                    <div><small>Instagram</small><a href="https://instagram.com/<?= e(KONTAK_IG) ?>" target="_blank" rel="noopener"><?= e(KONTAK_IG) ?></a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="latar-bg">
<div class="hero">
    <div class="container">
        <h1>Jual Beli Bus</h1>
        <div class="garis"></div>
        <p class="sub">Jual-beli bus pariwisata &amp; restorasi body bus</p>
    </div>
</div>


<section class="kb-band" aria-label="Daftar produk bus">
    <div class="container">
    <?php if (!$terbaru): ?>
        <div class="alert alert-secondary mb-0">Belum ada bus di katalog.</div>
    <?php else: ?>
        <div class="kb-wrap" id="kbCarousel" role="region" aria-roledescription="carousel" aria-label="Bus terbaru">
            <button type="button" class="kb-nav kb-prev" aria-label="Sebelumnya"><i class="fa fa-chevron-left"></i></button>
            <div class="kb-viewport">
                <div class="kb-track">
                <?php foreach ($terbaru as $b):
                    $stok = (int)$b['stok'];
                    $pita = $stok <= 0 ? 'INDENT' : ($stok <= 2 ? 'LIMITED' : 'READY');
                    $foto = img_url('bus', $b['gambar']);
                ?>
                    <a class="kb-kartu" href="<?= BASE_URL ?>/pages/detail.php?id=<?= (int)$b['id'] ?>">
                        <div class="kb-foto">
                            <?php if ($foto): ?>
                                <img src="<?= e($foto) ?>" alt="<?= e($b['nama']) ?>" loading="lazy" draggable="false">
                            <?php else: ?>
                                <div class="kb-kosong">Belum ada foto</div>
                            <?php endif; ?>
                            <div class="kb-pita"><span><?= $pita ?></span></div>
                            <div class="kb-harga"><?= e(rupiah($b['harga'])) ?>,-</div>
                        </div>
                        <div class="kb-info">
                            <div class="kb-baris">
                                <span class="kb-nama"><?= e($b['nama']) ?></span>
                                <span class="kb-merk"><?= e($b['nama_kategori']) ?></span>
                            </div>
                            <div class="kb-baris kb-meta">
                                <span>Kapasitas : <?= (int)$b['kapasitas'] ?> kursi</span>
                                <span>Stok <?= $stok ?> unit</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
                </div>
            </div>
            <button type="button" class="kb-nav kb-next" aria-label="Berikutnya"><i class="fa fa-chevron-right"></i></button>
        </div>
    <?php endif; ?>
    </div>
</section>

<div class="container">
    <?php show_flash(); ?>

    <div class="intro-box">
        <h2>Jual beli berbagai tipe dan merek bus seperti bus Hino, bus Mercedes Benz, bus Isuzu dan lainnya</h2>
        <p class="mb-0">Temukan kendaraan komersial <em>bus</em> bekas <em>dijual</em> murah di Indonesia. Pesan unit online, atau ajukan restorasi body bus dan pantau progresnya.</p>
    </div>
</div>
</section>

<div class="container">
    <h3 class="judul-bagian">Layanan Kami</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100"><div class="card-body p-4">
                <h4>Penjualan Bus</h4>
                <p>Pilih unit dari berbagai kategori, atur warna dan fasilitas, lalu pesan dan bayar DP secara online.</p>
                <a href="<?= BASE_URL ?>/pages/katalog.php" class="btn btn-dark">Lihat Katalog</a>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card h-100"><div class="card-body p-4">
                <h4>Jasa Restorasi Body Bus</h4>
                <p>Ajukan restorasi, terima estimasi biaya, dan pantau progres pengerjaan bus-mu langsung dari website.</p>
                <a href="<?= BASE_URL ?>/pages/layanan.php" class="btn btn-dark">Lihat Layanan</a>
            </div></div>
        </div>
    </div>

    <?php if (!is_login()): ?>
        <div class="alert alert-secondary text-center mt-4 mb-0">
            Ingin memesan? <a href="<?= BASE_URL ?>/auth/register.php">Daftar</a> atau
            <a href="<?= BASE_URL ?>/auth/login.php">login</a> terlebih dahulu.
        </div>
    <?php endif; ?>
</div>


<script>
(function () {
    var root = document.getElementById('kbCarousel');
    if (!root) return;
    var viewport = root.querySelector('.kb-viewport');
    var track = root.querySelector('.kb-track');
    var cards = track.children;
    var prev = root.querySelector('.kb-prev');
    var next = root.querySelector('.kb-next');
    var i = 0, timer = null;

    function gap() { return parseFloat(getComputedStyle(track).columnGap) || 0; }
    function step() { return cards[0].getBoundingClientRect().width + gap(); }
    function visible() { return Math.max(1, Math.round((viewport.clientWidth + gap()) / step())); }
    function maxIndex() { return Math.max(0, cards.length - visible()); }
    function show() {
        i = Math.min(Math.max(i, 0), maxIndex());
        track.style.transform = 'translateX(' + (-i * step()) + 'px)';
        var perlu = maxIndex() > 0;
        prev.hidden = next.hidden = !perlu;
    }
    function go(d) { i = d > 0 ? (i >= maxIndex() ? 0 : i + 1) : (i <= 0 ? maxIndex() : i - 1); show(); }
    function play() {
        stop();
        if (maxIndex() > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            timer = setInterval(function () { go(1); }, 3500);
        }
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }

    prev.addEventListener('click', function () { go(-1); play(); });
    next.addEventListener('click', function () { go(1); play(); });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', play);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', play);

    var x0 = null;
    viewport.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; stop(); }, { passive: true });
    viewport.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1);
        x0 = null; play();
    });

    window.addEventListener('resize', function () { show(); play(); });
    show(); play();
})();
</script>

<script>
(function () {
    var kartu = document.querySelector('.orang-kartu');
    if (!kartu) return;
    var dekat = 70;
    document.addEventListener('mousemove', function (e) {
        var r = kartu.getBoundingClientRect();
        if (!r.width) return;
        var ada = e.clientX > r.left - dekat - 210 && e.clientX < r.right + dekat &&
                  e.clientY > r.top - dekat && e.clientY < r.bottom + dekat;
        kartu.classList.toggle('dekat', ada);
    }, { passive: true });
    document.addEventListener('mouseleave', function () { kartu.classList.remove('dekat'); });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
