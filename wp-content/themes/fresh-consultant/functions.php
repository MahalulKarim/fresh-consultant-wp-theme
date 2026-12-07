<?php

if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function fresh_consultant_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => 'Primary Menu',
        'footer'  => 'Footer Menu',
    ]);
}
add_action('after_setup_theme', 'fresh_consultant_setup');

// Load CSS and JS
function fresh_consultant_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    // Main CSS
    wp_enqueue_style(
        'fresh-main-style',
        $theme_uri . '/style.css',
        [],
        file_exists($theme_dir . '/style.css')
            ? filemtime($theme_dir . '/style.css')
            : '1.0'
    );

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );

    // Bootstrap Icons
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        [],
        '1.11.3'
    );

    // Custom CSS
    wp_enqueue_style(
        'fresh-custom-style',
        $theme_uri . '/assets/css/custom.css',
        ['fresh-main-style'],
        file_exists($theme_dir . '/assets/css/custom.css')
            ? filemtime($theme_dir . '/assets/css/custom.css')
            : '1.0'
    );

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );

    // Custom JS
    wp_enqueue_script(
        'fresh-custom-js',
        $theme_uri . '/assets/js/custom.js',
        ['bootstrap-js'],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'fresh_consultant_assets');

// Register CPT Pelatihan & Taxonomy
function fc_register_pelatihan_post_type() {
    register_post_type('pelatihan', [
        'labels' => [
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'menu_name'     => 'Pelatihan',
            'add_new'       => 'Tambah Pelatihan',
            'add_new_item'  => 'Tambah Pelatihan Baru',
            'edit_item'     => 'Edit Pelatihan',
            'all_items'     => 'Semua Pelatihan',
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'pelatihan'],
    ]);

    register_taxonomy('kategori_pelatihan', 'pelatihan', [
        'label'        => 'Kategori Pelatihan',
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'kategori-pelatihan'],
    ]);
}
add_action('init', 'fc_register_pelatihan_post_type');

function fc_on_theme_activate() {
    fc_register_pelatihan_post_type();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'fc_on_theme_activate');

// Get Pelatihan Items (CPT + Fallback)
function fc_get_pelatihan_items($tipe = 'sertifikasi', $limit = 12) {
    $search    = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
    $kategori  = isset($_GET['kategori']) ? sanitize_text_field(wp_unslash($_GET['kategori'])) : '';
    $metode    = isset($_GET['metode']) ? sanitize_text_field(wp_unslash($_GET['metode'])) : '';
    $sert_req  = isset($_GET['sertifikasi']) ? sanitize_text_field(wp_unslash($_GET['sertifikasi'])) : '';
    $lokasi    = isset($_GET['lokasi']) ? sanitize_text_field(wp_unslash($_GET['lokasi'])) : '';
    $urutkan   = isset($_GET['urutkan']) ? sanitize_text_field(wp_unslash($_GET['urutkan'])) : 'terbaru';

    $target_tipe = !empty($sert_req) ? $sert_req : $tipe;

    $meta_query = [
        [
            'key'     => 'fc_tipe_sertifikasi',
            'value'   => $target_tipe,
            'compare' => '=',
        ],
    ];

    if ($metode !== '') {
        $meta_query[] = [
            'key'     => 'fc_metode',
            'value'   => $metode,
            'compare' => '=',
        ];
    }

    if ($lokasi !== '') {
        $meta_query[] = [
            'key'     => 'fc_lokasi',
            'value'   => $lokasi,
            'compare' => 'LIKE',
        ];
    }

    $args = [
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'meta_query'     => $meta_query,
    ];

    if ($search !== '') {
        $args['s'] = $search;
    }

    if ($kategori !== '') {
        $args['tax_query'] = [
            [
                'taxonomy' => 'kategori_pelatihan',
                'field'    => 'slug',
                'terms'    => $kategori,
            ],
        ];
    }

    if ($urutkan === 'judul') {
        $args['orderby'] = 'title';
        $args['order']   = 'ASC';
    } elseif ($urutkan === 'tanggal') {
        $args['meta_key'] = 'fc_tanggal';
        $args['orderby']  = 'meta_value';
        $args['order']    = 'ASC';
    } else {
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
    }

    $query = new WP_Query($args);
    $items = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $terms   = get_the_terms($post_id, 'kategori_pelatihan');
            $kat     = ($terms && !is_wp_error($terms)) ? $terms[0]->name : 'Umum';

            $items[] = [
                'id'       => $post_id,
                'title'    => get_the_title(),
                'url'      => get_permalink(),
                'metode'   => get_post_meta($post_id, 'fc_metode', true) ?: 'Online',
                'kategori' => $kat,
                'lokasi'   => get_post_meta($post_id, 'fc_lokasi', true) ?: 'Yogyakarta',
                'tanggal'  => get_post_meta($post_id, 'fc_tanggal', true) ?: '12 September 2026',
            ];
        }
        wp_reset_postdata();
        return $items;
    }

    // Fallback data saat CPT pelatihan belum memiliki post yang cocok
    $fallback = ($target_tipe === 'sertifikasi')
        ? [
            ['title' => 'Pelatihan Ahli K3 Umum', 'metode' => 'Online', 'kategori' => 'K3 & Safety', 'slug_kat' => 'k3-safety', 'lokasi' => 'Yogyakarta', 'tanggal' => '12 September 2026'],
            ['title' => 'Sertifikasi K3 Konstruksi', 'metode' => 'Offline', 'kategori' => 'Konstruksi', 'slug_kat' => 'konstruksi', 'lokasi' => 'Sleman', 'tanggal' => '18 September 2026'],
            ['title' => 'Pelatihan Operator K3 Alat Berat', 'metode' => 'Hybrid', 'kategori' => 'K3 & Safety', 'slug_kat' => 'k3-safety', 'lokasi' => 'Semarang', 'tanggal' => '24 September 2026'],
            ['title' => 'Sertifikasi Auditor Sistem Manajemen K3', 'metode' => 'Online', 'kategori' => 'Manajemen', 'slug_kat' => 'manajemen', 'lokasi' => 'Yogyakarta', 'tanggal' => '02 Oktober 2026'],
        ]
        : [
            ['title' => 'Workshop Tanggap Darurat & APAR', 'metode' => 'Offline', 'kategori' => 'K3 & Safety', 'slug_kat' => 'k3-safety', 'lokasi' => 'Yogyakarta', 'tanggal' => '15 September 2026'],
            ['title' => 'Pelatihan Komunikasi & Kepemimpinan Tim', 'metode' => 'Online', 'kategori' => 'SDM', 'slug_kat' => 'sdm', 'lokasi' => 'Online', 'tanggal' => '21 September 2026'],
            ['title' => 'Manajemen Proyek & Perencanaan Kerja', 'metode' => 'Hybrid', 'kategori' => 'Manajemen', 'slug_kat' => 'manajemen', 'lokasi' => 'Solo', 'tanggal' => '28 September 2026'],
            ['title' => 'Teknik Presentasi & Pelaporan Teknis', 'metode' => 'Online', 'kategori' => 'Kompetensi', 'slug_kat' => 'kompetensi', 'lokasi' => 'Online', 'tanggal' => '05 Oktober 2026'],
        ];

    $filtered = [];
    for ($i = 0; $i < $limit; $i++) {
        $base  = $fallback[$i % count($fallback)];
        $title = $base['title'] . ($i >= count($fallback) ? ' Batch ' . ($i + 1) : '');
        $row   = [
            'id'       => 0,
            'title'    => $title,
            'url'      => add_query_arg('detail_pelatihan', sanitize_title($title), home_url('/pelatihan/')),
            'metode'   => $base['metode'],
            'kategori' => $base['kategori'],
            'slug_kat' => $base['slug_kat'],
            'lokasi'   => $base['lokasi'],
            'tanggal'  => $base['tanggal'],
        ];

        if ($search !== '' && stripos($row['title'], $search) === false && stripos($row['kategori'], $search) === false) {
            continue;
        }
        if ($kategori !== '' && $row['slug_kat'] !== $kategori) {
            continue;
        }
        if ($metode !== '' && strcasecmp($row['metode'], $metode) !== 0) {
            continue;
        }
        if ($lokasi !== '' && stripos($row['lokasi'], $lokasi) === false) {
            continue;
        }

        $filtered[] = $row;
    }

    if ($urutkan === 'judul') {
        usort($filtered, fn($a, $b) => strcmp($a['title'], $b['title']));
    }

    return $filtered;
}

// Pastikan halaman pendaftaran-pelatihan tersedia di WP Admin
function fc_ensure_pendaftaran_page() {
    if (!is_admin() || wp_doing_ajax()) {
        return;
    }

    if (!get_page_by_path('pendaftaran-pelatihan')) {
        wp_insert_post([
            'post_title'   => 'Pendaftaran Pelatihan',
            'post_name'    => 'pendaftaran-pelatihan',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
            'meta_input'   => [
                '_wp_page_template' => 'page-daftarkan-pelatihan.php',
            ],
        ]);
    }
}
add_action('admin_init', 'fc_ensure_pendaftaran_page');

// Routing template Single Pelatihan, Katalog Pelatihan, dan Pendaftaran Pelatihan
function fc_route_pelatihan_templates($template) {
    global $wp_query;

    $path = isset($_SERVER['REQUEST_URI'])
        ? trim((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH), '/')
        : '';

    // 1. Halaman Pendaftaran Multi-Step
    $is_pendaftaran = ($path === 'pendaftaran-pelatihan' || $path === 'daftarkan-pelatihan' || is_page(['pendaftaran-pelatihan', 'daftarkan-pelatihan']));
    if ($is_pendaftaran) {
        $reg_template = get_template_directory() . '/page-daftarkan-pelatihan.php';
        if (file_exists($reg_template)) {
            if ($wp_query) {
                $wp_query->is_404     = false;
                $wp_query->is_page    = true;
                $wp_query->is_archive = false;
                $wp_query->is_home    = false;
            }
            status_header(200);
            return $reg_template;
        }
    }

    // 2. Halaman Detail / Single Pelatihan
    if (isset($_GET['detail_pelatihan']) || is_singular('pelatihan')) {
        $single_template = get_template_directory() . '/single-pelatihan.php';
        if (file_exists($single_template)) {
            if ($wp_query) {
                $wp_query->is_404 = false;
            }
            status_header(200);
            return $single_template;
        }
    }

    // 3. Halaman Katalog / Arsip Pelatihan
    $is_pelatihan_archive = is_post_type_archive('pelatihan')
        || $path === 'pelatihan'
        || (isset($_GET['post_type']) && sanitize_key(wp_unslash($_GET['post_type'])) === 'pelatihan');

    if ($is_pelatihan_archive) {
        $archive_template = get_template_directory() . '/archive-pelatihan.php';
        if (file_exists($archive_template)) {
            if ($wp_query) {
                $wp_query->is_404     = false;
                $wp_query->is_archive = true;
                $wp_query->is_home    = false;
            }
            status_header(200);
            return $archive_template;
        }
    }
    // 4. Halaman Kontak
    $is_kontak = ($path === 'kontak' || is_page('kontak'));
    if ($is_kontak) {
        $contact_template = get_template_directory() . '/page-kontak.php';
        if (file_exists($contact_template)) {
            if ($wp_query) {
                $wp_query->is_404     = false;
                $wp_query->is_page    = true;
                $wp_query->is_archive = false;
                $wp_query->is_home    = false;
            }
            status_header(200);
            return $contact_template;
        }
    }
    return $template;
}
add_filter('template_include', 'fc_route_pelatihan_templates', 99);