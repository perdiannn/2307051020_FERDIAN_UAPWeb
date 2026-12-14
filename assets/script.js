document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------------------------------------------------
    // 1. Pengalih Tab Login & Registrasi pada halaman auth.php
    // ------------------------------------------------------------------------
    const tabButtons = document.querySelectorAll('.tab-btn');
    const authPanels = document.querySelectorAll('.auth-panel');

    if (tabButtons.length > 0 && authPanels.length > 0) {
        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-target');

                // Nonaktifkan semua tombol dan panel tab terlebih dahulu
                tabButtons.forEach(function (item) {
                    item.classList.remove('active');
                });
                authPanels.forEach(function (panel) {
                    panel.classList.remove('is-active');
                });

                // Aktifkan tombol dan panel tab yang dipilih
                btn.classList.add('active');
                const targetPanel = document.getElementById(targetId);
                if (targetPanel) {
                    targetPanel.classList.add('is-active');
                }
            });
        });
    }

    // ------------------------------------------------------------------------
    // 2. Validasi sisi klien tambahan untuk Form Registrasi Panitia
    // ------------------------------------------------------------------------
    const regPassword = document.getElementById('reg_password');
    const regKonfirmasi = document.getElementById('reg_konfirmasi');

    if (regPassword && regKonfirmasi) {
        const cekKecocokanPassword = function () {
            if (regKonfirmasi.value !== '' && regPassword.value !== regKonfirmasi.value) {
                regKonfirmasi.setCustomValidity('Konfirmasi password tidak sama dengan password.');
            } else {
                regKonfirmasi.setCustomValidity('');
            }
        };

        regPassword.addEventListener('input', cekKecocokanPassword);
        regKonfirmasi.addEventListener('input', cekKecocokanPassword);
    }

    // ------------------------------------------------------------------------
    // 3. Konfirmasi sebelum menghapus data peserta pada halaman index.php
    // ------------------------------------------------------------------------
    const tombolHapus = document.querySelectorAll('.btn-hapus');

    tombolHapus.forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            const namaPeserta = link.getAttribute('data-nama') || 'peserta ini';
            const setuju = window.confirm(
                'Apakah Anda yakin ingin menghapus data peserta "' + namaPeserta + '"?'
            );

            if (setuju) {
                const baseHref = link.getAttribute('href');
                const separator = baseHref.includes('?') ? '&' : '?';
                window.location.href = baseHref + separator + 'konfirmasi=ya';
            }
        });
    });
});
