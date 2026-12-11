<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pemeriksaan Pengayakan Produksi / </span>Pemeriksaan
        Pengayakan Produksi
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
                <h5 class="card-header">Data Pemeriksaan Pengayakan</h5>
                <div class="table-responsive text-nowrap">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>No</th>
                                <th>Date</th>
                                <th>Shift</th>
                                <th>Nama Barang</th>
                                <th>Kode Produksi</th>
                                <th>Exp. Date</th>
                                <th>Jumlah Barang</th>
                                <th>Screen Mess</th>
                                <th>Kerikil</th>
                                <th>Benang</th>
                                <th>Kondisi Screen Ayakan</th>
                                <th>QC</th>
                                <th>Paraf QC</th>
                                <th>Produksi</th>
                                <th>Paraf Produksi</th>
                                <th>Catatan</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($pem_pengayakan_produksi as $val) {
                                ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="select[]" value="<?= $val->uuid; ?>"
                                            class="rowCheckbox">
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $val->tanggal; ?></td>
                                    <td><?= $val->shift; ?></td>
                                    <td><?= $val->nama_barang; ?></td>
                                    <td><?= $val->kode_produksi; ?></td>
                                    <td><?= $val->exp_date; ?></td>
                                    <td><?= $val->jumlah_barang; ?></td>
                                    <td><?= $val->screen_mess; ?></td>
                                    <td><?= $val->kerikil; ?></td>
                                    <td><?= $val->benang; ?></td>
                                    <td><?= $val->kondisi_screen_ayakan; ?></td>
                                    <td><?= $val->nama; ?></td>
                                    <td><?= $val->paraf_qc; ?></td>
                                    <td><?= $val->produksi; ?></td>
                                    <td><?= $val->paraf_produksi; ?></td>
                                    <td><?= $val->catatan; ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('pem_pengayakan_produksi/paraf_produksi/' . $val->uuid); ?>"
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