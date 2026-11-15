<?php if (!empty($artikel)) : ?>
    <?php foreach ($artikel as $a) : ?>
        <div class="col-md-3 artikel-item">
            <div class="card article-card h-100">
                <img src="<?= $a->foto; ?>" class="card-img-top" alt="<?= $a->judul ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $a->judul ?></h5>
                    <p class="card-text excerpt">
                        <?= character_limiter(strip_tags($a->deskripsi), 100) ?>
                    </p>
                    <a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>" class="read-more mt-auto">
                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else : ?>
    <div class="col-12 text-center">
        <p>Tidak ada artikel ditemukan.</p>
    </div>
<?php endif; ?>
