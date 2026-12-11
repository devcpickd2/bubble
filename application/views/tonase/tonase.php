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

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">DATA TONASE PRODUKSI</h5>

                <?php if (can_access('can access tonnage')): ?>
                    <div class="app-actions">
                        <a href="<?= base_url('tonase/tambah') ?>" class="btn btn-primary btn-sm">
                            <i class="bx bx-plus-circle"></i> Tambah
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="app-card-body">

                <!-- ================= TOOLBAR ================= -->
                <div class="app-toolbar">
                    <div class="app-toolbar-left">
                        <span class="text-muted">
                            <i class="bx bx-line-chart"></i> Tonase Produksi Bubble Crumb per Bulan
                        </span>
                    </div>

                    <div class="app-toolbar-right">
                        <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari bulan...">
                    </div>
                </div>

                <!-- ================= TABEL ================= -->
                <div class="app-table-area">
                    <table class="table dataTable tbl-no" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bulan</th>
                                <th>HK</th>
                                <th>Jumlah Tonase</th>
                                <?php if (can_access('can access tonnage')): ?>
                                    <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $nama_bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            foreach ($tonase as $val):
                                $ts = strtotime($val->bulan);
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center" data-order="<?= date('Y-m', $ts); ?>">
                                        <?= $nama_bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts); ?>
                                    </td>
                                    <td class="text-center"><?= html_escape($val->hk); ?></td>
                                    <td class="text-center"><?= html_escape($val->jumlah_tonase); ?></td>
                                    <?php if (can_access('can access tonnage')): ?>
                                        <td class="text-center">
                                            <a href="<?= base_url('tonase/edit/' . $val->uuid); ?>" class="btn btn-warning btn-sm">
                                                <i class="bx bx-edit"></i> Edit
                                            </a>

                                            <a href="<?= base_url('tonase/delete/' . $val->uuid); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bx bx-trash"></i> Hapus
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

<script>
    $(document).ready(function () {
        // ================= DATATABLE =================
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            ordering: true,
            searching: true,
            order: [[1, 'desc']],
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
                { orderable: false, targets: <?= can_access('can access tonnage') ? '[0, 4]' : '[0]' ?> },
                { className: 'text-center', targets: <?= can_access('can access tonnage') ? '[0, 1, 2, 3, 4]' : '[0, 1, 2, 3]' ?> }
            ]
        });

        // ================= SEARCH =================
        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        // ================= NOTIFIKASI =================
        setTimeout(function () {
            $('.flash-alert').fadeOut();
        }, 3000);
    });
</script>