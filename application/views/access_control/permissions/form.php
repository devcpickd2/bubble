<?php
$editing = !empty($permission);
$action  = $editing ? 'access_permissions/update/' . (int) $permission->id : 'access_permissions/store';
?>
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <?php $this->load->view('access_control/_flash'); ?>
    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title"><?= $editing ? 'EDIT PERMISSION' : 'TAMBAH PERMISSION' ?></h5>
        <div class="app-actions">
          <a href="<?= base_url('access_permissions') ?>" class="btn btn-secondary btn-sm"><i class="bx bx-arrow-back"></i> Kembali</a>
        </div>
      </div>
      <div class="app-card-body">
        <?= form_open($action, array('class' => 'app-form')) ?>
        <div class="form-section">
          <div class="form-section__title"><i class="bx bx-key"></i> Informasi Permission</div>
          <?php if (validation_errors()): ?>
            <div class="alert alert-danger small py-2 mb-3"><?= validation_errors() ?></div>
          <?php endif; ?>
          <div class="row">
            <div class="col-md-6">
              <div class="app-form-group mb-3">
                <label for="nama_permission">Nama Permission</label>
                <input type="text" id="nama_permission" name="nama_permission" maxlength="150" required class="form-control <?= form_error('nama_permission') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_permission', $editing ? $permission->nama_permission : '')) ?>" placeholder="Contoh: Akses Recycle Bin">
              </div>
              <div class="app-form-group mb-3">
                <label for="permission_key">Permission Key</label>
                <input type="text" id="permission_key" name="permission_key" maxlength="150" pattern="[a-zA-Z0-9 _.\-]+" required class="form-control <?= form_error('permission_key') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('permission_key', $editing ? $permission->permission_key : '')) ?>" placeholder="Contoh: can access recycle">
                <small class="text-muted">Digunakan pada view atau controller, misalnya <code>can_access('can access recycle')</code>. Jika key diubah, sesuaikan juga pemakaiannya pada kode.</small>
              </div>
              <div class="app-form-group mb-3">
                <label for="modul">Modul</label>
                <input type="text" id="modul" name="modul" maxlength="100" required class="form-control <?= form_error('modul') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('modul', $editing ? $permission->modul : 'Umum')) ?>" placeholder="Contoh: Verifikasi">
              </div>
            </div>
          </div>
        </div>
        <div class="form-section">
          <div class="row">
            <div class="col-md-6">
              <div class="app-form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" maxlength="255" placeholder="Opsional..."><?= html_escape(set_value('deskripsi', $editing ? $permission->deskripsi : '')) ?></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="app-form-actions">
          <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Simpan</button>
          <a href="<?= base_url('access_permissions') ?>" class="btn btn-secondary"><i class="bx bx-x"></i> Batal</a>
        </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>