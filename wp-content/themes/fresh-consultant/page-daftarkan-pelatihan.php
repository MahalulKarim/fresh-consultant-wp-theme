<?php
/**
 * Template Name: Daftarkan Pelatihan Anda
 */

get_header();

$panel_img_url = 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1000&auto=format&fit=crop&q=80';$pre_judul     = isset($_GET['judul']) ? sanitize_text_field(wp_unslash($_GET['judul'])) : '';
?>

<main class="fc-reg-page py-5">
    <div class="container py-2 py-md-4">
        <div class="fc-reg-card mx-auto">
            <div class="row g-0">

                <!-- PANEL KIRI -->
                <div class="col-lg-4 fc-reg-left d-flex flex-column justify-content-between">
                    <div class="p-4 p-md-5 pb-3 position-relative z-1">
                        <h1 class="fc-reg-left-title mb-2">
                            Pendaftaran<br>Pelatihan
                        </h1>
                        <p class="fc-reg-left-subtitle mb-0">
                            Lengkapi data secara bertahap
                        </p>
                    </div>

                    <div class="fc-reg-photo-wrap mt-auto">
                        <img src="<?php echo esc_url($panel_img_url); ?>"
                             alt="Tenaga kerja lapangan Fresh Consultant"
                             class="fc-reg-photo w-100 h-100 object-fit-cover">
                    </div>
                </div>

                <!-- PANEL KANAN (MULTI-STEP FORM) -->
                <div class="col-lg-8 fc-reg-right p-4 p-md-5">
                    <h2 class="fc-reg-heading mb-4">
                        Daftarkan kebutuhan pelatihan Anda
                    </h2>

                    <!-- STEPPER / PROGRESS BAR -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span id="fcStepLabel" class="fc-step-current">Langkah 1 dari 3</span>
                            <span id="fcStepTitleRight" class="fc-step-right-label">Kebutuhan Pelatihan</span>
                        </div>
                        <div class="fc-progress-track">
                            <div id="fcProgressBar" class="fc-progress-fill" style="width: 33.33%;"></div>
                        </div>
                    </div>

                    <form id="fcMultiStepForm" novalidate>

                        <!-- LANGKAH 1 -->
                        <div class="fc-step-panel" data-step="1">
                            <div class="fc-step-section-title mb-3">
                                Informasi Pelatihan
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fcJudulPelatihan" class="form-label fc-label">
                                        Judul Pelatihan
                                    </label>
                                    <input type="text"
                                           id="fcJudulPelatihan"
                                           name="judul_pelatihan"
                                           value="<?php echo esc_attr($pre_judul); ?>"
                                           class="form-control fc-pill-input"
                                           placeholder="Masukan judul pelatihan">
                                </div>

                                <div class="col-md-6">
                                    <label for="fcJumlahPeserta" class="form-label fc-label">
                                        Jumlah Peserta
                                    </label>
                                    <input type="text"
                                           id="fcJumlahPeserta"
                                           name="jumlah_peserta"
                                           class="form-control fc-pill-input"
                                           placeholder="Contoh : 10 Peserta">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="fcNamaPerusahaan" class="form-label fc-label">
                                    Nama Perusahaan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="fcNamaPerusahaan"
                                       name="nama_perusahaan"
                                       class="form-control fc-pill-input"
                                       placeholder="Masukan nama perusahaan"
                                       required>
                                <div class="invalid-feedback">
                                    Nama perusahaan wajib diisi.
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-2">
                                <button type="button"
                                        id="fcNextStep1"
                                        class="btn fc-btn-pill px-4 py-2">
                                    Selanjutnya >
                                </button>
                            </div>
                        </div>

                        <!-- LANGKAH 2 -->
                        <div class="fc-step-panel d-none" data-step="2">
                            <div class="fc-step-section-title mb-3">
                                Detail Pelaksanaan & Kontak
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fcMetodePelatihan" class="form-label fc-label">
                                        Metode Pelaksanaan
                                    </label>
                                    <select id="fcMetodePelatihan"
                                            name="metode_pelatihan"
                                            class="form-select fc-pill-input">
                                        <option value="Online">Online</option>
                                        <option value="Offline">Offline</option>
                                        <option value="Hybrid">Hybrid</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="fcLokasiPelatihan" class="form-label fc-label">
                                        Kota / Lokasi Pelaksanaan
                                    </label>
                                    <input type="text"
                                           id="fcLokasiPelatihan"
                                           name="lokasi_pelatihan"
                                           class="form-control fc-pill-input"
                                           placeholder="Contoh : Yogyakarta / Sleman">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fcNamaPic" class="form-label fc-label">
                                        Nama Penanggung Jawab (PIC) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           id="fcNamaPic"
                                           name="nama_pic"
                                           class="form-control fc-pill-input"
                                           placeholder="Masukan nama PIC"
                                           required>
                                    <div class="invalid-feedback">
                                        Nama PIC wajib diisi.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="fcKontakPic" class="form-label fc-label">
                                        No. WhatsApp / Telepon <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           id="fcKontakPic"
                                           name="kontak_pic"
                                           class="form-control fc-pill-input"
                                           placeholder="Contoh : 081234567890"
                                           required>
                                    <div class="invalid-feedback">
                                        Nomor WhatsApp / telepon wajib diisi.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="fcEmailPic" class="form-label fc-label">
                                    Email Perusahaan
                                </label>
                                <input type="email"
                                       id="fcEmailPic"
                                       name="email_pic"
                                       class="form-control fc-pill-input"
                                       placeholder="nama@perusahaan.com">
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <button type="button"
                                        id="fcPrevStep2"
                                        class="btn fc-btn-outline-pill px-4 py-2">
                                    < Kembali
                                </button>
                                <button type="button"
                                        id="fcNextStep2"
                                        class="btn fc-btn-pill px-4 py-2">
                                    Selanjutnya >
                                </button>
                            </div>
                        </div>

                        <!-- LANGKAH 3 -->
                        <div class="fc-step-panel d-none" data-step="3">
                            <div class="fc-step-section-title mb-3">
                                Konfirmasi Kebutuhan Pelatihan
                            </div>

                            <div class="mb-3">
                                <label for="fcCatatanTambahan" class="form-label fc-label">
                                    Catatan / Jadwal Diharapkan
                                </label>
                                <textarea id="fcCatatanTambahan"
                                          name="catatan_tambahan"
                                          rows="3"
                                          class="form-control fc-textarea-rounded"
                                          placeholder="Tuliskan rencana waktu pelatihan, sertifikasi khusus, atau kebutuhan tambahan..."></textarea>
                            </div>

                            <div class="fc-summary-box p-3 rounded-3 mb-4">
                                <div class="small fw-semibold mb-2 text-dark">Ringkasan Data Pendaftaran</div>
                                <div class="row g-2 small text-muted">
                                    <div class="col-sm-6">
                                        <strong class="text-dark">Judul:</strong>
                                        <span id="fcSumJudul">-</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <strong class="text-dark">Jumlah Peserta:</strong>
                                        <span id="fcSumPeserta">-</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <strong class="text-dark">Perusahaan:</strong>
                                        <span id="fcSumPerusahaan">-</span>
                                    </div>
                                    <div class="col-sm-6">
                                        <strong class="text-dark">Metode & Lokasi:</strong>
                                        <span id="fcSumMetodeLokasi">-</span>
                                    </div>
                                    <div class="col-12">
                                        <strong class="text-dark">PIC & Kontak:</strong>
                                        <span id="fcSumPic">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <button type="button"
                                        id="fcPrevStep3"
                                        class="btn fc-btn-outline-pill px-4 py-2">
                                    < Kembali
                                </button>
                                <button type="submit"
                                        class="btn fc-btn-pill px-4 py-2">
                                    Kirim Pendaftaran
                                </button>
                            </div>
                        </div>

                        <!-- NOTIFIKASI SUKSES -->
                        <div id="fcSuccessBox" class="d-none pt-2">
                            <div class="alert alert-success border-0 rounded-3 p-4 mb-3">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                                    <div>
                                        <h5 class="fw-bold mb-1">Pendaftaran Kebutuhan Pelatihan Terkirim</h5>
                                        <p class="mb-0 small">
                                            Terima kasih, <strong id="fcDonePic"></strong> dari <strong id="fcDonePerusahaan"></strong>. Tim Fresh Consultant akan segera menghubungi Anda terkait program <strong id="fcDoneJudul"></strong>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="fcResetFormBtn" class="btn fc-btn-outline-pill px-4 py-2">
                                Daftarkan Kebutuhan Lain
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>