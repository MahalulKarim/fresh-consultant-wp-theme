<?php
get_header();

$search_query = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$sert_items   = fc_get_pelatihan_items('sertifikasi', 12);
$non_items    = fc_get_pelatihan_items('non_sertifikasi', 12);
$all_results  = array_merge($sert_items, $non_items);
?>

<main class="py-5">
    <div class="container">
        <div class="mb-4">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                Hasil Pencarian
            </span>
            <h1 class="h2 fw-bold mb-2">
                <?php if ($search_query !== '') : ?>
                    Pencarian untuk: “<?php echo esc_html($search_query); ?>”
                <?php else : ?>
                    Semua Program Pelatihan
                <?php endif; ?>
            </h1>
            <p class="text-muted mb-0">
                Menampilkan <?php echo count($all_results); ?> program pelatihan yang relevan.
            </p>
        </div>

        <form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="mb-5">
            <input type="hidden" name="post_type" value="pelatihan">
            <div class="row g-2">
                <div class="col-md-9">
                    <div class="input-group search-input">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search"
                               name="s"
                               value="<?php echo esc_attr($search_query); ?>"
                               class="form-control"
                               placeholder="Cari pelatihan atau kompetensi...">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom flex-grow-1">
                        Cari Pelatihan
                    </button>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <?php if (!empty($all_results)) : ?>
            <div class="row g-3">
                <?php foreach ($all_results as $item) : ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="<?php echo esc_url($item['url']); ?>" class="text-decoration-none text-dark d-block">
                            <div class="training-card">
                                <div class="training-image">
                                    <div class="training-placeholder">
                                        <i class="bi bi-person-workspace"></i>
                                    </div>
                                </div>
                                <div class="training-info flex-grow-1">
                                    <span class="training-badge"><?php echo esc_html($item['metode']); ?></span>
                                    <h5 class="mb-1"><?php echo esc_html($item['title']); ?></h5>
                                    <div class="training-meta">
                                        <?php echo esc_html($item['kategori'] . ' | ' . $item['lokasi']); ?>
                                    </div>
                                    <div class="training-meta mt-1">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo esc_html($item['tanggal']); ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="alert alert-light border p-4">
                Tidak ada pelatihan yang cocok dengan kata kunci <strong><?php echo esc_html($search_query); ?></strong>.
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>