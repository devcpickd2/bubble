<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- ================= PESAN (BERHASIL / GAGAL) ================= -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= $this->session->flashdata('success_msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= $this->session->flashdata('error_msg') ?></div>
        <?php endif; ?>

        <!-- ================= KARTU UTAMA ================= -->
        <div class="card app-card">
            <div class="app-card-header">
                <h3 class="app-title">SAMPAH PEMERIKSAAN KEKUATAN MAGNET TRAP</h3>
                <div class="app-actions">
                    <a href="<?= base_url('pem_magnet') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">

                <!-- ================= TOOLBAR ================= -->
                <div class="app-toolbar">
                    <div class="app-toolbar-left">
                        <span class="text-muted">
                            <i class="bx bx-trash"></i> Data yang sudah dihapus
                        </span>
                    </div>
                    <div class="app-toolbar-right">
                        <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari data...">
                    </div>
                </div>

                <!-- ================= TABEL DATA ================= -->
                <div class="app-table-area">
                    <table class="table" id="trashTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Alat</th>
                                <th>Dibuat QC</th>
                                <th>Dihapus Pada</th>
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

<!-- JAVASCRIPT -->
<script>
    $(document).ready(function () {

        var BASE_URL = '<?= base_url() ?>';

        var table = $('#trashTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            order: [[4, 'desc']],

            ajax: {
                url: BASE_URL + 'pem_magnet/trash',
                type: 'POST',
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                { orderable: false, targets: [0, 5] },
                { className: 'text-center', targets: [0, 1, 2, 3, 4, 5] }
            ],

            language: {
                processing: "Memuat data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
            }
        });

        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        setTimeout(function () { $('.flash-alert').fadeOut(); }, 3000);
    });
</script>