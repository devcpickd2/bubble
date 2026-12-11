<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- ================= PESAN (BERHASIL / GAGAL) ================= -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= html_escape($this->session->flashdata('success_msg')) ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= html_escape($this->session->flashdata('error_msg')) ?></div>
        <?php endif; ?>
        <div id="ajaxAlert"></div>

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
                <h3 class="app-title">DAFTAR PEMUSNAHAN BARANG / PRODUK</h3>
                <div class="app-actions">
                    <?php if (can_access('can access recycle')): ?>
                        <a href="<?= base_url('pem_barang/trash') ?>" class="btn btn-secondary btn-sm">
                            <i class="bx bx-trash"></i> Sampah
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access add button')): ?>
                        <a href="<?= base_url('pem_barang/tambah') ?>" class="btn btn-primary btn-sm">
                            <i class="bx bxs-plus-circle"></i> Tambah
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access audit page')): ?>
                        <a href="<?= base_url('pem_barang/audit') ?>" class="btn btn-sm btn-audit">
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
                        <?php if (can_access('can access verify button')): ?>
                            <button type="button" id="btnMultiSpv" class="btn btn-spv btn-sm" disabled>
                                <i class="bx bx-badge-check"></i> Setujui Semua
                            </button>
                        <?php endif; ?>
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
                        <b class="summary-num"><span class="sum-total">0</span></b>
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
                                <th title="Pilih untuk cetak"><i class="bx bx-printer"></i></th>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Produk</th>
                                <th>Kode Produksi</th>
                                <th>Kode Exp.</th>
                                <th>Dibuat QC</th>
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

<!-- KUMPULAN MODAL -->
<!-- ================= MODAL DETAIL ================= -->
<div class="modal fade app-modal" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pemusnahan Barang / Produk</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="detail-table" id="detailBody"></table>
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
                        <td><span id="statusBadge" class="status-badge static"></span></td>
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
            <form action="<?= base_url('pem_barang/verifikasi_spv') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Supervisor</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon spv"><i class="bx bx-badge-check"></i></div>
                    <div class="verif-text">Apakah Anda menyetujui data pemusnahan barang/produk ini?</div>
                    <div class="verif-user">
                        Disetujui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="uuid" class="verif-uuid">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger">Tidak Disetujui</button>
                    <button type="submit" name="status" value="1" class="btn btn-success">Disetujui</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL PERSETUJUAN SPV MULTI ================= -->
<div class="modal fade app-modal" id="modalMultiSpv" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content">
            <form action="<?= base_url('pem_barang/verifikasi_multi_spv') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Supervisor (Semua)</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon spv"><i class="bx bx-badge-check"></i></div>
                    <div class="verif-text" id="multiSpvText"></div>
                    <div class="verif-user">
                        Disetujui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="tanggal" id="multiSpvTanggal">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger" id="multiSpvTidak">Tidak Disetujui</button>
                    <button type="submit" name="status" value="1" class="btn btn-success" id="multiSpvYa">Disetujui</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
    $(document).ready(function () {

        var BASE_URL = '<?= base_url() ?>';
        var MAX_CETAK = 20;     // sesuai baris pada template Excel
        var terpilih = {};      // centang cetak lintas halaman
        var timerPesan = null;

        function esc(teks) {
            return $('<div>').text(teks == null ? '' : teks).html();
        }

        function tampilPesan(judul, pesan) {
            var tipe = (judul === 'Berhasil') ? 'success' : 'danger';
            $('#ajaxAlert').html('<div class="alert alert-' + tipe + '">' + esc(pesan) + '</div>');
            clearTimeout(timerPesan);
            timerPesan = setTimeout(function () { $('#ajaxAlert').empty(); }, 3000);
        }

        function formatTanggal(tanggal) {
            return tanggal.split('-').reverse().join('-');
        }

        function tutupModal(modal, callback) {
            var sudah = false;
            function lanjut() {
                if (sudah) return;
                sudah = true;
                callback();
            }
            modal.one('hidden.bs.modal', lanjut);
            modal.modal('hide');

            setTimeout(function () {
                if (modal.hasClass('show')) {
                    modal.removeClass('show').css('display', 'none').attr('aria-hidden', 'true');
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
                url: BASE_URL + 'pem_barang',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#tanggalFilter').val() || '';
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                { orderable: false, targets: [0, 1, 7, 8] },
                { className: 'text-center', targets: [0, 1, 2, 3, 4, 5, 6, 7, 8] },
                { visible: <?= can_access('can access export excel') ? 'true' : 'false' ?>, targets: 0 },
                { visible: <?= can_access('can access action column') ? 'true' : 'false' ?>, targets: 8 }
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

        // 2. RINGKASAN
        function loadSummary() {
            $.getJSON(
                BASE_URL + 'pem_barang/summary',
                { tanggal: $('#tanggalFilter').val() || '' },
                function (s) {
                    $('.sum-total').text(s.total);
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

        // 4. FILTER, PENCARIAN, RESET
        $('#tanggalFilter').on('change', function () {
            $('#btnMultiSpv').prop('disabled', $(this).val() === '');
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
            $('#btnMultiSpv').prop('disabled', true);
            table.search('').ajax.reload();
        });

        // 5. PERSETUJUAN SPV MULTI
        $('#btnMultiSpv').on('click', function () {
            var tanggal = $('#tanggalFilter').val();
            $.getJSON(
                BASE_URL + 'pem_barang/count_belum',
                { tanggal: tanggal },
                function (res) {
                    $('#multiSpvTanggal').val(tanggal);
                    if (res.jumlah > 0) {
                        $('#multiSpvText').text(
                            'Apakah Anda menyetujui ' + res.jumlah +
                            ' data yang belum verifikasi pada tanggal ' +
                            formatTanggal(tanggal) + '?'
                        );
                        $('#multiSpvYa, #multiSpvTidak').prop('disabled', false);
                    } else {
                        $('#multiSpvText').text(
                            'Tidak ada data yang perlu diverifikasi pada tanggal ' + formatTanggal(tanggal) + '.'
                        );
                        $('#multiSpvYa, #multiSpvTidak').prop('disabled', true);
                    }
                    $('#modalMultiSpv').modal('show');
                }
            );
        });

        // 6. PERSETUJUAN SPV SATU DATA
        $(document).on('click', '.btn-verif', function () {
            $('.verif-uuid').val($(this).attr('data-uuid'));
        });

        // 6B. KIRIM VERIFIKASI MELALUI AJAX
        $('#modalSpv form, #modalMultiSpv form').on('submit', function (e) {
            e.preventDefault();
        });

        $(document).on(
            'click',
            '#modalSpv button[type=submit], #modalMultiSpv button[type=submit]',
            function (e) {
                e.preventDefault();
                var tombol = $(this);
                var form   = tombol.closest('form');
                var modal  = tombol.closest('.modal');
                var data   = form.serialize() + '&status=' + encodeURIComponent(tombol.val());

                form.find('button[type=submit]').prop('disabled', true);
                $.post(form.attr('action'), data, function (res) {
                    table.ajax.reload(null, false);
                    tutupModal(modal, function () {
                        tampilPesan(res.status ? 'Berhasil' : 'Gagal', res.message);
                    });
                }, 'json').fail(function (xhr) {
                    tutupModal(modal, function () {
                        tampilPesan('Gagal', 'Terjadi kesalahan (' + xhr.status + ')');
                    });
                }).always(function () {
                    form.find('button[type=submit]').prop('disabled', false);
                });
            }
        );

        // 7. POP UP INFO STATUS
        var labelStatus = { 0: 'Belum Disetujui', 1: 'Disetujui', 2: 'Tidak Disetujui' };

        $(document).on('click', '.btn-status', function () {
            var tombol = $(this);
            var status = tombol.attr('data-status');
            $('#statusTitle').text('Status SPV');
            $('#statusBadge')
            .attr('class', 'status-badge static status-' + status)
            .text(labelStatus[status]);
            $('#statusNama').text(tombol.attr('data-nama') || '-');
            $('#statusTgl').text(tombol.attr('data-tgl') || '-');
            $('#statusModal').modal('show');
        });

        // 8. POP UP DETAIL
        $(document).on('click', '.btn-detail', function () {
            var r = $(this).data('row');
            var html = '';
            function baris(label, nilai) {
                html += '<tr><th>' + label + '</th><td>' + esc(nilai || '-') + '</td></tr>';
            }
            baris('Tanggal', r.tanggal ? formatTanggal(r.tanggal) : '');
            baris('Nama Produk', r.nama_produk);
            baris('Kode Produksi', r.kode_produksi);
            baris('Kode Expired', r.kode_exp ? formatTanggal(r.kode_exp) : '');
            baris('Analisa Masalah', r.analisa_masalah);
            baris('Keterangan', r.keterangan);
            $('#detailBody').html(html);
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
                setTimeout(function () {
                    if (modal.hasClass('show')) {
                        modal.removeClass('show').css('display', 'none').attr('aria-hidden', 'true');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css('padding-right', '');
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
            if (ids.length > MAX_CETAK) {
                alert('Maksimal ' + MAX_CETAK + ' data per cetakan. Anda memilih ' + ids.length + ' data.');
                return;
            }
            window.location.href = BASE_URL + 'pem_barang/print_multiple_excel?uuids=' + ids.join(',');
        });

        // 11. PESAN FLASHDATA HILANG OTOMATIS
        setTimeout(function () { $('.flash-alert').fadeOut(); }, 3000);
    });
</script>