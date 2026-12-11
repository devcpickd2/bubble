<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- ================= NOTIFIKASI ================= -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert">
                <i class="bx bx-check-circle"></i>
                <?= $this->session->flashdata('success_msg') ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert">
                <i class="bx bx-error-circle"></i>
                <?= $this->session->flashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <div id="ajaxAlert"></div>

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">DAFTAR NOMOR DOKUMEN BUBBLE CRUMB</h5>

                <div class="app-actions">
                    <a href="<?= base_url('data_form/tambah') ?>" class="btn btn-primary btn-sm">
                        <i class="bx bx-plus-circle"></i> Tambah
                    </a>
                </div>
            </div>

            <div class="app-card-body">

                <!-- ================= TOOLBAR ================= -->
                <div class="app-toolbar">
                    <div class="app-toolbar-left">
                        <span class="text-muted">
                            <i class="bx bx-file"></i> Master Dokumen Bubble Crumb
                        </span>
                    </div>

                    <div class="app-toolbar-right">
                        <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari nomor dokumen atau nama form...">
                    </div>
                </div>

                <!-- ================= TABEL ================= -->
                <div class="app-table-area">
                    <table class="table dataTable tbl-no" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Dokumen</th>
                                <th>Nama Form</th>
                                <th>Revisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data_form as $val):
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center">
                                        <?= html_escape($val->nomor_dokumen . '/' . $val->nomor_revisi); ?>
                                    </td>
                                    <td>
                                        <?= html_escape($val->nama_form); ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-info btn-sm btn-lihat-revisi" data-revisi="<?= html_escape($val->revisi ?? ''); ?>">
                                            <i class="bx bx-history"></i> Lihat
                                        </button>
                                    </td>

                                    <td class="text-center">
                                        <a href="<?= base_url('data_form/edit/' . $val->uuid); ?>" class="btn btn-warning btn-sm">
                                           <i class="bx bx-edit"></i> Edit
                                       </a>

                                       <a href="<?= base_url('data_form/delete/' . $val->uuid); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                           <i class="bx bx-trash"></i> Hapus
                                       </a>
                                   </td>
                               </tr>
                           <?php endforeach; ?>
                       </tbody>
                   </table>
               </div>
           </div>
       </div>
   </div>
</div>

<!-- ================= MODAL RIWAYAT REVISI ================= -->
<div class="modal fade" id="modalRevisi" tabindex="-1" role="dialog"
aria-labelledby="modalRevisiLabel" aria-hidden="true">

<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalRevisiLabel">
                <i class="bx bx-history"></i> Daftar Revisi
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="modal-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 120px;">No. Revisi</th>
                            <th>Isi Revisi</th>
                        </tr>
                    </thead>
                    <tbody id="list-revisi"></tbody>
                </table>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                <i class="bx bx-x"></i> Tutup
            </button>
        </div>

    </div>
</div>
</div>

<script>
    $(document).ready(function () {
    // ================= DATATABLE =================
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            ordering: true,
            searching: true,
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
            columnDefs: [
                {
                    orderable: false,
                    targets: [0, 3, 4]
                },
                {
                    className: 'text-center',
                    targets: [0, 1, 3, 4]
                }
            ]
        });

    // ================= SEARCH =================
        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

    // ================= MODAL REVISI =================
        $(document).on('click', '.btn-lihat-revisi', function (e) {
            e.preventDefault();

            let revisiJson = $(this).attr('data-revisi');
            let revisi = [];

            try {
                revisi = JSON.parse(revisiJson);
            } catch (error) {
                console.error('JSON revisi tidak valid:', error);
            }

            let html = '';

            function escapeHtml(value) {
                return $('<div>').text(value ?? '-').html();
            }

            if (Array.isArray(revisi) && revisi.length > 0) {
                revisi.forEach(function (item) {
                    html += `
                    <tr>
                        <td class="text-center">${escapeHtml(item.nomor)}</td>
                        <td>${escapeHtml(item.isi)}</td>
                    </tr>
                    `;
                });
            } else {
                html = `
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        Tidak ada data revisi
                    </td>
                </tr>
                `;
            }

            $('#list-revisi').html(html);
            $('#modalRevisi').modal('show');
        });

    // ================= NOTIFIKASI =================
        setTimeout(function () {
            $('.flash-alert').fadeOut();
        }, 3000);

    });
</script>