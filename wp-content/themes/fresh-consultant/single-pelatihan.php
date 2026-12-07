<?php
/**
 * Single Pelatihan Template
 * Theme: Fresh Consultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$post_id = get_the_ID();
$title   = $post_id ? get_the_title($post_id) : 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';
$terms   = $post_id ? get_the_terms($post_id, 'kategori_pelatihan') : false;
$kat     = ($terms && !is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'K3 & Sertifikasi';

$metode   = $post_id ? (get_post_meta($post_id, 'fc_metode', true) ?: 'Offline') : 'Offline';
$lokasi   = $post_id ? (get_post_meta($post_id, 'fc_lokasi', true) ?: 'Yogyakarta / Online') : 'Yogyakarta / Online';
$tanggal  = $post_id ? (get_post_meta($post_id, 'fc_tanggal', true) ?: '12 September 2026') : '12 September 2026';
$tipe_sert = $post_id ? (get_post_meta($post_id, 'fc_tipe_sertifikasi', true) ?: 'sertifikasi') : 'sertifikasi';

$thumb_url = ($post_id && has_post_thumbnail($post_id))
    ? get_the_post_thumbnail_url($post_id, 'large')
    : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80';

$content_html = ($post_id && trim(wp_strip_all_tags(get_post_field('post_content', $post_id))) !== '')
    ? apply_filters('the_content', get_post_field('post_content', $post_id))
    : '<p class="text-secondary mb-3">Program pelatihan dan sertifikasi ini dirancang untuk membekali tenaga kerja, supervisor, dan penanggung jawab teknis dengan pemahaman regulasi, prosedur kerja aman, serta keterampilan praktis sesuai standar keselamatan kerja yang berlaku.</p><p class="text-secondary mb-0">Peserta akan dibimbing oleh instruktur berpengalaman melalui kombinasi sesi teori, studi kasus lapangan, diskusi interaktif, serta evaluasi kompetensi.</p>';

$modules = [
    [
        'id'    => 'mod1',
        'title' => '1. Dasar Hukum & Keselamatan Kerja',
        'items' => [
            'Peraturan perundang-undangan K3 dan standar keselamatan bekerja di ketinggian',
            'Identifikasi bahaya, penilaian risiko, dan pengendalian risiko (HIRADC) di area kerja',
        ],
    ],
    [
        'id'    => 'mod2',
        'title' => '2. Teknis & Prosedur Kerja Aman',
        'items' => [
            'Pemilihan, pemeriksaan, dan penggunaan Alat Pelindung Diri (APD) serta Alat Pelindung Jatuh (APJ)',
            'Prosedur pemasangan dan inspeksi anchor point, lifeline, serta harness',
            'Manajemen izin kerja aman (Permit to Work) dan Job Safety Analysis (JSA)',
            'Teknik pemindahan peralatan kerja secara aman di ketinggian',
            'Pengawasan operasional tim dan komunikasi darurat di lapangan',
            'Evaluasi kesiapan kerja dan pencegahan kecelakaan jatuh dari ketinggian',
        ],
    ],
    [
        'id'    => 'mod3',
        'title' => '3. Tanggap Darurat & Evaluasi',
        'items' => [
            'Prosedur penyelamatan (rescue plan) dan penanganan kondisi darurat secara terstruktur',
        ],
    ],
];

$requirements = [
    'Pendidikan minimal SMA/SMK sederajat atau sesuai ketentuan program',
    'Fotokopi KTP yang masih berlaku',
    'Pas foto terbaru berlatar belakang warna',
    'Surat keterangan sehat atau fit to work dari fasilitas kesehatan',
];

$facilities = [
    'Sertifikat pelatihan / sertifikasi sesuai ketentuan program',
    'Modul & materi digital pelatihan',
    'E-Sertifikat dan dokumentasi kegiatan',
    'Konsultasi & pendampingan teknis bersama instruktur',
    'Akses ruang diskusi / sesi tanya jawab interaktif',
];

$methods = [
    'Tatap Muka / Kelas Interaktif',
    'Praktik & Simulasi Kasus',
    'Diskusi Kelompok',
    'Studi Kasus Lapangan',
    'Evaluasi / Uji Kompetensi',
    'E-Learning / Materi Pendukung',
];

$schedules = [
    ['tanggal' => $tanggal, 'metode' => $metode, 'lokasi' => $lokasi],
    ['tanggal' => '26 September 2026', 'metode' => 'Online', 'lokasi' => 'Zoom Meeting'],
    ['tanggal' => '10 Oktober 2026', 'metode' => 'Hybrid', 'lokasi' => 'Yogyakarta & Online'],
];

$related_items = fc_get_pelatihan_items($tipe_sert, 3);
?>



<main class="bg-white">
    <!-- Hero Detail -->
    <section class="fc-detail-hero py-4 py-lg-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="badge text-bg-light border text-primary mb-2 px-3 py-2 rounded-pill">
                        <?php echo esc_html($kat); ?>
                    </span>
                    <h1 class="fw-bold text-dark fs-2 fs-lg-1 mb-3">
                        <?php echo esc_html($title); ?>
                    </h1>

                    <div class="fc-detail-badge mb-4">
                        <i class="bi bi-patch-check-fill text-primary"></i>
                        <span>Program Pelatihan & Pengembangan Kompetensi — <?php echo esc_html($lokasi); ?></span>
                    </div>

                    <div>
                        <a href="#form-daftar-pelatihan" class="btn fc-btn-primary-navy">
                            Daftar Pelatihan Sekarang
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <img
                        src="<?php echo esc_url($thumb_url); ?>"
                        alt="<?php echo esc_attr($title); ?>"
                        class="fc-detail-hero-img"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Summary Strip -->
    <div class="fc-summary-strip py-3">
        <div class="container">
            <div class="row g-3 justify-content-start">
                <div class="col-6 col-md-auto">
                    <div class="fc-summary-item">
                        <i class="bi bi-award text-primary fs-5"></i>
                        <span><?php echo esc_html(ucfirst($tipe_sert)); ?></span>
                    </div>
                </div>
                <div class="col-6 col-md-auto">
                    <div class="fc-summary-item">
                        <i class="bi bi-laptop text-primary fs-5"></i>
                        <span>Metode: <?php echo esc_html($metode); ?></span>
                    </div>
                </div>
                <div class="col-6 col-md-auto">
                    <div class="fc-summary-item">
                        <i class="bi bi-geo-alt text-primary fs-5"></i>
                        <span><?php echo esc_html($lokasi); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Anchor Tabs -->
    <div class="border-bottom bg-white">
        <div class="container">
            <ul class="nav gap-3 gap-md-4 py-2 overflow-x-auto flex-nowrap small fw-medium">
                <li class="nav-item"><a class="nav-link px-0 text-dark" href="#tentang-pelatihan">Deskripsi</a></li>
                <li class="nav-item"><a class="nav-link px-0 text-secondary" href="#modul-pelatihan">Silabus</a></li>
                <li class="nav-item"><a class="nav-link px-0 text-secondary" href="#persyaratan-peserta">Persyaratan</a></li>
                <li class="nav-item"><a class="nav-link px-0 text-secondary" href="#fasilitas-pelatihan">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link px-0 text-secondary" href="#metode-pelatihan">Training Method</a></li>
                <li class="nav-item"><a class="nav-link px-0 text-secondary" href="#jadwal-pelatihan">Jadwal</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Detail & Sidebar Form -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <!-- Left Column: Content Sections -->
                <div class="col-lg-8">
                    <!-- Tentang Pelatihan -->
                    <div id="tentang-pelatihan" class="fc-section-anchor mb-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Tentang Pelatihan</h2>
                        <div class="text-secondary lh-lg">
                            <?php echo $content_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    </div>

                    <!-- Modul yang Dipelajari -->
                    <div id="modul-pelatihan" class="fc-section-anchor mb-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Modul yang Dipelajari</h2>
                        <div class="accordion" id="fcModulAccordion">
                            <?php foreach ($modules as $idx => $mod) :
                                $heading_id  = 'fcHeading' . $idx;
                                $collapse_id = 'fcCollapse' . $idx;
                                $is_open     = ($idx === 0 || $idx === 1);
                            ?>
                                <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                                    <h3 class="accordion-header" id="<?php echo esc_attr($heading_id); ?>">
                                        <button
                                            class="accordion-button <?php echo $is_open ? '' : 'collapsed'; ?> fw-semibold text-dark bg-light"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                                            aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                                            aria-controls="<?php echo esc_attr($collapse_id); ?>"
                                        >
                                            <?php echo esc_html($mod['title']); ?>
                                        </button>
                                    </h3>
                                    <div
                                        id="<?php echo esc_attr($collapse_id); ?>"
                                        class="accordion-collapse collapse <?php echo $is_open ? 'show' : ''; ?>"
                                        aria-labelledby="<?php echo esc_attr($heading_id); ?>"
                                    >
                                        <div class="accordion-body bg-white">
                                            <?php foreach ($mod['items'] as $sub) : ?>
                                                <div class="fc-list-row">
                                                    <i class="bi bi-check2-circle text-primary mt-1"></i>
                                                    <span><?php echo esc_html($sub); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Persyaratan Peserta -->
                    <div id="persyaratan-peserta" class="fc-section-anchor mb-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Persyaratan Peserta</h2>
                        <div class="fc-list-card">
                            <?php foreach ($requirements as $req) : ?>
                                <div class="fc-list-row">
                                    <i class="bi bi-file-earmark-check text-primary mt-1"></i>
                                    <span><?php echo esc_html($req); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div id="fasilitas-pelatihan" class="fc-section-anchor mb-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Fasilitas</h2>
                        <div class="fc-list-card">
                            <?php foreach ($facilities as $fac) : ?>
                                <div class="fc-list-row">
                                    <i class="bi bi-patch-check text-primary mt-1"></i>
                                    <span><?php echo esc_html($fac); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Training Method -->
                    <div id="metode-pelatihan" class="fc-section-anchor mb-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Training Method</h2>
                        <div class="fc-list-card">
                            <?php foreach ($methods as $mth) : ?>
                                <div class="fc-list-row">
                                    <i class="bi bi-easel2 text-primary mt-1"></i>
                                    <span><?php echo esc_html($mth); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Jadwal Pelatihan Tersedia -->
                    <div id="jadwal-pelatihan" class="fc-section-anchor">
                        <h2 class="h4 fw-bold text-dark mb-3">Jadwal Pelatihan Tersedia</h2>
                        <div class="table-responsive rounded-3 border overflow-hidden">
                            <table class="table fc-schedule-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Jadwal</th>
                                        <th>Metode</th>
                                        <th>Kota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($schedules as $sch) : ?>
                                        <tr>
                                            <td>
                                                <i class="bi bi-calendar3 text-primary me-2"></i>
                                                <?php echo esc_html($sch['tanggal']); ?>
                                            </td>
                                            <td><?php echo esc_html($sch['metode']); ?></td>
                                            <td><?php echo esc_html($sch['lokasi']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Registration Form -->
                <div class="col-lg-4" id="form-daftar-pelatihan">
                    <div class="fc-sidebar-card">
                        <form id="fcDetailRegForm" novalidate>
                            <div class="mb-3">
                                <label for="fcDetailJadwal" class="form-label small fw-semibold text-dark">
                                    Pilih Jadwal <span class="text-danger">*</span>
                                </label>
                                <select id="fcDetailJadwal" name="jadwal" class="form-select form-select-sm py-2" required>
                                    <option value="">Pilih Jadwal Pelatihan</option>
                                    <?php foreach ($schedules as $sch) :
                                        $val = $sch['tanggal'] . ' (' . $sch['metode'] . ' - ' . $sch['lokasi'] . ')';
                                    ?>
                                        <option value="<?php echo esc_attr($val); ?>"><?php echo esc_html($val); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Silakan pilih jadwal pelatihan.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fcDetailPerusahaan" class="form-label small fw-semibold text-dark">
                                    Nama Perusahaan <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="fcDetailPerusahaan"
                                    name="nama_perusahaan"
                                    class="form-control form-control-sm py-2"
                                    placeholder="Masukkan Nama Perusahaan"
                                    required
                                >
                                <div class="invalid-feedback">Nama perusahaan wajib diisi.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fcDetailEmail" class="form-label small fw-semibold text-dark">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="fcDetailEmail"
                                    name="email"
                                    class="form-control form-control-sm py-2"
                                    placeholder="Masukkan Email"
                                    required
                                >
                                <div class="invalid-feedback">Alamat email aktif wajib diisi.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fcDetailHp" class="form-label small fw-semibold text-dark">
                                    No. HP <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="fcDetailHp"
                                    name="no_hp"
                                    class="form-control form-control-sm py-2"
                                    placeholder="Masukkan No. HP"
                                    required
                                >
                                <div class="invalid-feedback">Nomor HP / WhatsApp wajib diisi.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fcDetailMetode" class="form-label small fw-semibold text-dark">
                                    Metode Pelatihan <span class="text-danger">*</span>
                                </label>
                                <select id="fcDetailMetode" name="metode_pelatihan" class="form-select form-select-sm py-2" required>
                                    <option value="">Pilih Metode Pelatihan</option>
                                    <option value="Offline">Offline</option>
                                    <option value="Online">Online</option>
                                    <option value="Hybrid">Hybrid</option>
                                    <option value="In-House Training">In-House Training</option>
                                </select>
                                <div class="invalid-feedback">Silakan pilih metode pelatihan.</div>
                            </div>

                            <div class="mb-3">
                                <label for="fcDetailPesan" class="form-label small fw-semibold text-dark">
                                    Pesan <span class="text-danger">*</span>
                                </label>
                                <textarea
                                    id="fcDetailPesan"
                                    name="pesan"
                                    rows="3"
                                    class="form-control form-control-sm"
                                    placeholder="Masukkan Pesan"
                                    required
                                ></textarea>
                                <div class="invalid-feedback">Silakan tuliskan pesan atau jumlah peserta.</div>
                            </div>

                            <button type="submit" class="btn fc-btn-primary-navy w-100 py-2">
                                Daftar Pelatihan Sekarang
                            </button>
                        </form>

                        <div id="fcDetailRegSuccess" class="alert alert-success mt-3 mb-0 d-none small">
                            <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i> Pendaftaran Tercatat</div>
                            <p class="mb-2" id="fcDetailRegSummary"></p>
                            <button type="button" id="fcDetailRegAgain" class="btn btn-sm btn-outline-success">
                                Daftar Lagi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Trainings -->
    <section class="py-5 border-top bg-light bg-opacity-50">
        <div class="container">
            <h2 class="h4 fw-bold text-dark mb-4">Pelatihan yang Mungkin Anda Butuhkan</h2>
            <div class="row g-3">
                <?php foreach ($related_items as $rel) : ?>
                    <div class="col-md-4">
                        <a href="<?php echo esc_url($rel['url']); ?>" class="text-decoration-none">
                            <div class="fc-related-card d-flex align-items-center gap-3">
                                <img
                                    src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=300&q=80"
                                    alt="<?php echo esc_attr($rel['title']); ?>"
                                    class="fc-related-thumb"
                                >
                                <div class="min-w-0">
                                    <span class="badge text-bg-primary bg-opacity-10 text-primary mb-1" style="font-size: 0.72rem;">
                                        <?php echo esc_html($rel['kategori']); ?>
                                    </span>
                                    <h3 class="h6 fw-bold text-dark text-truncate mb-1">
                                        <?php echo esc_html($rel['title']); ?>
                                    </h3>
                                    <div class="small text-secondary text-truncate">
                                        <i class="bi bi-geo-alt me-1"></i><?php echo esc_html($rel['lokasi']); ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>



<?php
get_footer();