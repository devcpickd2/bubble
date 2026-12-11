<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Suhu Ruang /</span> Tambah</h4>
        <div class="card">
            <h5 class="card-header">Tambah</h5>
            <div class="card-body">
                <form action="<?= base_url('suhu_ruang/tambah') ?>" method="post" enctype="multipart/form-data">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Date</label>
                                <input type="date" name="date" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Shift</label>
                                <select name="shift" class="form-control">
                                    <option disabled selected>Pilih Shift</option>
                                    <option value="1">Shift 1</option>
                                    <option value="2">Shift 2</option>
                                    <option value="3">Shift 3</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kondisi</label>
                                <textarea name="kondisi" class="form-control" rows="3"
                                    placeholder="OK atau TIDAK OK atau Lainya"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Problem</label>
                                <textarea name="problem" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Tindakan Koreksi</label>
                                <textarea name="tindakan_koreksi" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Verifikasi Koreksi</label>
                                <textarea name="verifikasi_koreksi" class="form-control" rows="3"></textarea>
                            </div>

                            <!-- Produksi Dropdown -->
                            <div class="mb-3">
                                <label for="produksi" class="form-label font-weight-bold">Produksi</label>
                                <select id="produksi" name="produksi" class="form-select">
                                    <option value="" disabled selected>Pilih Produksi</option>
                                    <option value="Acmad Muztaba">Acmad Muztaba</option>
                                    <option value="Fikri Bakti">Fikri Bakti</option>
                                    <option value="Udi Wahyudi">Udi Wahyudi</option>
                                    <option value="Iit Suryadi">Iit Suryadi</option>
                                </select>
                                <small class="form-text text-muted">
                                    <strong>Format Input:</strong> Pilih opsi Produksi yang sesuai.
                                </small>
                            </div>
                            <div class="mb-3">
                                <label for="paraf_produksi" class="form-label">Paraf Produksi</label>
                                <select class="form-select" id="paraf_produksi" name="paraf_produksi">
                                    <option value="">Pilih Paraf Produksi</option>
                                    <option value="✔">✔ (Sudah Paraf)</option>
                                    <option value="✘">✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kolom Kanan (Preview) -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Preview</label>
                                <div id="preview" class="border p-3">
                                    <h5>Preview Data</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>ITEM</th>
                                                <th>Kondisi</th>
                                                <th>Problem</th>
                                                <th>Tindakan Koreksi</th>
                                                <th>Verifikasi Koreksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Higiene Karyawan</td>
                                                <td><span id="preview-kondisi-higiene_karyawan"></span></td>
                                                <td><span id="preview-problem-higiene_karyawan"></span></td>
                                                <td><span id="preview-tindakan_koreksi-higiene_karyawan"></span></td>
                                                <td><span id="preview-verifikasi_koreksi-higiene_karyawan"></span></td>
                                            </tr>
                                            <tr>
                                                <td>Kebersihan Area dan Mesin</td>
                                                <td><span id="preview-kondisi-kebersihan_area"></span></td>
                                                <td><span id="preview-problem-kebersihan_area"></span></td>
                                                <td><span id="preview-tindakan_koreksi-kebersihan_area"></span></td>
                                                <td><span id="preview-verifikasi_koreksi-kebersihan_area"></span></td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        // Fungsi untuk memperbarui preview saat form diubah
                        document.querySelectorAll('input, select, textarea').forEach(element => {
                            element.addEventListener('input', updatePreview);
                        });

                        function updatePreview() {
                            // Ambil nilai dari setiap field
                            let kondisi = document.querySelector('[name="kondisi"]').value.split(',');
                            let problem = document.querySelector('[name="problem"]').value.split(',');
                            let tindakan_koreksi = document.querySelector('[name="tindakan_koreksi"]').value.split(',');
                            let verifikasi_koreksi = document.querySelector('[name="verifikasi_koreksi"]').value.split(',');

                            // Update Higiene Karyawan
                            document.getElementById('preview-kondisi-higiene_karyawan').textContent = kondisi[0] || '';
                            document.getElementById('preview-problem-higiene_karyawan').textContent = problem[0] || '';
                            document.getElementById('preview-tindakan_koreksi-higiene_karyawan').textContent = tindakan_koreksi[0] || '';
                            document.getElementById('preview-verifikasi_koreksi-higiene_karyawan').textContent = verifikasi_koreksi[0] || '';

                            // Update Kebersihan Area dan Mesin
                            document.getElementById('preview-kondisi-kebersihan_area').textContent = kondisi[1] || '';
                            document.getElementById('preview-problem-kebersihan_area').textContent = problem[1] || '';
                            document.getElementById('preview-tindakan_koreksi-kebersihan_area').textContent = tindakan_koreksi[1] || '';
                            document.getElementById('preview-verifikasi_koreksi-kebersihan_area').textContent = verifikasi_koreksi[1] || '';

                          
                        }
                    </script>





                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
                        <a href="<?= base_url('suhu_ruang') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
                            Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function updateTimeOptions() {
        const shift = document.getElementById("shift").value;
        const pukulSelect = document.getElementById("pukul");
        pukulSelect.innerHTML = "";

        if (shift === "1") {
            addOption(pukulSelect, "07:00", "07:00");
            addOption(pukulSelect, "08:00", "08:00");
            addOption(pukulSelect, "09:00", "09:00");
            addOption(pukulSelect, "10:00", "10:00");
            addOption(pukulSelect, "11:00", "11:00");
            addOption(pukulSelect, "12:00", "12:00");
            addOption(pukulSelect, "13:00", "13:00");
            addOption(pukulSelect, "14:00", "14:00");
            addOption(pukulSelect, "15:00", "15:00");
        } else if (shift === "2") {
            addOption(pukulSelect, "15:00", "15:00");
            addOption(pukulSelect, "16:00", "16:00");
            addOption(pukulSelect, "17:00", "17:00");
            addOption(pukulSelect, "18:00", "18:00");
            addOption(pukulSelect, "19:00", "19:00");
            addOption(pukulSelect, "20:00", "20:00");
            addOption(pukulSelect, "21:00", "21:00");
            addOption(pukulSelect, "22:00", "22:00");
            addOption(pukulSelect, "23:00", "23:00");
        } else if (shift === "3") {
            addOption(pukulSelect, "23:00", "23:00");
            addOption(pukulSelect, "00:00", "00:00");
            addOption(pukulSelect, "01:00", "01:00");
            addOption(pukulSelect, "02:00", "02:00");
            addOption(pukulSelect, "03:00", "03:00");
            addOption(pukulSelect, "04:00", "04:00");
            addOption(pukulSelect, "05:00", "05:00");
            addOption(pukulSelect, "06:00", "06:00");
            addOption(pukulSelect, "07:00", "07:00");
        }
    }

    function addOption(select, text, value) {
        const option = document.createElement("option");
        option.text = text;
        option.value = value;
        select.add(option);
    }

    var inputDate = document.getElementById('date');

    var now = new Date();
    var year = now.getFullYear();
    var month = String(now.getMonth() + 1).padStart(2, '0');
    var day = String(now.getDate()).padStart(2, '0');

    inputDate.value = year + '-' + month + '-' + day;
    inputTime.value = hours + ':' + minutes;
</script>