<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$katalog_url = add_query_arg('post_type', 'pelatihan', home_url('/'));
$daftar_url  = home_url('/pendaftaran-pelatihan/');
$kontak_url  = home_url('/kontak/');
?>
<?php
if (!function_exists('fresh_consultant_fallback_menu')) {
    function fresh_consultant_fallback_menu() {
        $katalog_url = get_post_type_archive_link('pelatihan') ?: add_query_arg('post_type', 'pelatihan', home_url('/'));
        $daftar_url  = home_url('/pendaftaran-pelatihan/');
        $kontak_url  = home_url('/kontak/');
        ?>
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle"
                   href="<?php echo esc_url($katalog_url); ?>"
                   id="pelatihanDropdown"
                   role="button"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">
                    Pelatihan
                </a>
                <ul class="dropdown-menu dropdown-menu-dark border-0 shadow-sm" aria-labelledby="pelatihanDropdown">
                    <li>
                        <a class="dropdown-item py-2" href="<?php echo esc_url($katalog_url); ?>">
                            Katalog Pelatihan
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="<?php echo esc_url($daftar_url); ?>">
                            Daftarkan Pelatihan Anda
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo esc_url($daftar_url); ?>">Pendaftaran</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo esc_url($kontak_url); ?>">Kontak</a>
            </li>
        </ul>
        <?php
    }
}
?>

<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="<?php echo esc_url(home_url('/')); ?>">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="text-white fw-bold fs-5">
                        FRESH <small class="fw-normal fst-italic">Consultant</small>
                    </span>
                <?php endif; ?>
            </a>

            <button class="navbar-toggler border-0 shadow-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3',
                    'fallback_cb'    => 'fresh_consultant_fallback_menu',
                    'depth'          => 2,
                ]);
                ?>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a href="<?php echo esc_url($katalog_url); ?>"
                       class="search-link text-decoration-none"
                       aria-label="Cari">
                        <i class="bi bi-search"></i>
                    </a>

                    <a href="<?php echo esc_url($kontak_url); ?>"
                       class="btn btn-primary-custom btn-sm rounded-pill px-3 py-2 fw-semibold">
                        Hubungi Kami
                    </a>
                </div>

            </div>
        </div>
    </nav>
</header>