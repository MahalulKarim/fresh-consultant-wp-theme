<?php
get_header();

$is_pelatihan_query = (isset($_GET['post_type']) && $_GET['post_type'] === 'pelatihan') || is_post_type_archive('pelatihan');
?>

<main class="container py-5">

    <?php if ($is_pelatihan_query && function_exists('fc_get_pelatihan_items')) : ?>
        <?php
        $sert_items = fc_get_pelatihan_items('sertifikasi', 12);
        $non_items  = fc_get_pelatihan_items('non_sertifikasi', 12);
        $items      = array_merge($sert_items, $non_items);
        ?>
        <h1 class="h2 fw-bold mb-4">Program Pelatihan</h1>
        <div class="row g-3">
            <?php foreach ($items as $item) : ?>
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

    <?php elseif (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('mb-4 pb-4 border-bottom'); ?>>
                <h2 class="h4 fw-bold">
                    <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="mb-3">
                        <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded']); ?>
                    </div>
                <?php endif; ?>

                <div class="text-muted mb-3">
                    <?php the_excerpt(); ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="btn btn-primary-custom btn-sm rounded-pill px-3">
                    Baca Selengkapnya
                </a>
            </article>
        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else : ?>
        <h2 class="h4">Konten belum tersedia.</h2>
    <?php endif; ?>

</main>

<?php get_footer(); ?>