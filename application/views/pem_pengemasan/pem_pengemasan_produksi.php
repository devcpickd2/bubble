<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pemeriksaan Pengayakan Produksi /
            </span>Pemeriksaan
            Pengayakan Produksi Produksi
        </h4>
        <div class="demo-inline-spacing">
            <div class="d-flex align-items-center justify-content-between">

                <div class="d-flex align-items-center">
                    <label for="tanggal" class="mr-2">Tanggal:</label>
                    <input type="date" class="form-control mr-2" id="tanggal" name="tanggal">
                </div>
                <script>
                    document.getElementById('tanggal').addEventListener('input', function () {
                        const filterDate = this.value;
                        const table = document.getElementById('dataTable');
                        const rows = table.querySelectorAll('tbody tr');

                        rows.forEach(row => {
                            const dateCell = row.cells[2]; // Assuming the date is in the 3rd column
                            if (dateCell.textContent.startsWith(filterDate)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });
                    });
                </script>
            </div>
        </div>
        <hr class="my-5" />
        <!-- Responsive Table -->
        <div class="card">
            <?php if ($this->session->flashdata('success_msg')): ?>
                <div id="successModal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Success!</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <?= $this->session->flashdata('success_msg') ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="close btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif ?>

            <?php if ($this->session->flashdata('error_msg')): ?>
                <div id="errorModal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Error!</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <?= $this->session->flashdata('error_msg') ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="close btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif ?>
            <!-- / Alert Modals -->
            <!-- Responsive Table -->
            <div class="card">
                <h5 class="card-header">Data Pemeriksaan Pengayakan Produksi</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Select</th>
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
                                <th>Kondisi Seal Karton Box</th>|
                                <th>Keterangan</th>|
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
                            foreach ($pem_pengemasan_produksi as $val) {
                                ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="select[]" value="<?= $val->uuid; ?>"
                                            class="rowCheckbox">
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $val->tanggal; ?></td>
                                    <td><?= $val->shift; ?></td>
                                    <td><?= $val->pukul; ?></td>
                                    <td><?= $val->nama_produk; ?></td>
                                    <td><?= $val->kode_produksi_exp_date; ?></td>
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
                                        <a href="<?= base_url('pem_pengemasan_produksi/paraf_produksi/' . $val->uuid); ?>"
                                            class="btn btn-warning">
                                            <i class="bx bx-edit"></i> Paraf Produksi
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
            <!--/ Responsive Table -->
        </div>
        <!-- / Content -->
    </div>
    <script>
        $(document).ready(function () {
            <?php if ($this->session->flashdata('success_msg')): ?>
                $('#successModal').modal('show');
            <?php endif ?>

            <?php if ($this->session->flashdata('error_msg')): ?>
                $('#errorModal').modal('show');
            <?php endif ?>

            $('.modal .close').on('click', function () {
                $(this).closest('.modal').modal('hide');
            });
        });
    </script>