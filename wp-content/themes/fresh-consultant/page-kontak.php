<?php
/**
 * Template Name: Kontak Kami
 * Description: Halaman Kontak Fresh Consultant
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>



<main class="bg-light bg-opacity-50">
    <!-- Hero -->
    <section class="fc-contact-hero py-5">
        <div class="container py-2">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="badge rounded-pill text-bg-light text-primary mb-2 px-3 py-2">
                        Hubungi Kami
                    </span>
                    <h1 class="fw-bold mb-2">Kontak Fresh Consultant</h1>
                    <p class="text-white-50 mb-0">
                        Konsultasikan kebutuhan pelatihan, sertifikasi kompetensi, maupun program pengembangan SDM perusahaan Anda bersama tim kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Contact Content -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <!-- Left Column: Info Cards -->
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3">
                        <div class="fc-contact-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fc-contact-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <h2 class="h6 fw-bold text-dark mb-1">Alamat Kantor</h2>
                                    <p class="text-secondary small mb-0">
                                        Jl. Palagan Tentara Pelajar, Sleman / Yogyakarta, Daerah Istimewa Yogyakarta
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="fc-contact-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fc-contact-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div>
                                    <h2 class="h6 fw-bold text-dark mb-1">Telepon & WhatsApp</h2>
                                    <p class="text-secondary small mb-0">
                                        +62 812-3456-7890 (Senin – Jumat, 08.00 – 16.30 WIB)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="fc-contact-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fc-contact-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div>
                                    <h2 class="h6 fw-bold text-dark mb-1">Email Resmi</h2>
                                    <p class="text-secondary small mb-0">
                                        info@freshconsultant.id
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact Form -->
                <div class="col-lg-7">
                    <div class="fc-contact-card p-4 p-md-5">
                        <h2 class="h4 fw-bold text-dark mb-1">Kirim Pesan</h2>
                        <p class="text-secondary small mb-4">
                            Isi formulir di bawah ini, tim kami akan segera menghubungi Anda.
                        </p>

                        <form id="fcContactForm" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="fcContactNama" class="form-label small fw-semibold text-dark">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="fcContactNama"
                                        name="nama"
                                        class="form-control py-2"
                                        placeholder="Masukkan nama lengkap"
                                        required
                                    >
                                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="fcContactEmail" class="form-label small fw-semibold text-dark">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="fcContactEmail"
                                        name="email"
                                        class="form-control py-2"
                                        placeholder="nama@perusahaan.com"
                                        required
                                    >
                                    <div class="invalid-feedback">Alamat email valid wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="fcContactHp" class="form-label small fw-semibold text-dark">
                                        No. HP / WhatsApp <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        id="fcContactHp"
                                        name="no_hp"
                                        class="form-control py-2"
                                        placeholder="08xxxxxxxxxx"
                                        required
                                    >
                                    <div class="invalid-feedback">Nomor HP / WhatsApp wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="fcContactSubjek" class="form-label small fw-semibold text-dark">
                                        Subjek / Topik <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="fcContactSubjek"
                                        name="subjek"
                                        class="form-control py-2"
                                        placeholder="Contoh: Konsultasi Pelatihan K3"
                                        required
                                    >
                                    <div class="invalid-feedback">Subjek pesan wajib diisi.</div>
                                </div>

                                <div class="col-12">
                                    <label for="fcContactPesan" class="form-label small fw-semibold text-dark">
                                        Pesan <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        id="fcContactPesan"
                                        name="pesan"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Tuliskan kebutuhan pelatihan atau pertanyaan Anda..."
                                        required
                                    ></textarea>
                                    <div class="invalid-feedback">Isi pesan wajib diisi.</div>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn fc-btn-navy px-4 py-2">
                                        <i class="bi bi-send me-1"></i> Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div id="fcContactSuccess" class="alert alert-success mt-4 mb-0 d-none">
                            <div class="fw-bold mb-1">
                                <i class="bi bi-check-circle-fill me-1"></i> Pesan Berhasil Dikirim
                            </div>
                            <p class="small mb-2" id="fcContactSummary"></p>
                            <button type="button" id="fcContactReset" class="btn btn-sm btn-outline-success">
                                Kirim Pesan Lain
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


<?php
get_footer();