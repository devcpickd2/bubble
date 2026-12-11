<?php
$grouped = array();
foreach ($permissions as $p) {
  $grouped[!empty($p->modul) ? $p->modul : 'Umum'][] = $p;
}
?>
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <?php $this->load->view('access_control/_flash'); ?>
    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title">ATUR PERMISSION - <?= html_escape(strtoupper($role->nama_role)) ?></h5>
        <div class="app-actions">
          <a href="<?= base_url('access_roles') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Kembali
          </a>
        </div>
      </div>

      <div class="app-card-body">
        <div class="app-toolbar">
          <div class="app-toolbar-left">
            <span class="text-muted">
              <i class="bx bx-user-check"></i> Tipe User <?= (int) $role->tipe_user ?> — centang permission yang diberikan ke role ini
            </span>
          </div>
        </div>

        <?php if ((int) $role->tipe_user === 9): ?>
          <div class="alert alert-info small py-2 mb-3">
            Superadmin mendapatkan akses penuh melalui helper <code>can_access()</code>.
            Assignment di bawah tidak membatasi Superadmin.
          </div>
        <?php endif; ?>

        <?php if (empty($permissions)): ?>
          <div class="alert alert-warning small py-2 mb-0">
            Belum ada permission. Buat terlebih dahulu di halaman
            <a href="<?= base_url('access_permissions') ?>" class="alert-link">Permission</a>.
          </div>
        <?php else: ?>
          <?= form_open('access_roles/save_permissions/' . (int) $role->id, array('class' => 'app-form')) ?>

          <?php foreach ($grouped as $modul => $items): ?>
            <div class="form-section">
              <div class="form-section__title">
                <i class="bx bx-folder-open"></i> <?= html_escape($modul) ?>
              </div>

              <div class="row">
                <?php foreach ($items as $p): ?>
                  <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100 bg-white">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="permission_ids[]" id="permission_<?= (int) $p->id ?>" value="<?= (int) $p->id ?>" <?= in_array((int) $p->id, $selected_ids, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="permission_<?= (int) $p->id ?>">
                          <strong><?= html_escape($p->nama_permission) ?></strong>
                        </label>
                      </div>
                      <div class="mt-2 ms-4">
                        <code><?= html_escape($p->permission_key) ?></code>
                        <?php if (!empty($p->deskripsi)): ?>
                          <p class="text-muted small mb-0 mt-1"><?= html_escape($p->deskripsi) ?></p>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="app-form-actions">
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-save"></i> Simpan Permission
            </button>
            <a href="<?= base_url('access_roles') ?>" class="btn btn-secondary">
              <i class="bx bx-x"></i> Batal
            </a>
          </div>

          <?= form_close() ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>