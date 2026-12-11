<?php
date_default_timezone_set('Asia/Jakarta');
$jam = (int) date('H');
// Shift otomatis: 07:00-14:59 = 1, 15:00-22:59 = 2, selain itu = 3
if ($jam >= 7 && $jam < 15) {
  $shift_now = 1;
} elseif ($jam >= 15 && $jam < 23) {
  $shift_now = 2;
} else {
  $shift_now = 3;
}
?>
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title">TAMBAH PEMERIKSAAN METAL DETECTOR</h5>
        <div class="app-actions">
          <a href="<?= base_url('metal') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Kembali
          </a>
        </div>
      </div>

      <div class="app-card-body">
        <form action="<?= base_url('metal/tambah') ?>" method="post">
          <table class="table table-bordered align-middle">
            <tbody>
              <tr>
                <td><strong>Tanggal</strong></td>
                <td colspan="3">
                  <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </td>
              </tr>
              <tr>
                <td><strong>Shift</strong></td>
                <td>
                  <select name="shift" class="form-select" required>
                    <option value="1" <?= $shift_now == 1 ? 'selected' : '' ?>>Shift 1</option>
                    <option value="2" <?= $shift_now == 2 ? 'selected' : '' ?>>Shift 2</option>
                    <option value="3" <?= $shift_now == 3 ? 'selected' : '' ?>>Shift 3</option>
                  </select>
                </td>
                <td><strong>Pukul</strong></td>
                <td>
                  <input type="time" name="pukul" class="form-control" value="<?= date('H:i') ?>" required>
                </td>
              </tr>
              <tr>
                <td><strong>Nama Produk</strong></td>
                <td><input type="text" name="nama_produk" class="form-control" required></td>
                <td><strong>Kode Produksi</strong></td>
                <td><input type="text" name="kode_produksi" class="form-control" required></td>
              </tr>
              <tr>
                <td><strong>No. Program</strong></td>
                <td colspan="3"><input type="text" name="no_program" class="form-control" required></td>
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
                      <input type="checkbox" style="width:25px;height:25px;" name="<?= $key . '_' . $pos ?>" value="terdeteksi">
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
              <tr>
                <td><strong>Keterangan</strong></td>
                <td colspan="3"><textarea name="keterangan" class="form-control" rows="2"></textarea></td>
              </tr>
              <tr>
                <td><strong>Catatan</strong></td>
                <td colspan="3"><textarea name="catatan" class="form-control" rows="2"></textarea></td>
              </tr>
            </tbody>
          </table>

          <div class="app-form-actions">
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-save"></i> Simpan
            </button>
            <a href="<?= base_url('metal') ?>" class="btn btn-secondary">
              <i class="bx bx-x"></i> Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>