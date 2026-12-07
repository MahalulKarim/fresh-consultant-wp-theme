<?php
get_header();

$hero_url           = 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=1600&auto=format&fit=crop&q=80';
$current_s          = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$current_kategori   = isset($_GET['kategori']) ? sanitize_text_field(wp_unslash($_GET['kategori'])) : '';
$current_metode     = isset($_GET['metode']) ? sanitize_text_field(wp_unslash($_GET['metode'])) : '';
$current_sertifikat = isset($_GET['sertifikasi']) ? sanitize_text_field(wp_unslash($_GET['sertifikasi'])) : '';
$current_lokasi     = isset($_GET['lokasi']) ? sanitize_text_field(wp_unslash($_GET['lokasi'])) : '';
$current_urutkan    = isset($_GET['urutkan']) ? sanitize_text_field(wp_unslash($_GET['urutkan'])) : 'terbaru';

$terms_kategori = get_terms([
    'taxonomy'   => 'kategori_pelatihan',
    'hide_empty' => false,
]);
$opsi_kategori = (!empty($terms_kategori) && !is_wp_error($terms_kategori))
    ? wp_list_pluck($terms_kategori, 'name', 'slug')
    : [
        'k3-safety'  => 'K3 & Safety',
        'konstruksi' => 'Konstruksi',
        'manajemen'  => 'Manajemen',
        'sdm'        => 'SDM',
        'kompetensi' => 'Kompetensi',
    ];

$opsi_metode = [
    'Online'  => 'Online',
    'Offline' => 'Offline',
    'Hybrid'  => 'Hybrid',
];

$opsi_sertifikasi = [
    'sertifikasi'     => 'Sertifikasi',
    'non_sertifikasi' => 'Non Sertifikasi',
];

$opsi_lokasi = [
    'Yogyakarta' => 'Yogyakarta',
    'Sleman'     => 'Sleman',
    'Semarang'   => 'Semarang',
    'Solo'       => 'Solo',
    'Online'     => 'Online',
];

$opsi_urutkan = [
    'terbaru' => 'Terbaru',
    'judul'   => 'Judul (A-Z)',
    'tanggal' => 'Tanggal Pelatihan',
];

$sertifikasi_list     = fc_get_pelatihan_items('sertifikasi', 12);
$non_sertifikasi_list = fc_get_pelatihan_items('non_sertifikasi', 12);
$katalog_base_url     = get_post_type_archive_link('pelatihan') ?: add_query_arg('post_type', 'pelatihan', home_url('/'));
?>

<main>
    <!-- HERO KATALOG -->
    <section class="hero-section" style="background-image: linear-gradient(90deg, rgba(3, 15, 40, 0.75), rgba(21, 59, 114, 0.5)), url('<?php echo esc_url($hero_url); ?>');">
        <div class="container">
            <div class="hero-content">
                <span class="d-block mb-3">Katalog Pelatihan</span>
                <div class="hero-title-wrapper">
                    <h1>Program Pelatihan & Sertifikasi Fresh Consultant</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- SEARCH & FILTER -->
    <section class="training-section">
        <div class="container">
            <form id="fcFilterForm"
                  action="<?php echo esc_url(home_url('/')); ?>"
                  method="get"
                  class="training-search mb-5">
                <input type="hidden" name="post_type" value="pelatihan">

                <div class="row g-3 align-items-center mb-3">
                    <div class="col-lg-10">
                        <div class="input-group search-input">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="search"
                                   name="s"
                                   value="<?php echo esc_attr($current_s); ?>"
                                   class="form-control"
                                   placeholder="Cari pelatihan atau kompetensi...">
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            Cari Pelatihan
                        </button>
                    </div>
                </div>

                <div class="training-filters d-flex flex-wrap align-items-center gap-2">
                    <select name="kategori" class="form-select form-select-sm rounded-pill w-auto fc-auto-filter" aria-label="Kategori">
                        <option value="">Kategori</option>
                        <?php foreach ($opsi_kategori as $slug => $label) : ?>
                            <option value="<?php echo esc_attr($slug); ?>" <?php selected($current_kategori, $slug); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="metode" class="form-select form-select-sm rounded-pill w-auto fc-auto-filter" aria-label="Metode">
                        <option value="">Metode</option>
                        <?php foreach ($opsi_metode as $val => $label) : ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($current_metode, $val); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="sertifikasi" class="form-select form-select-sm rounded-pill w-auto fc-auto-filter" aria-label="Sertifikasi">
                        <option value="">Sertifikasi</option>
                        <?php foreach ($opsi_sertifikasi as $val => $label) : ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($current_sertifikat, $val); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="lokasi" class="form-select form-select-sm rounded-pill w-auto fc-auto-filter" aria-label="Lokasi">
                        <option value="">Lokasi</option>
                        <?php foreach ($opsi_lokasi as $val => $label) : ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($current_lokasi, $val); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="urutkan" class="form-select form-select-sm rounded-pill w-auto fc-auto-filter" aria-label="Urutkan">
                        <?php foreach ($opsi_urutkan as $val => $label) : ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($current_urutkan, $val); ?>>
                                Urutkan: <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if ($current_s || $current_kategori || $current_metode || $current_sertifikat || $current_lokasi || ($current_urutkan && $current_urutkan !== 'terbaru')) : ?>
                        <a href="<?php echo esc_url($katalog_base_url); ?>" class="btn btn-link btn-sm text-decoration-none">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- SERTIFIKASI -->
            <div class="training-list-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">Sertifikasi</h2>
                    <span class="text-muted small"><?php echo count($sertifikasi_list); ?> program</span>
                </div>

                <?php if (!empty($sertifikasi_list)) : ?>
                    <div class="row g-3">
                        <?php foreach ($sertifikasi_list as $item) : ?>
                            <div class="col-lg-4 col-md-6">
                                <a href="<?php echo esc_url($item['url']); ?>" class="text-decoration-none text-dark d-block">
                                    <div class="training-card">
                                        <div class="training-image">
                                            <div class="training-placeholder">
                                                <i class="bi bi-award"></i>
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
                    <div class="alert alert-light border">Tidak ada pelatihan sertifikasi yang sesuai.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- NON SERTIFIKASI -->
    <section class="training-section non-certified-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Non Sertifikasi</h2>
                <span class="text-muted small"><?php echo count($non_sertifikasi_list); ?> program</span>
            </div>

            <?php if (!empty($non_sertifikasi_list)) : ?>
                <div class="row g-3">
                    <?php foreach ($non_sertifikasi_list as $item) : ?>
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
                <div class="alert alert-light border">Tidak ada pelatihan non sertifikasi yang sesuai.</div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>