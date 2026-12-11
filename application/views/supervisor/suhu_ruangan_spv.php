<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Supervisor /</span>Suhu Ruangan</h4>
        <div class="demo-inline-spacing">
            <div class="d-flex align-items-center justify-content-between">
                <div class="invisible-placeholder">
                    <a href="<?= base_url('suhu_ruangan/tambah') ?>" class="btn btn-primary">
                        <span class="tf-icons bx bxs-plus-circle"></span>&nbsp; Tambah
                    </a>
                    <style>
                        .invisible-placeholder {
                            visibility: hidden;
                            /* Keeps the space */
                        }
                    </style>
                </div>
                <div class="d-flex align-items-center">
                    <label for="tanggal" class="mr-2">Tanggal:</label>
                    <input type="date" class="form-control mr-2" id="tanggal" name="tanggal">
                </div>
                <script>
                    document.getElementById('tanggal').addEventListener('input', function () {
                        const filterDate = this.value;
                        const table = document.getElementById('suhuTable');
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
                <h5 class="card-header">Data Suhu Ruangan</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table" id="suhuTable">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>No</th>
                                <th>Date</th>
                                <th>Pukul</th>
                                <th>Chill Room</th>
                                <th>Cold Storage 1</th>
                                <th>Cold Storage 2</th>
                                <th>Anteroom</th>
                                <th>Seasoning T</th>
                                <th>Seasoning RH</th>
                                <th>Prep. Room</th>
                                <th>Cooking Room</th>
                                <th>Filling Room</th>
                                <th>Rice Room</th>
                                <th>Noodle Room</th>
                                <th>Topping Area</th>
                                <th>Packing (karton)</th>
                                <th>Dry T</th>
                                <th>Dry Rh</th>
                                <th>Cold stor. FG</th>
                                <th>Anteroom. FG</th>
                                <th>Keterangan</th>
                                <th>Qc</th>
                                <th>Paraf QC</th>
                                <th>Produksi</th>
                                <th>Paraf Produksi</th>
                                <th>Supervisor</th>
                                <th>Paraf Supervisor</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($suhu_ruangan as $val): ?>
                                <tr>
                                    <td><input type="checkbox" name="select[]" class="rowCheckbox"
                                            value="<?= $val->uuid ?>" /></td> <!-- Checkbox for each row -->
                                    <td><?= $no++; ?></td>
                                    <td><?= $val->date; ?></td>
                                    <td><?= $val->pukul; ?></td>
                                    <td><?= $val->chill_room; ?></td>
                                    <td><?= $val->cold_stor1; ?></td>
                                    <td><?= $val->cold_stor2; ?></td>
                                    <td><?= $val->anteroom; ?></td>
                                    <td><?= $val->sea_T; ?></td>
                                    <td><?= $val->sea_RH; ?></td>
                                    <td><?= $val->prep_room; ?></td>
                                    <td><?= $val->cooking_room; ?></td>
                                    <td><?= $val->filling_room; ?></td>
                                    <td><?= $val->rice_room; ?></td>
                                    <td><?= $val->noodle_room; ?></td>
                                    <td><?= $val->topping_area; ?></td>
                                    <td><?= $val->packing_karton; ?></td>
                                    <td><?= $val->dry_T; ?></td>
                                    <td><?= $val->dry_RH; ?></td>
                                    <td><?= $val->cold_fg; ?></td>
                                    <td><?= $val->anteroom_fg; ?></td>
                                    <td><?= $val->keterangan; ?></td>
                                    <td><?= $val->username; ?></td>
                                    <td><?= $val->paraf_qc; ?></td>
                                    <td><?= $val->produksi; ?></td>
                                    <td><?= $val->paraf_produksi; ?></td>
                                    <td><?= $val->supervisor; ?></td>
                                    <td><?= $val->paraf_spv; ?></td>
                                    <td>
                                        <a href="<?= base_url('suhu_ruangan_spv/edit_by_date/' . $val->date); ?>"
                                            class="btn btn-warning">
                                            <i class="bx bx-edit"></i> Paraf
                                        </a>
                                        <a href="<?= base_url('suhu_ruangan_spv/delete/' . $val->date); ?>"
                                            class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to delete all records for this date?');">
                                            <i class="bx bx-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>



                </div>
                <!-- Select All Checkbox Below the Table -->


                <div class="text-right mt-2" style="padding: 0 15px;"> <!-- Added padding -->
                    <a href="javascript:void(0);" class="btn btn-info btn-lg" onclick="downloadMultipleExcel()">
                        <i class="bx bx-printer"></i> Multi Download
                    </a>
                </div>
                <br>

                <script>
                    // JavaScript for "Select All" functionality
                    document.getElementById("selectAll").addEventListener("click", function () {
                        let checkboxes = document.querySelectorAll(".rowCheckbox");
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                    });

                    function downloadMultipleExcel() {
                        // Collect all selected checkboxes
                        let selectedUUIDs = [];
                        document.querySelectorAll('input[name="select[]"]:checked').forEach(function (checkbox) {
                            selectedUUIDs.push(checkbox.value);
                        });

                        // Check if any checkboxes are selected
                        if (selectedUUIDs.length === 0) {
                            alert("Please select at least one item.");
                            return;
                        }

                        // Build the URL with selected UUIDs as query parameters
                        let baseUrl = '<?php echo site_url("suhu_ruangan_spv/print_multiple_excel"); ?>';
                        let url = baseUrl + '?uuids=' + encodeURIComponent(selectedUUIDs.join(','));

                        // Redirect to the new URL
                        window.location.href = url;
                    }
                </script>

                <style>
                    /* Custom styles for the checkbox and buttons */
                    .form-check-label {
                        font-size: 1.1rem;
                        margin-left: 5px;
                    }

                    #selectAll {
                        width: 20px;
                        /* Size of the checkbox */
                        height: 20px;
                    }

                    .btn-info {
                        background-color: #228B22;
                        border-color: #228B22;
                        font-size: 1rem;
                        /* Larger font size for better visibility */
                        padding: 10px 20px;
                        /* Increased padding for better button size */
                        border-radius: 5px;
                        /* Rounded corners */
                    }

                    .btn-info:hover {
                        background-color: #138496;
                        /* Darker shade on hover */
                        border-color: #117a8b;
                        /* Darker border on hover */
                    }
                </style>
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