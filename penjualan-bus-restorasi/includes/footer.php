<?php
$kat_footer = db_all("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<?php if (empty($lebar_penuh)): ?></div><!-- /.container --><?php endif; ?>
<?php $di_admin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false; ?>
</main>

<section class="foot-atas">
    <div class="container">
        <div class="row align-items-center g-4">
            <?php if (!$di_admin): ?>
            <div class="col-md-6">
                <h5>Stay Connected</h5>
                <div class="kotak-sosial">
                    <a href="https://facebook.com/<?= e(KONTAK_FB) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="https://instagram.com/<?= e(KONTAK_IG) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                    <a href="mailto:<?= e(KONTAK_EMAIL) ?>" aria-label="Email"><i class="fa fa-envelope"></i></a>
                </div>
            </div>
            <?php endif; ?>
            <div class="col-md-6 foot-kolom-cari<?= $di_admin ? ' ms-md-auto' : '' ?>">
                <form method="GET" action="<?= BASE_URL ?>/pages/katalog.php" class="input-group foot-cari">
                    <input type="text" name="q" class="form-control" placeholder="Cari sesuatu...">
                    <select name="kategori" class="form-select foot-kat" aria-label="Kategori">
                        <option value="0">Bus</option>
                        <?php foreach ($kat_footer as $kf): ?>
                            <option value="<?= (int)$kf['id'] ?>"><?= e($kf['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-dark" aria-label="Cari"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="foot-tengah" aria-hidden="true"></div>

<footer class="foot-bawah mt-auto">
    <div class="container">
        Copyright &copy; <?= date('Y') ?> <b><?= e(APP_NAME) ?></b>. Penjualan Bus dan Jasa Restorasi Body Bus
    </div>
</footer>

<?php if (!$di_admin): ?><a class="wa-float" href="https://wa.me/<?= e(KONTAK_WA) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a><?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var el = document.getElementById('jamSekarang');
    if (!el) return;
    function p(n) { return n < 10 ? '0' + n : n; }
    function tick() { var d = new Date(); el.textContent = p(d.getHours()) + ':' + p(d.getMinutes()) + ':' + p(d.getSeconds()); }
    tick(); setInterval(tick, 1000);
})();
</script>
<script>
(function () {
    var h = document.getElementById('headWrap');
    if (!h) return;
    function cek() { h.classList.toggle('scrolled', window.pageYOffset > 10); }
    window.addEventListener('scroll', cek, { passive: true });
    cek();
})();
</script>
<script type="module" src="<?= BASE_URL ?>/assets/dist/js/main.js"></script>
</body>
</html>