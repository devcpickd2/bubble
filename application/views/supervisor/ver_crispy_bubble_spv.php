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
            <h4 class="card-header text-white" style="background-color: #6c757d;">Daftar Verifikasi Proses Produksi</h4>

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
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Nama Produk</th>
                            <th>Jenis Produk</th>
                            <th>Kode Produksi</th>
                            <th>Best Before</th>
                            <th>Jam Mulai Proses Mixing 1</th>
                            <th>Jam Mulai Proses Mixing 2</th>
                            <th>Jam Mulai Proses Mixing 3</th>
                            <th>Jam Mulai Proses Mixing 4</th>
                            <th>Raw Material</th>
                            <th>Waktu Mixing (3 Menit)</th>
                            <th>Hasil Mixing</th>
                            <th>Suhu Proses Ekstruksi</th>
                            <th>Main Transducer</th>
                            <th>Feeder Transducer</th>
                            <th>Cutter Transducer</th>
                            <th>Visual</th>
                            <th>Diameter Crispy Bubble</th>
                            <th>Speed Rotasi</th>
                            <th>Suhu Proses 60-70</th>
                            <th>Suhu Produk 50-60</th>
                            <th>Rasa 1</th>
                            <th>Rasa 2</th>
                            <th>Rasa 3</th>
                            <th>Rasa 4</th>
                            <th>Rasa 5</th>
                            <th>Rasa 6</th>
                            <th>Aroma 1</th>
                            <th>Aroma 2</th>
                            <th>Aroma 3</th>
                            <th>Aroma 4</th>
                            <th>Aroma 5</th>
                            <th>Aroma 6</th>
                            <th>Tekstur 1</th>
                            <th>Tekstur 2</th>
                            <th>Tekstur 3</th>
                            <th>Tekstur 4</th>
                            <th>Tekstur 5</th>
                            <th>Tekstur 6</th>
                            <th>Warna 1</th>
                            <th>Warna 2</th>
                            <th>Warna 3</th>
                            <th>Warna 4</th>
                            <th>Warna 5</th>
                            <th>Warna 6</th>
                            <th>Suhu Produk</th>
                            <th>Kadar Air Produk</th>
                            <th>Ukuran Ayakan</th>
                            <th>Bulk Density</th>
                            <th>Kadar Air Produk (2)</th>
                            <th>Jam Selesai Proses Pengayakan 1</th>
                            <th>Jam Selesai Proses Pengayakan 2</th>
                            <th>Gambar 1</th>
                            <th>Gambar 2</th>
                            <th>Gambar 3</th>
                            <th>Gambar 4</th>
                            <th>Berat Produk Per Kemasan</th>
                            <th>Kondisi Kemasan</th>
                            <th>Catatan</th>
                            <th>Produksi</th>
                            <th>Paraf Produksi</th>
                            <th>QC</th>
                            <th>Supervisor</th>
                            <th>Paraf Supervisor</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($ver_crispy_bubble as $val) {
                            ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="select[]" value="<?= $val->uuid; ?>"
                                    class="rowCheckbox" onclick="ensureSingleSelect(this);">
                                </td>

                                <script>
                                    function ensureSingleSelect(currentCheckbox) {
                                            // Dapatkan semua checkbox dengan class "rowCheckbox"
                                        const checkboxes = document.querySelectorAll('.rowCheckbox');

                                            // Loop melalui semua checkbox
                                        checkboxes.forEach((checkbox) => {
                                                // Jika checkbox bukan yang saat ini diklik, hapus centang
                                            if (checkbox !== currentCheckbox) {
                                                checkbox.checked = false;
                                            }
                                        });
                                    }
                                </script>
                                <td><?= $no; ?></td>
                                <td><?= $val->date; ?></td>
                                <td><?= $val->shift; ?></td>
                                <td><?= $val->nama_produk; ?></td>
                                <td><?= $val->jenis_produk; ?></td>
                                <td><?= $val->kode_produksi; ?></td>
                                <td><?= $val->best_before; ?></td>
                                <td><?= $val->jam_mulai_proses_mixing; ?></td>
                                <td><?= $val->jam_mulai_proses_mixing_2; ?></td>
                                <td><?= $val->jam_mulai_proses_mixing_3; ?></td>
                                <td><?= $val->jam_mulai_proses_mixing_4; ?></td>
                                <td><?= $val->raw_material; ?></td>
                                <td><?= $val->waktu_mixing_3_menit; ?></td>
                                <td><?= $val->hasil_mixing; ?></td>
                                <td><?= $val->suhu_proses_ekstruksi; ?></td>
                                <td><?= $val->main_transducer; ?></td>
                                <td><?= $val->feeder_transducer; ?></td>
                                <td><?= $val->cutter_transducer; ?></td>
                                <td><?= $val->visual; ?></td>
                                <td><?= $val->diameter_crispy_bubble; ?></td>
                                <td><?= $val->speed_rotasi; ?></td>
                                <td><?= $val->suhu_proses_60_70; ?></td>
                                <td><?= $val->suhu_produk_50_60; ?></td>
                                <td><?= $val->rasa_1; ?></td>
                                <td><?= $val->rasa_2; ?></td>
                                <td><?= $val->rasa_3; ?></td>
                                <td><?= $val->rasa_4; ?></td>
                                <td><?= $val->rasa_5; ?></td>
                                <td><?= $val->rasa_6; ?></td>
                                <td><?= $val->aroma_1; ?></td>
                                <td><?= $val->aroma_2; ?></td>
                                <td><?= $val->aroma_3; ?></td>
                                <td><?= $val->aroma_4; ?></td>
                                <td><?= $val->aroma_5; ?></td>
                                <td><?= $val->aroma_6; ?></td>
                                <td><?= $val->tekstur_1; ?></td>
                                <td><?= $val->tekstur_2; ?></td>
                                <td><?= $val->tekstur_3; ?></td>
                                <td><?= $val->tekstur_4; ?></td>
                                <td><?= $val->tekstur_5; ?></td>
                                <td><?= $val->tekstur_6; ?></td>
                                <td><?= $val->warna_1; ?></td>
                                <td><?= $val->warna_2; ?></td>
                                <td><?= $val->warna_3; ?></td>
                                <td><?= $val->warna_4; ?></td>
                                <td><?= $val->warna_5; ?></td>
                                <td><?= $val->warna_6; ?></td>
                                <td><?= $val->suhu_produk; ?></td>
                                <td><?= $val->kadar_air_produk; ?></td>
                                <td><?= $val->ukuran_ayakan; ?></td>
                                <td><?= $val->bulk_density; ?></td>
                                <td><?= $val->kadar_air_produk_2; ?></td>
                                <td><?= $val->jam_selesai_proses_pengayakan_1; ?></td>
                                <td><?= $val->jam_selesai_proses_pengayakan_2; ?></td>
                                <td><?= $val->gambar_1; ?></td>
                                <td><?= $val->gambar_2; ?></td>
                                <td><?= $val->gambar_3; ?></td>
                                <td><?= $val->gambar_4; ?></td>
                                <td><?= $val->berat_produk_per_kemasan; ?></td>
                                <td><?= $val->kondisi_kemasan; ?></td>
                                <td><?= $val->catatan; ?></td>
                                <td><?= $val->produksi; ?></td>
                                <td><?= $val->paraf_produksi; ?></td>
                                <td><?= $val->nama; ?></td>
                                <td><?= $val->supervisor; ?></td>
                                <td><?= $val->paraf_supervisor; ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('ver_crispy_bubble_spv/edit/' . $val->uuid); ?>"
                                        class="btn btn-warning">
                                        <i class="bx bx-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('ver_crispy_bubble_spv/hapus/' . $val->uuid); ?>"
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
        let baseUrl = '<?php echo site_url("ver_crispy_bubble_spv/print_multiple_excel"); ?>';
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
