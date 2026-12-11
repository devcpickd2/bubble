<?php
$materials = $config['materials'] ?: array(array('nama' => '', 'std_kg' => ''));
$contohDimensi = array('Panjang', 'Lebar', 'Tebal');
?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title"><?= $row ? 'EDIT' : 'TAMBAH' ?> PRODUK</h5>
                <div class="app-actions">
                    <a href="<?= base_url('master_produk_cb') ?>" class="btn btn-secondary btn-sm">
                       <i class="bx bx-arrow-back"></i> Kembali
                   </a>
               </div>
           </div>
           <div class="app-card-body">
            <?php if ($this->session->flashdata('error_msg')): ?>
                <div class="alert alert-danger flash-alert">
                    <i class="bx bx-error-circle"></i><?= html_escape($this->session->flashdata('error_msg')) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('master_produk_cb/simpan') ?>" class="app-form">
                <input type="hidden" name="id" value="<?= $row ? (int) $row->id : 0 ?>">

                <div class="app-form-grid">
                    <div class="app-form-group">
                        <label>Nama Produk *</label>
                        <input type="text" name="nama_produk" class="form-control" required maxlength="150"
                        placeholder="mis. Bubble Crumbs" value="<?= $row ? html_escape($row->nama_produk) : '' ?>">
                    </div>
                    <div class="app-form-group">
                        <label>Jenis Produk</label>
                        <input type="text" name="jenis_default" class="form-control" placeholder="mis. Bubble"
                        value="<?= html_escape($config['jenis_default']) ?>">
                        <span class="app-hint">Terisi otomatis di form.</span>
                    </div>
                    <div class="app-form-group">
                        <label>Jumlah batch per form</label>
                        <select name="jumlah_batch" class="form-select">
                            <?php for ($i = 1; $i <= Cb_form_schema::MAKS_BATCH; $i++): ?>
                                <option value="<?= $i ?>" <?= (int) $config['jumlah_batch'] === $i ? 'selected' : '' ?>><?= $i ?> batch</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="app-form-group">
                        <label>Umur simpan (bulan)</label>
                        <input type="number" name="umur_simpan_bulan" class="form-control" min="0"
                        placeholder="Kosongkan bila Best Before diisi manual" value="<?= html_escape($config['umur_simpan_bulan']) ?>">
                    </div>
                </div>

                <!-- RAW MATERIAL -->
                <div class="form-section">
                    <h6 class="form-section__title">Raw Material <small>(maksimal <?= Cb_form_schema::MAKS_MATERIAL ?>)</small></h6>
                    <div id="materialList">
                        <?php foreach ($materials as $i => $m): ?>
                            <div class="mat-row material-row">
                                <input type="text" class="form-control" name="material[<?= $i ?>][nama]"
                                placeholder="Nama material, mis. Water (28 Kg)" value="<?= html_escape($m['nama']) ?>">
                                <input type="text" class="form-control" name="material[<?= $i ?>][std_kg]"
                                placeholder="Standar kg" value="<?= html_escape($m['std_kg']) ?>">
                                <button type="button" class="btn btn-danger btn-sm hapus-material">Hapus</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" id="tambahMaterial">+ Tambah material</button>
                </div>

                <!-- DIMENSI -->
                <div class="form-section">
                    <h6 class="form-section__title">Dimensi yang diukur di Ekstrusi <small>(maksimal <?= Cb_form_schema::MAKS_DIMENSI ?>)</small></h6>
                    <div class="ma-note">
                        <i class="bx bx-info-circle"></i>
                        <span>Contoh: Diameter saja, atau Panjang, Lebar, Tebal. Jumlah sampel dan satuan diatur pada baris "Dimensi Produk" di tabel parameter.</span>
                    </div>
                    <?php for ($i = 0; $i < Cb_form_schema::MAKS_DIMENSI; $i++):
                        $d = isset($config['dimensi'][$i]) ? $config['dimensi'][$i] : array('nama' => '', 'min' => '', 'max' => ''); ?>
                        <div class="dim-row">
                            <input type="text" class="form-control" name="dimensi[<?= $i ?>][nama]"
                            placeholder="Nama dimensi <?= $i + 1 ?>, mis. <?= $contohDimensi[$i % 3] ?>" value="<?= html_escape($d['nama']) ?>">
                            <input type="text" inputmode="decimal" class="form-control" name="dimensi[<?= $i ?>][min]"
                            placeholder="Min" value="<?= html_escape($d['min']) ?>">
                            <input type="text" inputmode="decimal" class="form-control" name="dimensi[<?= $i ?>][max]"
                            placeholder="Maks" value="<?= html_escape($d['max']) ?>">
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- PARAMETER -->
                <div class="form-section">
                    <h6 class="form-section__title">Parameter yang diisi untuk produk ini</h6>
                    <div class="ma-note">
                        <i class="bx bx-info-circle"></i>
                        <span>Hilangkan centang bila parameter tidak dipakai. Min/Maks boleh kosong; bila diisi, nilai di luar rentang ditandai merah.</span>
                    </div>
                    <div class="table-responsive">
                        <table class="app-table tbl-param">
                            <colgroup>
                                <col style="width:80px"><col style="width:130px"><col><col style="width:90px">
                                <col style="width:200px"><col style="width:110px"><col style="width:100px"><col style="width:100px">
                            </colgroup>
                            <thead>
                                <tr><th>Dipakai</th><th>Tahap</th><th>Label</th><th>Satuan</th><th>Contoh isian</th><th>Sampel/batch</th><th>Min</th><th>Maks</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($params as $key => $def): $c = $config['params'][$key]; $n = 'params[' . $key . ']'; ?>
                                    <tr class="<?= $c['aktif'] ? '' : 'is-inactive' ?>">
                                        <td class="text-center"><input type="checkbox" class="form-check-input keb-checkbox" name="<?= $n ?>[aktif]" value="1" <?= $c['aktif'] ? 'checked' : '' ?>></td>
                                        <td class="fw-bold"><?= $steps[$def['step']] ?></td>
                                        <td><input type="text" class="form-control" name="<?= $n ?>[label]" value="<?= html_escape($c['label']) ?>"></td>
                                        <td><input type="text" class="form-control" name="<?= $n ?>[unit]" value="<?= html_escape($c['unit']) ?>"></td>
                                        <td><input type="text" class="form-control" name="<?= $n ?>[placeholder]" value="<?= html_escape($c['placeholder']) ?>"></td>
                                        <td class="text-center">
                                            <?php if ($def['slots'] > 1): ?>
                                                <input type="number" class="form-control" name="<?= $n ?>[sampel]" min="1" max="<?= $def['slots'] ?>" value="<?= (int) $c['sampel'] ?>">
                                            <?php else: ?>1<?php endif; ?>
                                        </td>
                                        <?php
                                            // Min/Maks tampil untuk parameter angka (desimal/number) atau bersatuan suhu, Hz, kg.
                                            // Diameter dikecualikan karena rentangnya diatur di bagian Dimensi.
                                        $unit = trim((string) $def['unit']);
                                        $bisaRentang = $key !== 'diameter_crispy_bubble' && (
                                            in_array($def['type'], array('decimal', 'number'), true)
                                            || in_array($unit, array('Hz', 'kg', '°C', 'ºC', '℃', 'C'), true)
                                            || stripos($key, 'suhu') !== false
                                        );
                                        foreach (array('min', 'max') as $batas): ?>
                                            <td class="text-center">
                                                <?php if ($bisaRentang): ?>
                                                    <input type="text" inputmode="decimal" class="form-control" name="<?= $n ?>[<?= $batas ?>]" value="<?= html_escape($c[$batas]) ?>">
                                                <?php else: ?>-<?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="app-form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('master_produk_cb') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const list = document.getElementById('materialList');
        const btnTambah = document.getElementById('tambahMaterial');
        if (!list || !btnTambah) return;

        const MAKS = <?= (int) Cb_form_schema::MAKS_MATERIAL ?>;

    // index berikutnya = index terbesar yang ada + 1 (aman setelah hapus baris)
        function nextIndex() {
            let max = -1;
            list.querySelectorAll('input[name^="material["]').forEach(el => {
                const m = el.name.match(/^material\[(\d+)\]/);
                if (m) max = Math.max(max, parseInt(m[1], 10));
            });
            return max + 1;
        }

        btnTambah.addEventListener('click', function () {
            if (list.querySelectorAll('.material-row').length >= MAKS) {
                alert('Maksimal ' + MAKS + ' material');
                return;
            }
            const idx = nextIndex();
            const row = list.querySelector('.material-row').cloneNode(true);
            row.querySelectorAll('input').forEach(el => {
                el.name = el.name.replace(/^material\[\d+\]/, 'material[' + idx + ']');
                el.value = '';
            });
            list.appendChild(row);
            row.querySelector('input').focus();
        });

        list.addEventListener('click', function (e) {
            const btn = e.target.closest('.hapus-material');
            if (!btn) return;
            const row = btn.closest('.material-row');
            if (list.querySelectorAll('.material-row').length > 1) row.remove();
            else row.querySelectorAll('input').forEach(el => el.value = '');
        });

    // baris parameter nonaktif jadi pudar saat checkbox dicabut
        document.querySelectorAll('.app-table input[type=checkbox]').forEach(cb => {
            cb.addEventListener('change', () => cb.closest('tr').classList.toggle('is-inactive', !cb.checked));
        });
    });
</script>