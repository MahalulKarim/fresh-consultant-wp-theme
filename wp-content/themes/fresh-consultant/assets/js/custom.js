
document.addEventListener('DOMContentLoaded', function () {

    // Sticky navbar
    const header = document.querySelector('.site-header');

    function handleScroll() {
        if (!header) return;

        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll();

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function (event) {

            const target = document.querySelector(
                this.getAttribute('href')
            );

            if (target) {
                event.preventDefault();

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

});

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('fcMultiStepForm');
    if (!form) return;

    const panels      = Array.from(form.querySelectorAll('.fc-step-panel'));
    const stepLabel   = document.getElementById('fcStepLabel');
    const stepRight   = document.getElementById('fcStepTitleRight');
    const progressBar = document.getElementById('fcProgressBar');
    const successBox  = document.getElementById('fcSuccessBox');

    const stepMeta = {
        1: { label: 'Langkah 1 dari 3', right: 'Kebutuhan Pelatihan', width: '33.33%' },
        2: { label: 'Langkah 2 dari 3', right: 'Detail & Kontak PIC',  width: '66.66%' },
        3: { label: 'Langkah 3 dari 3', right: 'Konfirmasi Data',     width: '100%' }
    };

    function getCurrentStep() {
        const active = panels.find(function (panel) {
            return !panel.classList.contains('d-none');
        });
        return active ? Number(active.dataset.step) : 1;
    }

    function showStep(stepNum) {
        if (successBox) {
            successBox.classList.add('d-none');
        }

        panels.forEach(function (panel) {
            const match = Number(panel.dataset.step) === stepNum;
            panel.classList.toggle('d-none', !match);
        });

        if (stepMeta[stepNum]) {
            if (stepLabel) stepLabel.textContent = stepMeta[stepNum].label;
            if (stepRight) stepRight.textContent = stepMeta[stepNum].right;
            if (progressBar) progressBar.style.width = stepMeta[stepNum].width;
        }
    }

    function validateStep(stepNum) {
        const currentPanel = panels.find(function (panel) {
            return Number(panel.dataset.step) === stepNum;
        });
        if (!currentPanel) return true;

        let isValid = true;
        const fields = currentPanel.querySelectorAll('[required]');

        fields.forEach(function (field) {
            const empty = !field.value || !field.value.trim();
            field.classList.toggle('is-invalid', empty);
            if (empty && isValid) {
                isValid = false;
                field.focus();
            }
        });

        return isValid;
    }

    function populateSummary() {
        const setText = function (id, val) {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        const judulEl      = document.getElementById('fcJudulPelatihan');
        const pesertaEl    = document.getElementById('fcJumlahPeserta');
        const perusahaanEl = document.getElementById('fcNamaPerusahaan');
        const metodeEl     = document.getElementById('fcMetodePelatihan');
        const lokasiEl     = document.getElementById('fcLokasiPelatihan');
        const picEl        = document.getElementById('fcNamaPic');
        const kontakEl     = document.getElementById('fcKontakPic');

        const judul      = judulEl && judulEl.value.trim() ? judulEl.value.trim() : 'Program Pelatihan';
        const peserta    = pesertaEl && pesertaEl.value.trim() ? pesertaEl.value.trim() : '-';
        const perusahaan = perusahaanEl && perusahaanEl.value.trim() ? perusahaanEl.value.trim() : '-';
        const metode     = metodeEl && metodeEl.value ? metodeEl.value : 'Online';
        const lokasi     = lokasiEl && lokasiEl.value.trim() ? lokasiEl.value.trim() : '-';
        const pic        = picEl && picEl.value.trim() ? picEl.value.trim() : '-';
        const kontak     = kontakEl && kontakEl.value.trim() ? kontakEl.value.trim() : '-';

        setText('fcSumJudul', judul);
        setText('fcSumPeserta', peserta);
        setText('fcSumPerusahaan', perusahaan);
        setText('fcSumMetodeLokasi', metode + ' / ' + lokasi);
        setText('fcSumPic', pic + ' (' + kontak + ')');
    }

    form.addEventListener('input', function (e) {
        if (e.target && e.target.classList) {
            e.target.classList.remove('is-invalid');
        }
    });

    form.addEventListener('click', function (e) {
        const btn = e.target.closest('button');
        if (!btn) return;

        const text = (btn.textContent || '').toLowerCase();
        const id   = btn.id || '';
        const step = getCurrentStep();

        if (id === 'fcNextStep1' || (step === 1 && (text.includes('selanjutnya') || text.includes('lanjutkan')))) {
            e.preventDefault();
            if (validateStep(1)) {
                showStep(2);
            }
            return;
        }

        if (id === 'fcNextStep2' || (step === 2 && (text.includes('selanjutnya') || text.includes('lanjutkan')))) {
            e.preventDefault();
            if (validateStep(2)) {
                populateSummary();
                showStep(3);
            }
            return;
        }

        if (id === 'fcPrevStep2' || (step === 2 && text.includes('kembali'))) {
            e.preventDefault();
            showStep(1);
            return;
        }

        if (id === 'fcPrevStep3' || (step === 3 && text.includes('kembali'))) {
            e.preventDefault();
            showStep(2);
            return;
        }

        if (id === 'fcResetFormBtn') {
            e.preventDefault();
            form.reset();
            showStep(1);
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validateStep(1)) {
            showStep(1);
            return;
        }
        if (!validateStep(2)) {
            showStep(2);
            return;
        }

        const perusahaanEl = document.getElementById('fcNamaPerusahaan');
        const picEl        = document.getElementById('fcNamaPic');
        const judulEl      = document.getElementById('fcJudulPelatihan');

        const donePerusahaan = document.getElementById('fcDonePerusahaan');
        const donePic        = document.getElementById('fcDonePic');
        const doneJudul      = document.getElementById('fcDoneJudul');

        if (donePerusahaan) donePerusahaan.textContent = perusahaanEl ? perusahaanEl.value.trim() : '-';
        if (donePic) donePic.textContent = picEl ? picEl.value.trim() : '-';
        if (doneJudul) doneJudul.textContent = judulEl && judulEl.value.trim() ? judulEl.value.trim() : 'Program Pelatihan';

        panels.forEach(function (panel) {
            panel.classList.add('d-none');
        });

        if (progressBar) progressBar.style.width = '100%';
        if (stepLabel) stepLabel.textContent = 'Selesai';
        if (stepRight) stepRight.textContent = 'Terkirim';
        if (successBox) successBox.classList.remove('d-none');
    });

    showStep(1);
});

document.addEventListener('DOMContentLoaded', function () {
    const regForm = document.getElementById('fcDetailRegForm');
    const successBox = document.getElementById('fcDetailRegSuccess');
    const summaryEl = document.getElementById('fcDetailRegSummary');
    const againBtn = document.getElementById('fcDetailRegAgain');

    if (!regForm) return;

    regForm.addEventListener('input', function (e) {
        if (e.target && e.target.classList) {
            e.target.classList.remove('is-invalid');
        }
    });

    regForm.addEventListener('change', function (e) {
        if (e.target && e.target.classList) {
            e.target.classList.remove('is-invalid');
        }
    });

    regForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const requiredFields = Array.from(regForm.querySelectorAll('[required]'));
        let valid = true;

        requiredFields.forEach(function (field) {
            const val = (field.value || '').trim();
            const emailOk = field.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
            const ok = val.length > 0 && emailOk;
            field.classList.toggle('is-invalid', !ok);
            if (!ok && valid) {
                valid = false;
                field.focus();
            }
        });

        if (!valid) return;

        const perusahaan = document.getElementById('fcDetailPerusahaan').value.trim();
        const jadwal = document.getElementById('fcDetailJadwal').value.trim();
        const metode = document.getElementById('fcDetailMetode').value.trim();

        if (summaryEl) {
            summaryEl.textContent = 'Permintaan pendaftaran untuk ' + perusahaan + ' (' + metode + ' — ' + jadwal + ') telah siap diproses.';
        }

        regForm.classList.add('d-none');
        if (successBox) successBox.classList.remove('d-none');
    });

    if (againBtn) {
        againBtn.addEventListener('click', function () {
            regForm.reset();
            regForm.querySelectorAll('.is-invalid').forEach(function (el) {
                el.classList.remove('is-invalid');
            });
            if (successBox) successBox.classList.add('d-none');
            regForm.classList.remove('d-none');
        });
    }
});
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('fcContactForm');
    const successBox = document.getElementById('fcContactSuccess');
    const summaryEl = document.getElementById('fcContactSummary');
    const resetBtn = document.getElementById('fcContactReset');

    if (!form) return;

    form.addEventListener('input', function (e) {
        if (e.target && e.target.classList) {
            e.target.classList.remove('is-invalid');
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const fields = Array.from(form.querySelectorAll('[required]'));
        let isValid = true;

        fields.forEach(function (field) {
            const val = (field.value || '').trim();
            const emailValid = field.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
            const ok = val.length > 0 && emailValid;
            field.classList.toggle('is-invalid', !ok);
            if (!ok && isValid) {
                isValid = false;
                field.focus();
            }
        });

        if (!isValid) return;

        const nama = document.getElementById('fcContactNama').value.trim();
        const subjek = document.getElementById('fcContactSubjek').value.trim();

        if (summaryEl) {
            summaryEl.textContent = 'Terima kasih, ' + nama + '. Pesan Anda terkait "' + subjek + '" telah tercatat.';
        }

        form.classList.add('d-none');
        if (successBox) successBox.classList.remove('d-none');
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            form.reset();
            form.querySelectorAll('.is-invalid').forEach(function (el) {
                el.classList.remove('is-invalid');
            });
            if (successBox) successBox.classList.add('d-none');
            form.classList.remove('d-none');
        });
    }
});