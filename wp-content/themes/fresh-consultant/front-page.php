
<?php get_header(); ?>

<main>
<?php
$hero_url = 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=1600&auto=format&fit=crop&q=80';
?>
<section class="hero-section" style="background-image: linear-gradient(90deg, rgba(3, 15, 40, 0.72), rgba(21, 59, 114, 0.45)), url('<?php echo esc_url($hero_url); ?>');">
    <div class="container">

        <div class="hero-content">

            <span class="d-block mb-3">
                Program Pelatihan
            </span>

            <div class="hero-title-wrapper">
                <h1>
                    Kembangkan Kompetensi, Siapkan
                    Diri untuk Tantangan Profesional
                </h1>
            </div>

        </div>

    </div>
</section>


    <!-- SEARCH SECTION -->
    <section class="training-section">

        <div class="container">

            <?php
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
            ?>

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
                        <button type="submit"
                                class="btn btn-primary-custom w-100 py-2">
                            Cari Pelatihan
                        </button>
                    </div>
                </div>

                <!-- FILTER -->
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
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-link btn-sm text-decoration-none">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>



            <!-- CERTIFIED TRAINING -->
            <section class="training-list-section">

                <h2 class="section-title mb-4">
                    Sertifikasi
                </h2>

            <?php $sertifikasi_list = fc_get_pelatihan_items('sertifikasi', 12); ?>
            <div class="row g-3">
                <?php foreach ($sertifikasi_list as $item) : ?>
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
            </section>

        </div>

    </section>


    <!-- NON CERTIFIED -->
    <section class="training-section non-certified-section">

        <div class="container">

            <h2 class="section-title mb-4">
                Non Sertifikasi
            </h2>

            <div class="row g-3">

                <?php for ($i = 1; $i <= 12; $i++) : ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="training-card">

                            <div class="training-image">
                                <div class="training-placeholder">
                                    <i class="bi bi-person-workspace"></i>
                                </div>
                            </div>

                            <div class="training-info flex-grow-1">

                                <span class="training-badge">
                                    Online
                                </span>

                                <h5>
                                    Pelatihan Ahli K3 Umum
                                </h5>

                                <div class="training-meta">
                                    K3 & Safety | Yogyakarta
                                </div>

                                <div class="training-meta mt-1">
                                    <i class="bi bi-calendar3"></i>
                                    12 September 2026
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endfor; ?>

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>
