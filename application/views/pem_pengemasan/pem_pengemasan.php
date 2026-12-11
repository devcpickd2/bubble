<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>
    /* Card lebih halus */
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: none;
    }

    /* Tabel */
    table.dataTable {
        border: 1px solid #dee2e6;
        border-collapse: collapse;
        width: 100% !important;
        font-size: 14px;
        background-color: #fff;
    }
    table.dataTable thead th {
        border: 1px solid #dee2e6;
        background: linear-gradient(to right, #f1f3f5, #e9ecef);
        font-weight: 600;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }
    table.dataTable tbody td {
        border: 1px solid #dee2e6;
        padding: 8px 12px;
        vertical-align: middle;
    }

    /* Search & Filter */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
        margin-top: 5px;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 6px 10px;
        margin-left: 6px;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.08);
    }
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 15px;
    }

    /* Tombol kecil */
    .table .btn {
        padding: 4px 8px;
        font-size: 12px;
        border-radius: 6px;
    }

    /* Label filter */
    .filter-label {
        font-weight: 500;
        margin-right: 6px;
    }

    /* Header card */
    .card-header {
        background: linear-gradient(to right, #ffffff, #f8f9fa);
        border-bottom: 1px solid #dee2e6;
        padding: 12px 16px;
    }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <?php if ($this->session->flashdata('success_msg')): ?>
            <div id="successModal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Success!</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <?= $this->session->flashdata('success_msg') ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <?php if ($this->session->flashdata('error_msg')): ?>
            <div id="errorModal" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Error!</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <?= $this->session->flashdata('error_msg') ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <div class="card p-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-2 mb-md-0">DAFTAR PEMERIKSAAN PENGEMASAN</h5>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <label for="tanggalFilter" class="filter-label mb-0">Tanggal:</label>
                    <input type="date" class="form-control form-control-sm" id="tanggalFilter" name="tanggalFilter">
                    <a href="<?= base_url('pem_pengemasan/tambah') ?>" class="btn btn-primary btn-sm">
                        <i class="bx bxs-plus-circle"></i> Tambah
                    </a>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Pukul</th>
                            <th>Nama Produk</th>
                            <th>Kode Produksi / Exp Date</th>
                            <th>Kadar Air (%)</th>
                            <th>Kondisi Produk</th>
                            <th>Kondisi Seal Kemasan</th>
                            <th>Berat Kotor per pack (gram)</th>
                            <th>Berat Kotor per carton (Kg)</th>
                            <th>Labelisasi Karton Box</th>
                            <th>Kondisi Seal Karton Box</th>
                            <th>Keterangan</th>
                            <th>Qc</th>
                            <th>Produksi</th>
                            <th>Supervisor</th>
                            <th>Paraf QC</th>
                            <th>Paraf Produksi</th>
                            <th>Paraf Supervisor</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($pem_pengemasan as $val) {
                        ?>
                        <tr>
                            <td><?= $no; ?></td>
                            <td><?= $val->tanggal; ?></td>
                            <td><?= $val->shift; ?></td>
                            <td><?= $val->pukul; ?></td>
                            <td><?= $val->nama_produk; ?></td>
                            <td><?= $val->kode_produksi_exp_date . " / " . $val->exp_date; ?></td>
                            <td><?= $val->kadar_air; ?></td>
                            <td><?= $val->kondisi_produk; ?></td>
                            <td><?= $val->kondisi_seal_kemasan; ?></td>
                            <td><?= $val->berat_kotor_per_pack; ?></td>
                            <td><?= $val->berat_kotor_per_carton; ?></td>
                            <td><?= $val->labelisasi_karton_box; ?></td>
                            <td><?= $val->kondisi_seal_karton_box; ?></td>
                            <td><?= $val->keterangan; ?></td>
                            <td><?= $val->nama; ?></td>
                            <td><?= $val->produksi; ?></td>
                            <td><?= $val->supervisor; ?></td>
                            <td><?= $val->paraf_qc; ?></td>
                            <td><?= $val->paraf_produksi; ?></td>
                            <td><?= $val->paraf_supervisor; ?></td>

                            <td class="text-center">
                                <a href="<?= base_url('pem_pengemasan/edit/' . $val->uuid); ?>"
                                    class="btn btn-warning">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <a href="<?= base_url('pem_pengemasan/hapus/' . $val->uuid); ?>"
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
    </div>
</div>
</div>

<!-- jQuery harus di-load sebelum Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        var table = $('#dataTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            order: [[1, 'desc'], [0, 'asc']],
            columnDefs: [
                { type: 'num', targets: 0 }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "→",
                    previous: "←"
                }
            }
        });

    // Filter tanggal
        $('#tanggalFilter').on('change', function () {
            var selectedDate = $(this).val();
            if (selectedDate) {
                table.column(1).search("^" + selectedDate, true, false).draw();
            } else {
                table.column(1).search("").draw();
            }
        });

        <?php if ($this->session->flashdata('success_msg')): ?>
            $('#successModal').modal('show');
        <?php endif; ?>
        <?php if ($this->session->flashdata('error_msg')): ?>
            $('#errorModal').modal('show');
        <?php endif; ?>
    });
</script>
