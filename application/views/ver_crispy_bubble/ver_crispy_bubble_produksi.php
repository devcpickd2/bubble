<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Verif Crispy Bubble / </span>Verif Crispy Bubble Produksi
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
    const table = document.getElementById('dataTable'); // Ganti ke ID yang benar
    const rows = table.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const dateCell = row.cells[2]; // Kolom ke-3 (index 2) adalah kolom tanggal
        const rowDate = dateCell.textContent.trim();

        if (rowDate.startsWith(filterDate)) {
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
                <h5 class="card-header">Data Verif Crispy Bubble</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                      
                                <th>Aroma 1</th>
                                <th>Aroma 2</th>
                                <th>Aroma 3</th>
                                <th>Aroma 4</th>
                    
                                <th>Tekstur 1</th>
                                <th>Tekstur 2</th>
                                <th>Tekstur 3</th>
                                <th>Tekstur 4</th>
                  
                                <th>Warna 1</th>
                                <th>Warna 2</th>
                                <th>Warna 3</th>
                                <th>Warna 4</th>
                     
                                <th>Suhu Produk</th>
                           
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
                                <th>Paraf Qc</th>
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
                                            class="rowCheckbox">
                                    </td>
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
                           
                                    <td><?= $val->aroma_1; ?></td>
                                    <td><?= $val->aroma_2; ?></td>
                                    <td><?= $val->aroma_3; ?></td>
                                    <td><?= $val->aroma_4; ?></td>
                            
                                    <td><?= $val->tekstur_1; ?></td>
                                    <td><?= $val->tekstur_2; ?></td>
                                    <td><?= $val->tekstur_3; ?></td>
                                    <td><?= $val->tekstur_4; ?></td>
                               
                                    <td><?= $val->warna_1; ?></td>
                                    <td><?= $val->warna_2; ?></td>
                                    <td><?= $val->warna_3; ?></td>
                                    <td><?= $val->warna_4; ?></td>
                            
                                    <td><?= $val->suhu_produk; ?></td>
                            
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
                                    <td><?= $val->paraf_qc; ?></td>
                                    <td class="text-center">
           
                                        <a href="<?= base_url('ver_crispy_bubble_produksi/paraf_produksi/' . $val->uuid); ?>"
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