<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- ================= PESAN (BERHASIL / GAGAL) ================= -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= $this->session->flashdata('success_msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= $this->session->flashdata('error_msg') ?></div>
        <?php endif; ?>
        <!-- Pesan hasil AJAX (verifikasi) -->
        <div id="ajaxAlert"></div>


        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <!-- JUDUL + TOMBOL --> 
            <div class="app-card-header">
                <h3 class="app-title">KEBERSIHAN RUANG PRODUKSI</h3>
                <div class="app-actions">
                   <?php if (can_access('can access recycle')): ?>
                    <a href="<?= base_url('keb_produksi/trash') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-trash"></i> Sampah
                    </a>
                <?php endif; ?>
                <?php if (can_access('can access add button')): ?>
                    <a href="<?= base_url('keb_produksi/tambah') ?>" class="btn btn-primary btn-sm">
                        <i class="bx bxs-plus-circle"></i> Tambah
                    </a>
                <?php endif; ?>
                <?php if (can_access('can access audit page')): ?>
                    <a href="<?= base_url('keb_produksi/audit') ?>" class="btn btn-sm btn-audit">
                        <i class="bx bx-user-check"></i> Audit
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="app-card-body">
            <!-- ================= TOOLBAR FILTER ================= -->
            <div class="app-toolbar">
                <div class="app-toolbar-left">
                    <div class="app-field">
                        <label for="tanggalFilter">Tanggal</label>
                        <input type="date" id="tanggalFilter" class="app-input">
                    </div>
                    <!-- MULTI VERIFIKASI -->
                    <?php if (can_access('can access approve button')): ?>
                        <button type="button" id="btnMultiProduksi" class="btn btn-produksi btn-sm" disabled>
                            <i class="bx bx-task"></i> Diketahui Semua
                        </button>
                    <?php endif; ?>
                    <?php if (can_access('can access verify button')): ?>
                        <button type="button" id="btnMultiSpv" class="btn btn-spv btn-sm" disabled>
                            <i class="bx bx-badge-check"></i> Setujui Semua
                        </button>
                    <?php endif; ?>
                    <!-- CETAK DAN RESET -->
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

            <!-- ================= RINGKASAN DATA ================= -->
            <div class="app-summary">
                <div class="summary-item summary-total">
                    <i class="bx bx-list-ul"></i>
                    <span class="summary-label">Total Data</span>
                    <b class="summary-num">
                        <span class="sum-total">0</span>
                    </b>
                </div>
                <div class="summary-item summary-produksi">
                    <i class="bx bx-task"></i>
                    <span class="summary-label">Diketahui Produksi</span>
                    <b class="summary-num">
                        <span id="sumProduksi">0</span> /
                        <span class="sum-total">0</span>
                    </b>
                </div>
                <div class="summary-item summary-spv">
                    <i class="bx bx-badge-check"></i>
                    <span class="summary-label">Disetujui SPV</span>
                    <b class="summary-num">
                        <span id="sumSpv">0</span> /
                        <span class="sum-total">0</span>
                    </b>
                </div>
            </div>

            <!-- ================= TABEL DATA ================= -->
            <div class="app-table-area">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th title="Pilih untuk cetak">
                                <i class="bx bx-printer"></i>
                            </th>
                            <th>No</th>
                            <th>Tanggal / Shift</th>
                            <th>Dibuat Oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data dari model melalui DataTables -->
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
</div>

<!-- KUMPULAN MODAL -->
<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade app-modal" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Kebersihan Ruang Produksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="detail-table" id="detailBody"></table>
                <div id="detailArea"></div>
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
                    <tr>
                        <th>Status</th>
                        <td>
                            <span id="statusBadge" class="status-badge static"></span>
                        </td>
                    </tr>
                    <tr>
                        <th>Oleh</th>
                        <td id="statusNama"></td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td id="statusTgl"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL PERSETUJUAN SPV (SATU DATA) ================= -->
<div class="modal fade app-modal" id="modalSpv" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <form action="<?= base_url('keb_produksi/verifikasi_spv') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Supervisor</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon spv">
                        <i class="bx bx-badge-check"></i>
                    </div>
                    <div class="verif-text">
                        Apakah Anda menyetujui data kebersihan ruang produksi ini?
                    </div>
                    <div class="verif-user">
                        Disetujui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="uuid" class="verif-uuid">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger">
                        Tidak Disetujui
                    </button>
                    <button type="submit" name="status" value="1" class="btn btn-success">
                        Disetujui
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL DIKETAHUI PRODUKSI (SATU DATA) ================= -->
<div class="modal fade app-modal" id="modalProduksi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <form action="<?= base_url('keb_produksi/verifikasi_produksi') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Diketahui Produksi</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon produksi">
                        <i class="bx bx-cog"></i>
                    </div>
                    <div class="verif-text">
                        Apakah Anda mengetahui data kebersihan ruang produksi ini?
                    </div>
                    <div class="verif-user">
                        Diketahui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="uuid" class="verif-uuid">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger">
                        Tidak Diketahui
                    </button>
                    <button type="submit" name="status" value="1" class="btn btn-success">
                        Diketahui
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL PERSETUJUAN SPV MULTI ================= -->
<div class="modal fade app-modal" id="modalMultiSpv" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content">
            <form action="<?= base_url('keb_produksi/verifikasi_multi_spv') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Supervisor (Semua)</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon spv">
                        <i class="bx bx-badge-check"></i>
                    </div>
                    <div class="verif-text" id="multiSpvText"></div>
                    <div class="verif-user">
                        Disetujui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="tanggal" id="multiSpvTanggal">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger" id="multiSpvTidak">
                        Tidak Disetujui
                    </button>
                    <button type="submit" name="status" value="1" class="btn btn-success" id="multiSpvYa">
                        Disetujui
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL DIKETAHUI PRODUKSI MULTI ================= -->
<div class="modal fade app-modal" id="modalMultiProduksi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content">
            <form action="<?= base_url('keb_produksi/verifikasi_multi_produksi') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Diketahui Produksi (Semua)</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon produksi">
                        <i class="bx bx-cog"></i>
                    </div>
                    <div class="verif-text" id="multiProduksiText"></div>
                    <div class="verif-user">
                        Diketahui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="tanggal" id="multiProduksiTanggal">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger" id="multiProduksiTidak">
                        Tidak Diketahui
                    </button>
                    <button type="submit" name="status" value="1" class="btn btn-success" id="multiProduksiYa">
                        Diketahui
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
    $(document).ready(function () {

        var BASE_URL = '<?= base_url() ?>';
        // VARIABEL GLOBAL
        // Menyimpan centang cetak lintas halaman dan filter
        var terpilih = {};
        // Timer pop up pesan
        var timerPesan = null;

        // FUNGSI BANTU
        // Escape teks agar aman dimasukkan ke HTML
        function esc(teks) {
            return $('<div>').text(teks == null ? '' : teks).html();
        }

        // Tampilkan pesan (alert) dan hilangkan otomatis
        function tampilPesan(judul, pesan) {
            var tipe = (judul === 'Berhasil') ? 'success' : 'danger';
            $('#ajaxAlert').html('<div class="alert alert-' + tipe + '">' + esc(pesan) + '</div>');

            clearTimeout(timerPesan);
            timerPesan = setTimeout(function () {
                $('#ajaxAlert').empty();
            }, 3000);
        }

        // Format tanggal YYYY-MM-DD menjadi DD-MM-YYYY
        function formatTanggal(tanggal) {
            return tanggal.split('-').reverse().join('-');
        }

        // Tutup modal terlebih dahulu, kemudian jalankan callback
        function tutupModal(modal, callback) {
            var sudah = false;
            function lanjut() {
                if (sudah) return;

                sudah = true;
                callback();
            }

            modal.one('hidden.bs.modal', lanjut);
            modal.modal('hide');

            // Cadangan jika event tidak berjalan
            setTimeout(function () {
                if (modal.hasClass('show')) {
                    modal.removeClass('show')
                    .css('display', 'none')
                    .attr('aria-hidden', 'true');

                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('padding-right', '');
                }

                lanjut();
            }, 400);
        }

        // 1. DATATABLE SERVER-SIDE
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',

            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            order: [[2, 'desc']],

            ajax: {
                url: BASE_URL + 'keb_produksi',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#tanggalFilter').val() || '';
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                {
                    orderable: false,
                    targets: [0, 1, 5]
                },
                {
                    className: 'text-center',
                    targets: [0, 1, 2, 3, 4, 5]
                },
                { visible: <?= can_access('can access export excel') ? 'true' : 'false' ?>, targets: 0 },
                { visible: <?= can_access('can access action column') ? 'true' : 'false' ?>, targets: 5 }
            ],

            language: {
                processing: "Memuat data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",

                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "→",
                    previous: "←"
                }
            },

            // Kembalikan centang cetak setelah tabel digambar ulang
            drawCallback: function () {
                $('#dataTable .row-check').each(function () {
                    this.checked = !!terpilih[this.value];
                });
            }
        });

        // 2. RINGKASAN JUMLAH DATA
        function loadSummary() {
            $.getJSON(
                BASE_URL + 'keb_produksi/summary',
                {
                    tanggal: $('#tanggalFilter').val() || ''
                },
                function (s) {
                    $('.sum-total').text(s.total);
                    $('#sumProduksi').text(s.produksi);
                    $('#sumSpv').text(s.spv);
                }
            );
        }

        table.on('draw', loadSummary);

        // 3. CENTANG CETAK LINTAS HALAMAN
        $(document).on('change', '.row-check', function () {
            if (this.checked) {
                terpilih[this.value] = true;
            } else {
                delete terpilih[this.value];
            }
        });

        // 4. FILTER TANGGAL, PENCARIAN, DAN RESET
        // Filter tanggal
        $('#tanggalFilter').on('change', function () {
            var adaTanggal = ($(this).val() !== '');

            $('#btnMultiProduksi, #btnMultiSpv').prop('disabled', !adaTanggal);

            table.ajax.reload();
        });

        // Pencarian
        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        // Reset filter
        $('#btnReset').on('click', function () {
            $('#tanggalFilter').val('');
            $('#searchBox').val('');
            terpilih = {};
            $('.row-check').prop('checked', false);
            $('#btnMultiProduksi, #btnMultiSpv').prop('disabled', true);
            table.search('').ajax.reload();
        });

        // 5. MULTI VERIFIKASI
        // Membuka modal multi berdasarkan jenis verifikasi
        function bukaModalMulti(jenis, prefix, modalId, kataKerja) {
            var tanggal = $('#tanggalFilter').val();
            $.getJSON(
                BASE_URL + 'keb_produksi/count_belum',
                {
                    jenis: jenis,
                    tanggal: tanggal
                },
                function (res) {
                    $('#' + prefix + 'Tanggal').val(tanggal);
                    if (res.jumlah > 0) {
                        $('#' + prefix + 'Text').text(
                            'Apakah Anda ' + kataKerja + ' ' +
                            res.jumlah +
                            ' data yang belum verifikasi pada tanggal ' +
                            formatTanggal(tanggal) + '?'
                        );
                        $('#' + prefix + 'Ya, #' + prefix + 'Tidak').prop('disabled', false);
                    } else {
                        $('#' + prefix + 'Text').text(
                         'Semua data pada tanggal ' +
                         formatTanggal(tanggal) + ' sudah verifikasi.'
                     );
                        $('#' + prefix + 'Ya, #' + prefix + 'Tidak').prop('disabled', true);
                    }
                    $(modalId).modal('show');
                }
            );
        }

        // Multi verifikasi Produksi
        $('#btnMultiProduksi').on('click', function () {
            bukaModalMulti(
                'Produksi',
                'multiProduksi',
                '#modalMultiProduksi',
                'mengetahui'
            );
        });

        // Multi verifikasi SPV
        $('#btnMultiSpv').on('click', function () {
            bukaModalMulti(
                'SPV',
                'multiSpv',
                '#modalMultiSpv',
                'menyetujui'
            );
        });

        // 6. VERIFIKASI SATU DATA
        // Isi UUID ke dalam modal
        $(document).on('click', '.btn-verif', function () {
            $('.verif-uuid').val($(this).attr('data-uuid'));
        });

        // 6B. KIRIM VERIFIKASI MELALUI AJAX
        // Mencegah submit form secara normal
        $('#modalSpv form, #modalProduksi form, #modalMultiSpv form, #modalMultiProduksi form')
        .on('submit', function (e) {
            e.preventDefault();
        });

        // Tangkap tombol submit beserta nilai status (1 / 2)
        $(document).on(
            'click',
            '#modalSpv button[type=submit], #modalProduksi button[type=submit], #modalMultiSpv button[type=submit], #modalMultiProduksi button[type=submit]',
            function (e) {

                e.preventDefault();
                var tombol = $(this);
                var form = tombol.closest('form');
                var modal = tombol.closest('.modal');
                var data = form.serialize() + '&status=' + encodeURIComponent(tombol.val());
                form.find('button[type=submit]').prop('disabled', true);
                $.post(form.attr('action'), data, function (res) {
                    // Reload tabel tanpa kembali ke halaman pertama
                    table.ajax.reload(null, false);
                    tutupModal(modal, function () {
                        tampilPesan(
                            res.status ? 'Berhasil' : 'Gagal',
                            res.message
                        );
                    });
                }, 'json').fail(function (xhr) {
                    tutupModal(modal, function () {
                        tampilPesan(
                            'Gagal',
                            'Terjadi kesalahan (' + xhr.status + ')'
                        );
                    });
                }).always(function () {
                    form.find('button[type=submit]').prop('disabled', false);
                });
            }
        );

        // 7. POP UP INFO STATUS
        var labelStatus = {
            'SPV': {
                0: 'Belum Disetujui',
                1: 'Disetujui',
                2: 'Tidak Disetujui'
            },

            'Produksi': {
                0: 'Belum Diketahui',
                1: 'Diketahui',
                2: 'Tidak Diketahui'
            }
        };

        $(document).on('click', '.btn-status', function () {
            var tombol = $(this);
            var jenis = tombol.attr('data-jenis');
            var status = tombol.attr('data-status');
            $('#statusTitle').text('Status ' + jenis);
            $('#statusBadge')
            .attr('class', 'status-badge static status-' + status)
            .text(labelStatus[jenis][status]);
            $('#statusNama').text(tombol.attr('data-nama') || '-');
            $('#statusTgl').text(tombol.attr('data-tgl') || '-');
            $('#statusModal').modal('show');
        });

        // 8. POP UP DETAIL DATA
        // Ubah JSON area_data menjadi satu tabel per Area
        function renderArea(json) {
            var area = null;
            try {
                area = JSON.parse(json);
            } catch (e) {}

            if (!area || $.isEmptyObject(area)) {
                return '<em>Tidak ada data area</em>';
            }

            var html = '';
            $.each(area, function (namaArea, bagians) {
                html += '<div class="font-weight-bold mt-3 mb-1">' + esc(namaArea.replace(/_/g, ' ')) + '</div>';
                html += '<table class="table table-sm table-bordered mb-0">'
                + '<thead><tr>'
                + '<th>Bagian</th>'
                + '<th class="text-center" style="width:90px">Kondisi</th>'
                + '<th>Keterangan</th>'
                + '<th>Tindakan</th>'
                + '</tr></thead><tbody>';

                $.each(bagians, function (bagian, d) {
                    var kondisi = '-';
                    if (d.bersih) {
                        kondisi = '<span style="color:#198754;font-weight:600">Bersih</span>';
                    } else if (d.kotor) {
                        kondisi = '<span style="color:#dc3545;font-weight:600">Kotor</span>';
                    }

                    html += '<tr>'
                    + '<td>' + esc(bagian.replace(/_/g, ' ')) + '</td>'
                    + '<td class="text-center">' + kondisi + '</td>'
                    + '<td>' + esc(d.keterangan || '-') + '</td>'
                    + '<td>' + esc(d.tindakan || '-') + '</td>'
                    + '</tr>';
                });

                html += '</tbody></table>';
            });
            return html;
        }

        $(document).on('click', '.btn-detail', function () {
            var r = $(this).data('row');
            var html = '';
            html += '<tr><th>Tanggal</th><td>' + esc(r.tanggal ? formatTanggal(r.tanggal) : '-') + '</td></tr>';
            html += '<tr><th>Shift</th><td>' + esc(r.shift || '-') + '</td></tr>';

            $('#detailBody').html(html);
            $('#detailArea').html(renderArea(r.area_data));
            $('#detailModal').modal('show');
        });

        // 9. TOMBOL X / BATAL DI SEMUA POP UP
        $(document).on(
            'click',
            '.app-modal [data-dismiss="modal"], .app-modal .close',
            function (e) {
                e.preventDefault();
                var modal = $(this).closest('.modal');
                modal.modal('hide');
                // Cadangan jika modal gagal tertutup
                setTimeout(function () {
                    if (modal.hasClass('show')) {
                        modal.removeClass('show')
                        .css('display', 'none')
                        .attr('aria-hidden', 'true');
                        $('.modal-backdrop').remove();
                        $('body')
                        .removeClass('modal-open')
                        .css('padding-right', '');
                    }
                }, 400);
            }
        );

        // 10. CETAK EXCEL
        $('#btnPrint').on('click', function () {
            var ids = Object.keys(terpilih);
            if (ids.length === 0) {
                alert('Pilih data yang akan dicetak');
                return;
            }
            window.location.href =
            BASE_URL + 'keb_produksi/print_multiple_excel?uuids=' + ids.join(',');
        });

        // 11. PESAN FLASHDATA HILANG OTOMATIS
        setTimeout(function () {
            $('.flash-alert').fadeOut();
        }, 3000);
    });
</script>