<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- ================= PESAN (BERHASIL / GAGAL) ================= -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= $this->session->flashdata('success_msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= $this->session->flashdata('error_msg') ?></div>
        <?php endif; ?>
        <div id="ajaxAlert"></div>

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
                <h3 class="app-title">DAFTAR VERIFIKASI PROSES PRODUKSI</h3>
                <div class="app-actions">
                    <?php if (can_access('can access recycle')): ?>
                        <a href="<?= base_url('ver_crispy_bubble/trash') ?>" class="btn btn-secondary btn-sm">
                            <i class="bx bx-trash"></i> Sampah
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access add button')): ?> 
                        <a href="<?= base_url('ver_crispy_bubble/tambah') ?>" class="btn btn-primary btn-sm">
                            <i class="bx bxs-plus-circle"></i> Tambah
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access audit page')): ?>
                        <a href="<?= base_url('ver_crispy_bubble/audit') ?>" class="btn btn-sm btn-audit">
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
                                <th title="Pilih untuk cetak"><i class="bx bx-printer"></i></th>
                                <th>No</th>
                                <th>Tanggal / Shift</th>
                                <th>Nama Produk</th>
                                <th>Jenis Produk</th>
                                <th>Kode Produksi</th>
                                <!-- <th>Best Before</th> -->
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
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Verifikasi Proses Produksi</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="detailBody"></div>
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

<!-- ================= MODAL DIKETAHUI PRODUKSI (SATU DATA) ================= -->
<div class="modal fade app-modal" id="modalProduksi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <form action="<?= base_url('ver_crispy_bubble/verifikasi_produksi') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Diketahui Produksi</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon produksi"><i class="bx bx-cog"></i></div>
                    <div class="verif-text">Apakah Anda mengetahui data verifikasi proses produksi ini?</div>
                    <div class="verif-user">
                        Diketahui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="uuid" class="verif-uuid">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger">Tidak Diketahui</button>
                    <button type="submit" name="status" value="1" class="btn btn-success">Diketahui</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL PERSETUJUAN SPV (SATU DATA) ================= -->
<div class="modal fade app-modal" id="modalSpv" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <form action="<?= base_url('ver_crispy_bubble/verifikasi_spv') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Supervisor</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon spv"><i class="bx bx-badge-check"></i></div>
                    <div class="verif-text">Apakah Anda menyetujui data verifikasi proses produksi ini?</div>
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
            <form action="<?= base_url('ver_crispy_bubble/verifikasi_multi_spv') ?>" method="post">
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

<!-- ================= MODAL DIKETAHUI PRODUKSI MULTI ================= -->
<div class="modal fade app-modal" id="modalMultiProduksi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content">
            <form action="<?= base_url('ver_crispy_bubble/verifikasi_multi_produksi') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Diketahui Produksi (Semua)</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="verif-icon produksi"><i class="bx bx-cog"></i></div>
                    <div class="verif-text" id="multiProduksiText"></div>
                    <div class="verif-user">
                        Diketahui oleh:
                        <b><?= html_escape($this->session->userdata('nama')) ?></b>
                    </div>
                    <input type="hidden" name="tanggal" id="multiProduksiTanggal">
                </div>
                <div class="modal-footer verif-footer">
                    <button type="submit" name="status" value="2" class="btn btn-danger" id="multiProduksiTidak">Tidak Diketahui</button>
                    <button type="submit" name="status" value="1" class="btn btn-success" id="multiProduksiYa">Diketahui</button>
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
                url: BASE_URL + 'ver_crispy_bubble',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#tanggalFilter').val() || '';
                },
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                { orderable: false, targets: [0, 1, 8] },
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
                BASE_URL + 'ver_crispy_bubble/summary',
                { tanggal: $('#tanggalFilter').val() || '' },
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

        // 4. FILTER, PENCARIAN, RESET
        $('#tanggalFilter').on('change', function () {
            $('#btnMultiProduksi, #btnMultiSpv').prop('disabled', $(this).val() === '');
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
            $('#btnMultiProduksi, #btnMultiSpv').prop('disabled', true);
            table.search('').ajax.reload();
        });

        // 5. MULTI VERIFIKASI PRODUKSI
        $('#btnMultiProduksi').on('click', function () {
            var tanggal = $('#tanggalFilter').val();
            $.getJSON(
                BASE_URL + 'ver_crispy_bubble/count_belum',
                { tanggal: tanggal },
                function (res) {
                    $('#multiProduksiTanggal').val(tanggal);
                    if (res.jumlah > 0) {
                        $('#multiProduksiText').text(
                            'Apakah Anda mengetahui ' + res.jumlah +
                            ' data yang belum verifikasi pada tanggal ' +
                            formatTanggal(tanggal) + '?'
                        );
                        $('#multiProduksiYa, #multiProduksiTidak').prop('disabled', false);
                    } else {
                        $('#multiProduksiText').text(
                            'Semua data pada tanggal ' + formatTanggal(tanggal) + ' sudah verifikasi.'
                        );
                        $('#multiProduksiYa, #multiProduksiTidak').prop('disabled', true);
                    }
                    $('#modalMultiProduksi').modal('show');
                }
            );
        });

        $('#btnMultiSpv').on('click', function () {
            var tanggal = $('#tanggalFilter').val();
            $.getJSON(
                BASE_URL + 'ver_crispy_bubble/count_belum',
                { tanggal: tanggal, jenis: 'spv' },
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
                            'Semua data pada tanggal ' + formatTanggal(tanggal) + ' sudah verifikasi.'
                        );
                        $('#multiSpvYa, #multiSpvTidak').prop('disabled', true);
                    }
                    $('#modalMultiSpv').modal('show');
                }
            );
        });

        // 6. VERIFIKASI SATU DATA
        $(document).on('click', '.btn-verif', function () {
            $('.verif-uuid').val($(this).attr('data-uuid'));
        });

        $('#modalProduksi form, #modalMultiProduksi form, #modalSpv form, #modalMultiSpv form').on('submit', function (e) {
            e.preventDefault();
        });

        $(document).on(
            'click',
            '#modalProduksi button[type=submit], #modalMultiProduksi button[type=submit], #modalSpv button[type=submit], #modalMultiSpv button[type=submit]',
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
        var labelStatus = {
            'Produksi': { 0: 'Belum Diketahui', 1: 'Diketahui', 2: 'Tidak Diketahui' },
            'SPV': { 0: 'Belum Disetujui', 1: 'Disetujui', 2: 'Tidak Disetujui' }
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

        // 8. POP UP DETAIL (dikelompokkan per bagian, sama urutannya dengan form)
        // Tata letak: 4 slot sejajar (Item A = slot 1-2, Item B = slot 3-4).
        // Setiap nilai punya sel sendiri di kolom yang tetap, jadi baris satu dengan
        // lainnya selalu lurus walau panjang isinya berbeda.
        var SLOT = 4;

        function pecah(teks) {
            if (teks == null || teks === '') return [];
            return String(teks).split(',').map(function (t) { return $.trim(t); });
        }
        function chip(v, tipe) {
            v = (v === undefined || v === null || v === '') ? '-' : v;
            if (tipe === 'cek') {
                return v === '\u2714' ? '<span class="cbd-chip ok">\u2714</span>' : '<span class="cbd-chip no">-</span>';
            }
            return '<span class="cbd-chip' + (v === '-' ? ' no' : '') + '">' + esc(v) + '</span>';
        }
        // Isi satu sel: "per" nilai berjajar dalam grid dengan lebar kolom sama
        function sel(vals, per, tipe, cls, gridCls) {
            var o = '';
            for (var k = 0; k < per; k++) o += chip(vals[k], tipe);
                return '<td' + (cls ? ' class="' + cls + '"' : '') + '><div class="cbd-grid' + (gridCls ? ' ' + gridCls : '') + '" style="--n:' + per + '">' + o + '</div></td>';
        }
        // Satu baris parameter: label + 4 sel. per = jumlah nilai per slot (1 atau 3)
        function slots(label, nilai, per, tipe, gridCls) {
            var t = Array.isArray(nilai) ? nilai : pecah(nilai);
            var h = '<tr><th>' + label + '</th>';
            for (var i = 0; i < SLOT; i++) {
                h += sel(t.slice(i * per, i * per + per), per, tipe, i === 2 ? 'grp' : '', gridCls);
            }
            return h + '</tr>';
        }
        // Dua nilai: satu untuk Item A (slot 1-2), satu untuk Item B (slot 3-4)
        function pasangan(label, nilai) {
            var t = pecah(nilai);
            return '<tr><th>' + label + '</th>' +
            '<td colspan="2">' + chip(t[0]) + '</td>' +
            '<td colspan="2" class="grp">' + chip(t[1]) + '</td></tr>';
        }
        // Satu nilai teks biasa, selebar semua slot
        function single(label, nilai) {
            var v = (nilai == null || nilai === '') ? '<span class="cbd-empty">-</span>' : esc(nilai).replace(/\n/g, '<br>');
            return '<tr><th>' + label + '</th><td colspan="4" class="cbd-left">' + v + '</td></tr>';
        }
        // Dimensi: tiap slot 6 nilai (3 atas, 3 bawah), satu baris per dimensi.
        // Format lama = 24 nilai (Diameter); format bernama = "Panjang, 24 nilai" per baris.
        function dimensi(teks) {
            var baris = String(teks || '').split('\n').filter(function (b) { return $.trim(b) !== ''; });
            if (!baris.length) baris = [''];

            return baris.map(function (b) {
                var t = pecah($.trim(b));
                var label = (t.length > 24 && /[A-Za-z]/.test(t[0])) ? t.shift() : 'Diameter';
                var h = '<tr><th>' + esc(label) + '</th>';
                for (var i = 0; i < SLOT; i++) {
                    var g = t.slice(i * 6, i * 6 + 6);
                    h += '<td' + (i === 2 ? ' class="grp"' : '') + '>' +
                    '<span class="cbd-sub">Atas</span><div class="cbd-grid" style="--n:3">' + chip(g[0]) + chip(g[1]) + chip(g[2]) + '</div>' +
                    '<span class="cbd-sub">Bawah</span><div class="cbd-grid" style="--n:3">' + chip(g[3]) + chip(g[4]) + chip(g[5]) + '</div>' +
                    '</td>';
                }
                return h + '</tr>';
            }).join('');
        }
        // Sensori: 1 nilai per batch (kolom _1 s/d _4)
        function sensori(label, r, prefix) {
            var t = [];
            for (var i = 1; i <= SLOT; i++) t.push(r[prefix + '_' + i] || '-');
                return slots(label, t, 1, 'cek');
        }
        var HEAD_AB = '<thead><tr><th rowspan="2">Parameter</th><th colspan="2">Item A</th><th colspan="2" class="grp">Item B</th></tr>' +
        '<tr><th>1</th><th>2</th><th class="grp">3</th><th>4</th></tr></thead>';
        var HEAD_RAW = '<thead><tr><th>Bahan</th>' + [1, 2, 3, 4].map(function (n) {
            return '<th' + (n === 3 ? ' class="grp"' : '') + '>Batch ' + n +
            '<div class="cbd-grid cbd-raw cbd-subhead" style="--n:3"><span>Kode</span><span>Berat</span><span>Status</span></div></th>';
        }).join('') + '</tr></thead>';
        var COLS = '<colgroup><col style="width:22%"><col style="width:19.5%"><col style="width:19.5%"><col style="width:19.5%"><col style="width:19.5%"></colgroup>';

        // head: HEAD_AB / HEAD_RAW / kosong (tanpa kepala tabel)
        function sec(judul, isi, head) {
            return '<div class="cbd-sec"><h6>' + judul + '</h6><table class="cbd-table">' + COLS + (head || '') + '<tbody>' + isi + '</tbody></table></div>';
        }
        function badge(status, label) {
            return '<span class="status-badge static status-' + status + '">' + label + '</span>';
        }


        $(document).on('click', '.btn-detail', function () {
            var r = $(this).data('row');
            var h = '';

    // HEADER
            h += '<div class="cbd-head">' +
            '<div><span>Tanggal</span>' + esc(r.date ? formatTanggal(r.date) : '-') + '</div>' +
            '<div><span>Shift</span>' + esc(r.shift || '-') + '</div>' +
            '<div><span>Nama Produk</span><b>' + esc(r.nama_produk || '-') + '</b></div>' +
            '</div>';

    // 1. INFORMASI PRODUK
            h += sec('1. Informasi Produk',
                pasangan('Jenis Produk', r.jenis_produk) +
                slots('Kode Produksi', r.kode_produksi, 1) +
                slots('Best Before', r.best_before, 1),
                HEAD_AB
            );

    // 2. RAW MATERIAL: tiap batch = Kode, Berat, Status
            var rawHtml = '';

            String(r.raw_material || '').split('\n').forEach(function (baris) {
                baris = $.trim(baris);
                if (!baris) return;

                var t = pecah(baris);
                rawHtml += slots(esc(t[0]), t.slice(1), 3, undefined, 'cbd-raw');
            });

            h += rawHtml
            ? sec('2. Raw Material', rawHtml, HEAD_RAW)
            : sec('2. Raw Material', single('Raw Material', ''));

    // 3. MIXING
            h += sec('3. Mixing',
                slots('Jam Mulai Mixing', [
                    r.jam_mulai_proses_mixing,
                    r.jam_mulai_proses_mixing_2,
                    r.jam_mulai_proses_mixing_3,
                    r.jam_mulai_proses_mixing_4
                ], 1) +
                slots('Waktu Mixing (3 Menit)', r.waktu_mixing_3_menit, 1) +
                slots('Hasil Mixing', r.hasil_mixing, 1, 'cek'),
                HEAD_AB
            );

    // 4. EKSTRUSI
            h += sec('4. Ekstrusi',
                slots('Suhu Proses Ekstruksi', r.suhu_proses_ekstruksi, 1) +
                slots('Main Transducer (Hz)', r.main_transducer, 1) +
                slots('Feeder Transducer (Hz)', r.feeder_transducer, 1) +
                slots('Cutter Transducer (Hz)', r.cutter_transducer, 1) +
                slots('Visual', r.visual, 1) +
                dimensi(r.diameter_crispy_bubble),
                HEAD_AB
            );

    // 5. DRYING
            h += sec('5. Drying',
                slots('Speed Rotasi (Hz)', r.speed_rotasi, 1) +
                slots('Suhu Proses (60-70)', r.suhu_proses_60_70, 1) +
                slots('Suhu Produk (50-60)', r.suhu_produk_50_60, 1),
                HEAD_AB
            );

    // 6. SENSORI
            h += sec('6. Sensori',
                sensori('Rasa', r, 'rasa') +
                sensori('Aroma', r, 'aroma') +
                sensori('Tekstur', r, 'tekstur') +
                sensori('Warna', r, 'warna'),
                HEAD_AB
            );

    // 7. COOLING DOWN
            h += sec('7. Cooling Down',
                single('Kadar Air Produk', r.kadar_air_produk) +
                slots('Suhu Produk', r.suhu_produk, 3),
                HEAD_AB
            );

    // 8. PENGAYAKAN
            h += sec('8. Pengayakan',
                slots('Ukuran Ayakan', r.ukuran_ayakan, 1) +
                slots('Bulk Density', r.bulk_density, 3) +
                slots('Kadar Air Produk', r.kadar_air_produk_2, 1) +
                slots('Jam Selesai Pengayakan', [
                    r.jam_selesai_proses_pengayakan_1,
                    r.jam_selesai_proses_pengayakan_2,
                    r.jam_selesai_proses_pengayakan_3,
                    r.jam_selesai_proses_pengayakan_4
                ], 1),
                HEAD_AB
            );

    // 9. PACKING AREA
            // Gambar 1-4 masing-masing di kolom slot 1-4 (sejajar dengan baris lain)
            var gambarRow = '<tr><th>Gambar</th>';
            [1, 2, 3, 4].forEach(function (n) {
                var path = r['gambar_' + n];
                var isi  = '<span class="cbd-empty">-</span>';
                if (path) {
                    var url = BASE_URL + path;
                    isi = '<a class="cbd-img" href="' + esc(url) + '" target="_blank">' +
                    '<img src="' + esc(url) + '">Gambar ' + n + '</a>';
                }
                gambarRow += '<td' + (n === 3 ? ' class="grp"' : '') + '>' + isi + '</td>';
            });
            gambarRow += '</tr>';

            h += sec('9. Packing Area',
                slots('Berat Produk Per Kemasan', r.berat_produk_per_kemasan, 3) +
                slots('Kondisi Kemasan', r.kondisi_kemasan, 3, 'cek') +
                gambarRow,
                HEAD_AB
            );

    // 10. CATATAN
            h += sec('10. Catatan', single('Catatan', r.catatan));

    // TAMPILKAN MODAL
            $('#detailBody').html(h);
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
    window.location.href = BASE_URL + 'ver_crispy_bubble/print_multiple_excel?uuids=' + ids.join(',');
});

                    // 11. PESAN FLASHDATA HILANG OTOMATIS
setTimeout(function () { $('.flash-alert').fadeOut(); }, 3000);
});
</script>