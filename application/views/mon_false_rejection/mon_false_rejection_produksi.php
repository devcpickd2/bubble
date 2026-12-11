<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">monitoring false rejection Produksi /
            </span>monitoring false rejection Produksi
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
                <h5 class="card-header">Data monitoring false rejection</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Shift</th>
                                <th>Mesin</th>
                                <th>Nama Produk</th>
                                <th>Kode Produksi</th>
                                <th>Jumlah Pack/Bag Tidak Lolos</th>
                                <th>Jumlah Pack/Bag Terdapat Kontaminan</th>
                                <th>Jenis Kontaminan</th>
                                <th>Posisi Kontaminan</th>
                                <th>False Rejections</th>
                                <th>Nama</th>
                                <th>Produksi</th>
                                <th>Supervisor</th>
                                <th>Paraf QC</th>
                                <th>Paraf Produksi</th>
                                <th>Paraf Supervisor</th>
                                <th>Catatan</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($mon_false_rejection_produksi as $val) {
                                ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="select[]" value="<?= $val->uuid; ?>"
                                            class="rowCheckbox">
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $val->tanggal; ?></td>
                                    <td><?= $val->shift; ?></td>
                                    <td><?= $val->mesin; ?></td>
                                    <td><?= $val->nama_produk; ?></td>
                                    <td><?= $val->kode_produksi; ?></td>
                                    <td><?= $val->jumlah_pack_bag_tidak_lolos; ?></td>
                                    <td><?= $val->jumlah_pack_bag_terdapat_kontaminan; ?></td>
                                    <td><?= $val->jenis_kontaminan; ?></td>
                                    <td><?= $val->posisi_kontaminan; ?></td>
                                    <td><?= $val->false_rejections; ?></td>
                                    <td><?= $val->nama; ?></td>
                                    <td><?= $val->produksi; ?></td>
                                    <td><?= $val->supervisor; ?></td>
                                    <td><?= $val->paraf_qc; ?></td>
                                    <td><?= $val->paraf_produksi; ?></td>
                                    <td><?= $val->paraf_supervisor; ?></td>
                                    <td><?= $val->catatan; ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('mon_false_rejection_produksi/paraf_produksi/' . $val->uuid); ?>"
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