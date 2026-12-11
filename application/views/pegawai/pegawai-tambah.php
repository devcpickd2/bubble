<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH PEGAWAI</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pegawai/tambah') ?>" method="post">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="nama">Nama Karyawan</label>
                            <input type="text" id="nama" name="nama" class="form-control"
                            placeholder="Masukkan nama karyawan..." required>
                        </div>

                        <div class="app-form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                            placeholder="Masukkan alamat email...">
                        </div>

                        <div class="app-form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control"
                            placeholder="Masukkan username..." required>
                        </div>

                        <div class="app-form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password..." required>
                        </div>

                        <div class="app-form-group">
                            <label for="departemen">Departemen</label>
                            <select id="departemen" name="departemen"
                            class="form-select <?= form_error('departemen') ? 'invalid' : '' ?>">
                            <option value="" disabled selected>Pilih Departemen</option>
                            <?php foreach ($departemen as $val): ?>
                                <option value="<?= $val->uuid; ?>"
                                    <?= set_select('departemen', $val->uuid); ?>>
                                    <?= html_escape($val->departemen); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback <?= !empty(form_error('departemen')) ? 'd-block' : '' ?>">
                            <?= form_error('departemen') ?>
                        </div>
                    </div>

                    <div class="app-form-group">
                        <label for="tipe_user">Tipe User</label>
                        <select id="tipe_user" name="tipe_user" class="form-select" required>
                            <option value="" disabled selected>Pilih Tipe User</option>
                            <option value="0">Admin</option>
                            <option value="1">Manager</option>
                            <option value="2">Supervisor QC</option>
                            <option value="3">Foreman/Forelady QC</option>
                            <option value="7">Foreman/Forelady Produksi</option>
                            <option value="4">Staff</option>
                            <option value="5">QC Inspector</option>
                            <option value="6">Section Head</option>
                        </select>
                    </div>
                </div>

                <div class="app-form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
</div>
