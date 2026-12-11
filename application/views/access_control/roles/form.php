<?php
$editing = !empty($role);
$action  = $editing ? 'access_roles/update/' . (int) $role->id : 'access_roles/store';
$labels  = array(0 => 'Admin', 1 => 'Manager', 2 => 'SPV QC', 3 => 'Foreman/Forelady QC', 4 => 'Enginer', 5 => 'QC Inspector', 7 => 'Foreman/Forelady Produksi', 8 => 'Audit', 9 => 'Superadmin');
?>
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <?php $this->load->view('access_control/_flash'); ?>

    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title"><?= $editing ? 'EDIT ROLE' : 'TAMBAH ROLE' ?></h5>

        <div class="app-actions">
          <a href="<?= base_url('access_roles') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Kembali
          </a>
        </div>
      </div>

      <div class="app-card-body">
        <?= form_open($action, array('class' => 'app-form')) ?>

        <div class="form-section">
          <div class="form-section__title">
            <i class="bx bx-shield-quarter"></i> Informasi Role
          </div>
          <?php if (validation_errors()): ?>
            <div class="alert alert-danger small py-2 mb-3">
              <?= validation_errors() ?>
            </div>
          <?php endif; ?>

          <div class="app-form-grid">
            <div class="app-form-group">
              <label for="tipe_user">Tipe User</label>
              <?php if (!$editing): ?>
                <select id="tipe_user" name="tipe_user" class="form-control" required>
                  <option value="" disabled selected>Pilih tipe user</option>
                  <?php foreach ($allowed_types as $value => $unused): ?>
                    <option value="<?= (int) $value ?>" <?= set_select('tipe_user', (string) $value) ?>>
                      <?= (int) $value ?> — <?= html_escape(isset($labels[$value]) ? $labels[$value] : 'Role tambahan') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <small class="text-muted">Pilih tipe_user yang belum terdaftar dan sesuai dengan sistem login.</small>
              <?php else: ?>
                <input type="text" class="form-control" readonly
                value="<?= (int) $role->tipe_user ?> — <?= html_escape(isset($labels[(int) $role->tipe_user]) ? $labels[(int) $role->tipe_user] : 'Role tambahan') ?>">
                <small class="text-muted">Tipe user tidak dapat diubah agar hubungan dengan akun yang sudah ada tetap aman.</small>
              <?php endif; ?>
            </div>

            <div class="app-form-group">
              <label for="nama_role">Nama Role</label>
              <input type="text" id="nama_role" name="nama_role" maxlength="100" required
              class="form-control <?= form_error('nama_role') ? 'is-invalid' : '' ?>"
              value="<?= html_escape(set_value('nama_role', $editing ? $role->nama_role : '')) ?>"
              placeholder="Contoh: QC Inspector">
            </div>
          </div>
        </div>

        <div class="form-section">
          <div class="app-form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" maxlength="255"
            placeholder="Opsional..."><?= html_escape(set_value('deskripsi', $editing ? $role->deskripsi : '')) ?></textarea>
          </div>
        </div>

        <div class="app-form-actions">
          <button type="submit" class="btn btn-primary">
            <i class="bx bx-save"></i> Simpan
          </button>
          <a href="<?= base_url('access_roles') ?>" class="btn btn-secondary">
            <i class="bx bx-x"></i> Batal
          </a>
        </div>

        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>