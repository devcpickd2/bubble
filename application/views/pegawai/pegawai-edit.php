<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">EDIT DATA PEGAWAI</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form"
                action="<?= base_url('pegawai/update/' . $pegawai->uuid) ?>"
                method="post">

                <input type="hidden" name="uuid" value="<?= html_escape($pegawai->uuid) ?>">

                <div class="app-form-grid">
                    <div class="app-form-group">
                        <label for="nama">Nama Karyawan</label>
                        <input type="text" id="nama" name="nama" class="form-control"
                        value="<?= html_escape($pegawai->nama) ?>">
                    </div>

                    <div class="app-form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                        value="<?= html_escape($pegawai->email) ?>">
                    </div>

                    <div class="app-form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                        value="<?= html_escape($pegawai->username) ?>">
                    </div>

                    <div class="app-form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                        value="<?= html_escape($pegawai->password) ?>">
                    </div>

                    <div class="app-form-group">
                        <label for="departemen">Departemen</label>
                        <select id="departemen" name="departemen"
                        class="form-select <?= form_error('departemen') ? 'invalid' : '' ?>">
                        <?php foreach ($departemen as $val): ?>
                            <option value="<?= $val->uuid; ?>"
                                <?= ($val->uuid == $pegawai->departemen) ? 'selected' : '' ?>>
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
                    <select id="tipe_user" name="tipe_user" class="form-select">
                        <option value="" disabled>Pilih Tipe User</option>
                        <option value="0" <?= ($pegawai->tipe_user == 0) ? 'selected' : '' ?>>Admin</option>
                        <option value="1" <?= ($pegawai->tipe_user == 1) ? 'selected' : '' ?>>Manager</option>
                        <option value="2" <?= ($pegawai->tipe_user == 2) ? 'selected' : '' ?>>Supervisor QC</option>
                        <option value="3" <?= ($pegawai->tipe_user == 3) ? 'selected' : '' ?>>Foreman/Forelady QC</option>
                        <option value="7" <?= ($pegawai->tipe_user == 7) ? 'selected' : '' ?>>Foreman/Forelady Produksi</option>
                        <option value="4" <?= ($pegawai->tipe_user == 4) ? 'selected' : '' ?>>Staff</option>
                        <option value="5" <?= ($pegawai->tipe_user == 5) ? 'selected' : '' ?>>QC Inspector</option>
                        <option value="6" <?= ($pegawai->tipe_user == 6) ? 'selected' : '' ?>>Section Head</option>
                    </select>
                </div>
            </div>

            <div class="app-form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save"></i> Update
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
