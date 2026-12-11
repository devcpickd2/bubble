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
            <h4 class="card-header text-white" style="background-color: #6c757d;">Daftar Kebersihan Ruang Produksi</h4>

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
                <table class="table table-bordered table-hover" id="dataTables" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Detail Area</th>
                            <th>Nama</th>
                            <th>Produksi</th>
                            <th>Supervisor</th>
                            <th>Paraf QC</th>
                            <th>Paraf Produksi</th>
                            <th>Paraf Supervisor</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($keb_produksi_spv as $val){ 
                                // decode json area_data
                                $areaData = json_decode($val->area_data, true);
                            ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="select[]" value="<?= $val->uuid; ?>"
                                    class="rowCheckbox">
                                </td>
                                 <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($val->tanggal)); ?></td>
                            <td class="text-center"><?= $val->shift; ?></td>
                            <!-- Detail Area -->
                                <td>
                                    <?php if ($areaData): ?>
                                        <?php foreach ($areaData as $area => $bagians): ?>
                                            <strong><?= $area; ?></strong>
                                            <ul class="mb-2 ps-3">
                                                <?php foreach ($bagians as $bagian => $detail): ?>
                                                    <li>
                                                        <?= $bagian; ?>:
                                                        <?php if (!empty($detail['bersih'])): ?>
                                                            ✅ Bersih
                                                        <?php elseif (!empty($detail['kotor'])): ?>
                                                            ❌ Kotor
                                                        <?php endif; ?>
            
                                                        <?php if (!empty($detail['keterangan'])): ?>
                                                            (keterangan: <?= $detail['keterangan']; ?>)
                                                        <?php endif; ?>
            
                                                        <?php if (!empty($detail['tindakan'])): ?>
                                                            (Tindakan: <?= $detail['tindakan']; ?>)
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <em>Tidak ada data</em>
                                    <?php endif; ?>
                                </td>
                            <td><?= $val->nama; ?></td>
                            <td><?= $val->produksi; ?></td>
                            <td><?= $val->supervisor; ?></td>
                            <td><?= $val->paraf_qc; ?></td>
                            <td><?= $val->paraf_produksi; ?></td>
                            <td><?= $val->paraf_supervisor; ?></td>

                                <td class="text-center">
                                    <a href="<?= base_url('keb_produksi_spv/edit/' . $val->uuid); ?>"
                                        class="btn btn-warning">
                                        <i class="bx bx-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('keb_produksi_spv/hapus/' . $val->uuid); ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this item?');">
                                        <i class="bx bx-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php
                            $no++;
                        }
                        ?>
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
        var table = $('#dataTables').DataTable({ "pageLength": 10 });
        $('#dataTables_filter').hide();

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
        let baseUrl = '<?php echo site_url("keb_produksi_spv/print_multiple_excel"); ?>';
        window.location.href = baseUrl + '?uuids=' + encodeURIComponent(selectedUUIDs.join(','));
    }
</script>

<style>
    #dataTables {
        border: 1px solid #ccc;
        border-radius: 6px;
        overflow: hidden;
    }
    #dataTables th, #dataTables td {
        border: 1px solid #ccc;
        vertical-align: middle;
    }
    #dataTables tbody tr:hover {
        background-color: #f9f9f9;
    }
</style>
