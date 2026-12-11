<?php $shift_now = (string) ($data->shift ?? ''); ?>
<?php $is_audit = (int) $data->is_audit === 1; ?>
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <?php if ($is_audit): ?>
      <div class="audit-banner" role="note" aria-label="Informasi mode edit audit">
        <div class="audit-banner__main">
          <div class="audit-banner__icon"><i class="bx bx-user-check"></i></div>
          <div>
            <h5 class="audit-banner__title"><i class="bx bx-edit"></i> MODE EDIT DATA AUDIT</h5>
            <p class="audit-banner__text">
              Anda sedang mengedit salinan data khusus untuk keperluan <strong>Audit QC System</strong>. Data operasional utama tidak terpengaruh.
            </p>
          </div>
        </div>
        <span class="audit-banner__badge"><i class="bx bx-check-double"></i> AUDIT PERSISTENCE ACTIVE</span>
      </div>
    <?php endif; ?>

    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PEMERIKSAAN METAL DETECTOR' : 'UPDATE PEMERIKSAAN METAL DETECTOR' ?></h5>
        <div class="app-actions">
          <a href="<?= base_url($is_audit ? 'metal/audit' : 'metal') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Kembali
          </a>
        </div>
      </div>

      <div class="app-card-body">
        <form action="<?= base_url('metal/update') ?>" method="post">
          <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

          <table class="table table-bordered align-middle">
            <tbody>
              <tr>
                <td><strong>Tanggal</strong></td>
                <td colspan="3">
                  <input type="date" name="date" class="form-control" value="<?= html_escape($data->date ?? '') ?>" required>
                </td>
              </tr>
              <tr>
                <td><strong>Shift</strong></td>
                <td>
                  <select name="shift" class="form-select" required>
                    <?php foreach (array('1', '2', '3') as $s): ?>
                      <option value="<?= $s ?>" <?= $shift_now === $s ? 'selected' : '' ?>>Shift <?= $s ?></option>
                    <?php endforeach; ?>
                    <?php if ($shift_now !== '' && !in_array($shift_now, array('1', '2', '3'), true)): ?>
                      <option value="<?= html_escape($shift_now) ?>" selected><?= html_escape($shift_now) ?></option>
                    <?php endif; ?>
                  </select>
                </td>
                <td><strong>Pukul</strong></td>
                <td>
                  <input type="time" name="pukul" class="form-control"
                  value="<?= html_escape(!empty($data->pukul) ? substr($data->pukul, 0, 5) : '') ?>" required>
                </td>
              </tr>
              <tr>
                <td><strong>Nama Produk</strong></td>
                <td><input type="text" name="nama_produk" class="form-control" value="<?= html_escape($data->nama_produk ?? '') ?>" required></td>
                <td><strong>Kode Produksi</strong></td>
                <td><input type="text" name="kode_produksi" class="form-control" value="<?= html_escape($data->kode_produksi ?? '') ?>" required></td>
              </tr>
              <tr>
                <td><strong>No. Program</strong></td>
                <td colspan="3"><input type="text" name="no_program" class="form-control" value="<?= html_escape($data->no_program ?? '') ?>" required></td>
              </tr>
              <tr class="text-center">
                <th></th>
                <th>Fe</th>
                <th>Non Fe</th>
                <th>SUS 304</th>
              </tr>
              <tr>
                <td><strong>Standar</strong></td>
                <td><input type="text" readonly class="form-control text-center" name="std_fe" value="2.0"></td>
                <td><input type="text" readonly class="form-control text-center" name="std_nonfe" value="2.0"></td>
                <td><input type="text" readonly class="form-control text-center" name="std_sus" value="2.5"></td>
              </tr>
              <tr class="bg-light text-center">
                <th></th>
                <th>Depan</th>
                <th>Tengah</th>
                <th>Belakang</th>
              </tr>
              <?php
              $deteksi = array(
                'fe'    => 'Deteksi FE',
                'nonfe' => 'Deteksi Non-FE',
                'sus'   => 'Deteksi SUS 304',
              );
              foreach ($deteksi as $key => $label): ?>
                <tr>
                  <td><strong><?= $label ?></strong></td>
                  <?php foreach (array('d', 't', 'b') as $pos): ?>
                    <td class="text-center">
                      <input type="checkbox" style="width:25px;height:25px;" name="<?= $key . '_' . $pos ?>" value="terdeteksi"
                      <?= ($data->{$key . '_' . $pos} ?? '') === 'terdeteksi' ? 'checked' : '' ?>>
                      <?php $f = $key . '_' . $pos; ?>
                      <?php if (!empty($audit_diubah[$f])): ?>
                        <div class="app-hint text-warning">
                          <i class="bx bx-info-circle"></i>
                          Diubah dari <b><?= html_escape($audit_diubah[$f]['dari']) ?></b>
                          menjadi <b><?= html_escape($audit_diubah[$f]['ke']) ?></b>
                          sesuai standar Master Audit.
                        </div>
                      <?php endif; ?>
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
              <tr>
                <td><strong>Keterangan</strong></td>
                <td colspan="3"><textarea name="keterangan" class="form-control" rows="2"><?= html_escape($data->keterangan ?? '') ?></textarea></td>
              </tr>
              <tr>
                <td><strong>Catatan</strong></td>
                <td colspan="3"><textarea name="catatan" class="form-control" rows="2"><?= html_escape($data->catatan ?? '') ?></textarea></td>
              </tr>
            </tbody>
          </table>

          <div class="app-form-actions">
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-save"></i> Update
            </button>
            <a href="<?= base_url($is_audit ? 'metal/audit' : 'metal') ?>" class="btn btn-secondary">
              <i class="bx bx-x"></i> Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>