<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= $this->session->flashdata('success_msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= $this->session->flashdata('error_msg') ?></div>
        <?php endif; ?>

        <!-- ================= BANNER AUDIT ================= -->
        <div class="audit-banner" role="note" aria-label="Informasi mode audit">
            <div class="audit-banner__main">
                <div class="audit-banner__icon"><i class="bx bx-user-check"></i></div>
                <div>
                    <h5 class="audit-banner__title"><i class="bx bx-clipboard"></i> MODE DATA AUDIT</h5>
                    <p class="audit-banner__text">
                        Anda sedang mengedit <strong>salinan data audit</strong> untuk keperluan <strong>Audit QC System</strong>. Perubahan hanya berlaku pada salinan audit dan tidak memengaruhi data operasional utama.
                    </p>
                    <div class="audit-banner__chips">
                        <span class="audit-banner__chip"><i class="bx bx-shield-alt-2"></i> Data operasional aman</span>
                        <span class="audit-banner__chip"><i class="bx bx-history"></i> Perubahan tercatat</span>
                    </div>
                </div>
            </div>
            <span class="audit-banner__badge"><i class="bx bx-check-double"></i> AUDIT PERSISTENCE ACTIVE</span>
        </div>

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
             <h3 class="app-title"><i class="bx bx-user-check"></i> PEMERIKSAAN SANITASI</h3>
             <div class="app-actions">
                <a href="<?= base_url('pem_sanitasi') ?>" class="btn btn-secondary btn-sm" title="Kembali ke Data Operasional">
                    <i class="bx bx-arrow-back"></i> Data Operasional
                </a>
            </div>
        </div>

        <div class="app-card-body">
            <!-- TOOLBAR -->
            <div class="app-toolbar">
                <div class="app-toolbar-left">
                    <div class="app-field">
                        <label for="tanggalFilter">Tanggal</label>
                        <input type="date" id="tanggalFilter" class="app-input">
                    </div>
                    <?php if (can_access('can access export excel')): ?>
                        <button type="button" id="btnPrint" class="btn btn-success btn-sm">
                            <i class="bx bx-printer"></i> Cetak Excel
                        </button>
                    <?php endif; ?>
                    <button type="button" id="btnReset" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-reset"></i> Reset
                    </button>
                </div>
                <div class="app-toolbar-right">
                    <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari data...">
                </div>
            </div>

            <!-- TABEL -->
            <div class="app-table-area">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th title="Pilih untuk cetak"><i class="bx bx-printer"></i></th>
                            <th>No</th>
                            <th>Tanggal / Shift</th>
                            <th>Pukul</th>
                            <th>Standar (50 ppm)</th>
                            <th>Aktual Hand Basin</th>
                            <th>Dibuat Oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ================= MODAL INFO STATUS ================= -->
<div class="modal fade app-modal" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusTitle">Status</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="detail-table">
                    <tr><th>Status</th><td><span id="statusBadge" class="status-badge static"></span></td></tr>
                    <tr><th>Oleh</th><td id="statusNama"></td></tr>
                    <tr><th>Tanggal</th><td id="statusTgl"></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= LIGHTBOX GAMBAR ================= -->
<div id="imgLightbox" aria-hidden="true">
    <span class="lb-close">&times;</span>
    <img src="" alt="Preview">
</div>

<script>
    // harus global supaya onerror="imgMissing(this)" di HTML tabel bisa memanggilnya
    function imgMissing(img) {
        var span = document.createElement('span');
        span.className = 'img-missing';
        span.textContent = 'Foto tidak ditemukan';
        img.replaceWith(span);
    }

    $(document).ready(function () {

        var BASE_URL = '<?= base_url() ?>';
        var terpilih = {};   // centang cetak lintas halaman

        // 1. DATATABLE SERVER-SIDE (ke halaman audit)
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            order: [[2, 'desc']],

            ajax: {
                url: BASE_URL + 'pem_sanitasi/audit',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#tanggalFilter').val() || '';
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                { orderable: false, targets: [0, 1, 5, 8] },
                { className: 'text-center', targets: [0, 1, 2, 3, 4, 5, 6, 8] },
                { visible: <?= can_access('can access export excel') ? 'true' : 'false' ?>, targets: 0 }
            ],

            language: {
                processing: "Memuat data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
            },

            drawCallback: function () {
                $('#dataTable .row-check').each(function () {
                    this.checked = !!terpilih[this.value];
                });
            }
        });

        // 2. CENTANG CETAK
        $(document).on('change', '.row-check', function () {
            if (this.checked) {
                terpilih[this.value] = true;
            } else {
                delete terpilih[this.value];
            }
        });

        // 3. FILTER, CARI, RESET
        $('#tanggalFilter').on('change', function () {
            table.ajax.reload();
        });

        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        $('#btnReset').on('click', function () {
            $('#tanggalFilter').val('');
            $('#searchBox').val('');
            terpilih = {};
            $('.row-check').prop('checked', false);
            table.search('').ajax.reload();
        });

        // 4. POP UP INFO STATUS
        var labelStatus = {
            'SPV':      { 0: 'Belum Disetujui', 1: 'Disetujui', 2: 'Tidak Disetujui' },
            'Produksi': { 0: 'Belum Diketahui', 1: 'Diketahui', 2: 'Tidak Diketahui' }
        };

        $(document).on('click', '.btn-status', function () {
            var tombol = $(this);
            var jenis  = tombol.attr('data-jenis');
            var status = tombol.attr('data-status');
            $('#statusTitle').text('Status ' + jenis);
            $('#statusBadge')
            .attr('class', 'status-badge static status-' + status)
            .text(labelStatus[jenis][status]);
            $('#statusNama').text(tombol.attr('data-nama') || '-');
            $('#statusTgl').text(tombol.attr('data-tgl') || '-');
            $('#statusModal').modal('show');
        });

        // 5. TUTUP MODAL
        $(document).on('click', '.app-modal [data-dismiss="modal"], .app-modal .close', function (e) {
            e.preventDefault();
            $(this).closest('.modal').modal('hide');
        });

        // 6. LIGHTBOX GAMBAR
        function tutupLightbox() {
            $('#imgLightbox').removeClass('show').attr('aria-hidden', 'true');
            $('#imgLightbox img').attr('src', '');
        }

        $(document).on('click', '.img-zoom', function (e) {
            e.stopPropagation();
            $('#imgLightbox img').attr('src', $(this).attr('src'));
            $('#imgLightbox').addClass('show').attr('aria-hidden', 'false');
        });

        $('#imgLightbox').on('click', tutupLightbox);

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $('#imgLightbox').hasClass('show')) {
                tutupLightbox();
            }
        });

        // 7. CETAK EXCEL
        $('#btnPrint').on('click', function () {
            var ids = Object.keys(terpilih);
            if (ids.length === 0) {
                alert('Pilih data yang akan dicetak');
                return;
            }
            window.location.href = BASE_URL + 'pem_sanitasi/print_multiple_excel?uuids=' + ids.join(',');
        });

        // 8. PESAN FLASH HILANG OTOMATIS
        setTimeout(function () {
            $('.flash-alert').fadeOut();
        }, 3000);
    });
</script>