<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div class="alert alert-success flash-alert"><?= $this->session->flashdata('success_msg') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div class="alert alert-danger flash-alert"><?= $this->session->flashdata('error_msg') ?></div>
        <?php endif; ?>

        <div class="card app-card">
            <div class="app-card-header">
                <h3 class="app-title">SAMPAH MONITORING FALSE REJECTION</h3>
                <div class="app-actions">
                    <a href="<?= base_url('mon_false_rejection') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="app-card-body">
                <div class="app-toolbar">
                    <div class="app-toolbar-right">
                        <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari data...">
                    </div>
                </div>

                <div class="app-table-area">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal / Shift</th>
                                <th>Mesin</th>
                                <th>Nama Produk</th>
                                <th>Dibuat Oleh</th>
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

<script>
    $(document).ready(function () {
        var table = $('#dataTable').DataTable({
            dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
            processing: true,
            serverSide: true,
            searchDelay: 400,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            order: [[5, 'desc']],

            ajax: {
                url: '<?= base_url('mon_false_rejection/trash') ?>',
                type: 'POST',
                error: function (xhr) {
                    console.log(xhr.status, xhr.responseText);
                }
            },

            columnDefs: [
                { orderable: false, targets: [0, 6] },
                { className: 'text-center', targets: '_all' }
            ],

            language: {
                processing: "Memuat data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Sampah kosong",
                paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
            }
        });

        $('#searchBox').on('input', function () {
            table.search(this.value).draw();
        });

        setTimeout(function () { $('.flash-alert').fadeOut(); }, 3000);
    });
</script>