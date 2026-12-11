<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- ================= PESAN BERHASIL / GAGAL ================= -->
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
                <h3 class="app-title">DAFTAR DEPARTEMEN</h3>

                <?php if (can_access('can access add master')): ?>
                    <div class="app-actions">
                        <a href="<?= base_url('departemen/tambah') ?>" class="btn btn-primary btn-sm">
                            <i class="bx bxs-plus-circle"></i> Tambah Departemen
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="app-card-body">

                <!-- ================= TOOLBAR ================= -->
                <div class="app-toolbar">
                    <div class="app-toolbar-left">
                        <span class="text-muted">
                            <i class="bx bx-building"></i> Data Master Departemen
                        </span>
                    </div>

                    <div class="app-toolbar-right">
                        <input type="search"
                        id="searchBox"
                        class="app-input app-search"
                        placeholder="Cari departemen...">
                    </div>
                </div>

                <!-- ================= TABEL DATA ================= -->
                <div class="app-table-area">
                    <table class="table dataTable tbl-no" id="departemenTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Departemen</th>
                                <?php if (can_access('can access edit master')): ?>
                                    <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; foreach ($departemen as $val): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= html_escape($val->departemen); ?></td>
                                <?php if (can_access('can access edit master')): ?>
                                    <td>
                                        <a href="<?= base_url('departemen/edit/' . $val->uuid); ?>"
                                           class="btn btn-warning btn-sm">
                                           <i class="bx bx-edit"></i> Edit
                                       </a>
                                   </td>
                               <?php endif; ?>
                           </tr>
                       <?php endforeach; ?>
                   </tbody>
               </table>
           </div>

       </div>
   </div>

</div>
</div>

<!-- ================= JAVASCRIPT DATATABLE ================= -->
<script>
    $(document).ready(function () {

        var table = $('#departemenTable').DataTable({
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
                    targets: <?= can_access('can access edit master') ? '[0, 2]' : '[0]' ?>
                },
                {
                    className: 'text-center',
                    targets: <?= can_access('can access edit master') ? '[0, 2]' : '[0]' ?>
                }
            ]
        });

    // Pencarian custom
        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

    // Notifikasi hilang otomatis
        setTimeout(function () {
            $('.flash-alert').fadeOut();
        }, 3000);

    });
</script>