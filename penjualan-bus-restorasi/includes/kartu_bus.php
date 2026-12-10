<?php

$kartu_aksi = $kartu_aksi ?? false;
?>
<div class="produk">
    <a class="foto" href="<?= BASE_URL ?>/pages/detail.php?id=<?= (int)$b['id'] ?>">
        <?= tampil_gambar('bus', $b['gambar'], $b['nama'], 190) ?>
        <div class="pita"><span><?= (int)$b['stok'] > 0 ? 'READY' : 'INDENT' ?></span></div>
    </a>
    <div class="isi">
        <div class="nama"><a href="<?= BASE_URL ?>/pages/detail.php?id=<?= (int)$b['id'] ?>"><?= e($b['nama']) ?></a></div>
        <div class="harga-baris"><span class="mulai">MULAI :</span> <span class="harga"><?= rupiah($b['harga']) ?></span></div>
        <div class="meta">Kapasitas : <?= (int)$b['kapasitas'] ?> kursi / Stok <?= (int)$b['stok'] ?></div>

        <?php if ($kartu_aksi): ?>
        <div class="mt-auto d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>/pages/detail.php?id=<?= (int)$b['id'] ?>" class="btn btn-dark btn-sm">Detail</a>
            <div class="form-check ms-1">
                <input class="form-check-input" type="checkbox" name="id[]" value="<?= (int)$b['id'] ?>" form="formBandingkan" id="cb<?= (int)$b['id'] ?>">
                <label class="form-check-label small" for="cb<?= (int)$b['id'] ?>">Bandingkan</label>
            </div>
            <?php if (!is_admin()): ?>
                <form method="POST" action="<?= BASE_URL ?>/user/wishlist.php" class="ms-auto">
                    <?= csrf_field() ?>
                    <input type="hidden" name="bus_id" value="<?= (int)$b['id'] ?>">
                    <input type="hidden" name="kembali" value="/pages/katalog.php">
                    <button class="btn btn-sm <?= isset($wish[$b['id']]) ? 'btn-danger' : 'btn-outline-danger' ?>" title="Wishlist">
                        <i class="fa <?= isset($wish[$b['id']]) ? 'fa-heart' : 'fa-heart-o' ?>"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <a href="<?= BASE_URL ?>/pages/detail.php?id=<?= (int)$b['id'] ?>" class="btn btn-outline-dark btn-sm mt-auto align-self-start">Lihat Detail</a>
        <?php endif; ?>
    </div>
</div>
