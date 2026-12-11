<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Success Modal -->
        <?php if ($this->session->flashdata('success_msg')): ?>
            <div id="successModal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h4 class="modal-title">Success!</h4>
                        </div>
                        <div class="modal-body">
                            <?= $this->session->flashdata('success_msg') ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <!-- Error Modal -->
        <?php if ($this->session->flashdata('error_msg')): ?>
            <div id="errorModal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h4 class="modal-title">Error!</h4>
                        </div>
                        <div class="modal-body">
                            <?= $this->session->flashdata('error_msg') ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <!-- Card Table -->
        <div class="card shadow-sm">
            <h4 class="card-header text-white" style="background-color: #6c757d;">Daftar Pemeriksaan Metal Detector</h4>

            <!-- Filter & Search Bar -->
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap" style="background-color: #f9f9f9; border-bottom: 1px solid #ccc;">
                <div class="d-flex align-items-center">
                    <label for="tanggal" class="mr-2 mb-0">Tanggal:</label>
                    <input type="date" class="form-control mr-3" id="tanggal" name="tanggal">
                    <input type="text" id="searchTable" class="form-control" placeholder="Search semua kolom...">
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive text-nowrap p-3">
                <table class="table table-bordered table-hover" id="dataTableMetal" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Select</th>
                            <th>No</th>
                            <th>Tanggal / Pukul</th>
                            <th>Nama Produk</th>
                            <th>Kode Produksi</th>
                            <th>No. Program</th>
                            <th>FE</th>
                            <th>Non FE</th>
                            <th>SUS 304</th>
                            <th>Keterangan</th>
                            <th>Catatan</th>
                            <th>Inspector</th>
                            <th>Produksi</th>
                            <th>Supervisor</th>
                            <th>Paraf QC</th>
                            <th>Paraf Produksi</th>
                            <th>Paraf Supervisor</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($metal_spv as $val): ?>
                        <tr>
                            <td><input type="checkbox" name="select[]" value="<?= $val->uuid; ?>" class="rowCheckbox"></td>
                            <td><?= $no++; ?></td>
                            <td><?= date('Y-m-d', strtotime($val->date)) . " " . date('H:i', strtotime($val->pukul)); ?></td>
                            <td><?= $val->nama_produk; ?></td>
                            <td><?= $val->kode_produksi; ?></td>
                            <td><?= $val->no_program; ?></td>
                            <td class="text-center"><?= ($val->fe_d === 'terdeteksi' && $val->nonfe_d === 'terdeteksi' && $val->sus_d === 'terdeteksi') ? '✔' : '❌' ?></td>
                            <td class="text-center"><?= ($val->fe_t === 'terdeteksi' && $val->nonfe_t === 'terdeteksi' && $val->sus_t === 'terdeteksi') ? '✔' : '❌' ?></td>
                            <td class="text-center"><?= ($val->fe_b === 'terdeteksi' && $val->nonfe_b === 'terdeteksi' && $val->sus_b === 'terdeteksi') ? '✔' : '❌' ?></td>
                            <td><?= $val->keterangan; ?></td>
                            <td><?= $val->catatan; ?></td>
                            <td><?= $val->username; ?></td>
                            <td><?= $val->produksi; ?></td>
                            <td><?= $val->supervisor; ?></td>
                            <td><?= $val->paraf_qc; ?></td>
                            <td><?= $val->paraf_produksi; ?></td>
                            <td><?= $val->paraf_supervisor; ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('metal_spv/edit/' . $val->uuid); ?>" class="btn btn-warning btn-sm"><i class="bx bx-edit"></i> Edit</a>
                                <a href="<?= base_url('metal_spv/hapus/' . $val->uuid); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?');"><i class="bx bx-trash"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Action Buttons -->
            <div class="text-right mt-2 px-3 pb-3">
                <a href="javascript:void(0);" class="btn btn-info btn-lg" onclick="downloadMultipleExcel()">
                    <i class="bx bx-printer"></i> Multi Download (Excel)
                </a>
            </div>
        </div>
    </div>
</div>

<!-- jQuery & Bootstrap 4 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function () {

    // DataTable
    var table = $('#dataTableMetal').DataTable({ "pageLength": 10 });
    $('#dataTableMetal_filter').hide();

    // Search custom
    $('#searchTable').on('keyup', function () { table.search(this.value).draw(); });

    // Filter tanggal
    $('#tanggal').on('input', function () { table.column(2).search(this.value).draw(); });

    // Modal muncul otomatis & hilang setelah 3 detik
    <?php if ($this->session->flashdata('success_msg')): ?>
        $('#successModal').modal('show');
        setTimeout(function() { $('#successModal').modal('hide'); }, 2000);
    <?php endif ?>
    <?php if ($this->session->flashdata('error_msg')): ?>
        $('#errorModal').modal('show');
        setTimeout(function() { $('#errorModal').modal('hide'); }, 2000);
    <?php endif ?>

});

// Fungsi download Excel
function downloadMultipleExcel() {
    let selectedUUIDs = [];
    document.querySelectorAll('input[name="select[]"]:checked').forEach(cb => selectedUUIDs.push(cb.value));
    if (selectedUUIDs.length === 0) { alert("Pilih minimal 1 data."); return; }
    let baseUrl = '<?php echo site_url("metal_spv/print_multiple_excel"); ?>';
    window.location.href = baseUrl + '?uuids=' + encodeURIComponent(selectedUUIDs.join(','));
}
</script>

<style>
#dataTableMetal {
    border: 1px solid #ccc;
    border-radius: 6px;
    overflow: hidden;
}
#dataTableMetal th, #dataTableMetal td {
    border: 1px solid #ccc;
    vertical-align: middle;
}
#dataTableMetal tbody tr:hover {
    background-color: #f9f9f9;
}
</style>
