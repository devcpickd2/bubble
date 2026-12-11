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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT KEBERSIHAN RUANG' : 'UPDATE KEBERSIHAN RUANG' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'keb_produksi/audit' : 'keb_produksi') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('keb_produksi/update') ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">
                    <?php
                    $areaData = json_decode($data->area_data, true) ?? [];

                    $areas = [
                        "Mixer" => ["Lantai", "Dinding", "Pintu_dan_Curtain", "Langit_-_langit", "Lampu_dan_Cover", "Mesin_Mixer", "Exhaust_fan"],
                        "Extruder" => ["Lantai", "Dinding", "Langit_-_langit", "Lampu_dan_Cover", "Mesin_Ekstruder", "Pisau_Ekstruder", "Mold_Plate"],
                        "Dryer" => ["Lantai", "Dinding", "Langit_-_langit", "Lampu_dan_Cover", "Mesin_Dryer", "Conveyor_dan_Cover_Dryer"],
                        "Cooler_dan_Sifter" => ["Lantai", "Dinding", "Langit_-_langit", "Lampu_dan_Cover", "Mesin_Sifter"],
                        "Packing" => ["Lantai", "Dinding", "Langit_-_langit", "Lampu_dan_Cover", "Conveyor_dan_Bucket_Elevator", "Mesin_Sealer"],
                    ];

                    $kotorOptions = [
                        "1" => "Berdebu",
                        "2" => "Basah",
                        "3" => "Pecah/retak",
                        "4" => "Sisa produk (terigu/produk)",
                        "5" => "Noda (tinta/karat)",
                        "6" => "Jamur / Bau busuk"
                    ];

                    $labelKondisi    = ['0' => 'Bersih'] + $kotorOptions;
                    $standar_kondisi = $standar_kondisi ?? null;
                    ?>

                    <!-- INFORMASI PEMERIKSAAN -->
                    <div class="app-form-grid mb-4">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal"
                            class="form-control" value="<?= $data->tanggal ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select">
                                <option value="1" <?= $data->shift == 1 ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $data->shift == 2 ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $data->shift == 3 ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                        </div>
                    </div>

                    <!-- TAB AREA -->
                    <ul class="nav nav-tabs keb-tabs" id="formTabs" role="tablist">
                        <?php $i = 1; foreach ($areas as $area => $bagians): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $i == 1 ? 'active' : '' ?>"
                                id="tab<?= $i ?>-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#tab<?= $i ?>"
                                type="button"
                                role="tab">
                                <?= $i ?>. <?= strtoupper(str_replace("_", " ", $area)) ?>
                            </button>
                        </li>
                        <?php $i++; endforeach; ?>
                    </ul>

                    <!-- ISI TAB -->
                    <div class="tab-content keb-tab-content">
                        <?php $i = 1; foreach ($areas as $area => $bagians): ?>
                        <div class="tab-pane fade <?= $i == 1 ? 'show active' : '' ?>"
                           id="tab<?= $i ?>" role="tabpanel">

                           <div class="keb-area-heading">
                            <div>
                                <h6><?= str_replace("_", " ", $area) ?></h6>
                                <small>Checklist kebersihan setiap bagian area</small>
                            </div>
                            <span class="keb-area-count">
                                <?= count($bagians) ?> Bagian
                            </span>
                        </div>

                        <div class="table-responsive keb-table-wrap">
                            <table class="table keb-table">
                                <thead>
                                    <tr>
                                        <th width="25%">Bagian</th>
                                        <th width="10%">Bersih</th>
                                        <th width="23%">Kondisi Kotor</th>
                                        <th width="21%">Keterangan</th>
                                        <th width="21%">Tindakan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($bagians as $b):
                                        $val = [
                                            "bersih"     => $areaData[$area][$b]['bersih'] ?? "",
                                            "kotor"      => $areaData[$area][$b]['kotor'] ?? "",
                                            "keterangan" => $areaData[$area][$b]['keterangan'] ?? "",
                                            "tindakan"   => $areaData[$area][$b]['tindakan'] ?? ""
                                        ];
                                        $pesan = '';
                                        if ($is_audit && $standar_kondisi !== null) {
                                            $sekarang = $val['bersih'] == "1" ? '0' : (string) $val['kotor'];

                                            if ($sekarang !== $standar_kondisi) {
                                                $dari = $labelKondisi[$sekarang] ?? 'Belum diisi';
                                                $ke   = $labelKondisi[$standar_kondisi] ?? $standar_kondisi;

                                                $val['bersih'] = $standar_kondisi === '0' ? '1' : '';
                                                $val['kotor']  = $standar_kondisi === '0' ? '' : $standar_kondisi;

                                                $pesan = 'Diubah dari ' . $dari . ' menjadi ' . $ke . ' sesuai standar Master Audit.';
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td class="keb-bagian">
                                                <?= str_replace("_", " ", $b) ?>
                                            </td>

                                            <td class="text-center">
                                                <input type="checkbox"
                                                class="form-check-input keb-checkbox"
                                                name="data[<?= $area ?>][<?= $b ?>][bersih]"
                                                value="1"
                                                <?= $val['bersih'] == "1" ? "checked" : "" ?>>
                                            </td>

                                            <td>
                                                <select name="data[<?= $area ?>][<?= $b ?>][kotor]"
                                                    class="form-select keb-input">
                                                    <option value="">-- Pilih kondisi --</option>
                                                    <?php foreach ($kotorOptions as $key => $opt): ?>
                                                        <option value="<?= $key ?>"
                                                            <?= $val['kotor'] == $key ? "selected" : "" ?>>
                                                            <?= $opt ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <?php if ($pesan !== ''): ?>
                                                    <div class="app-hint text-warning">
                                                        <i class="bx bx-info-circle"></i> <?= html_escape($pesan) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <input type="text" name="data[<?= $area ?>][<?= $b ?>][keterangan]" class="form-control keb-input" value="<?= htmlspecialchars($val['keterangan'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Keterangan...">
                                            </td>

                                            <td>
                                                <input type="text" name="data[<?= $area ?>][<?= $b ?>][tindakan]" class="form-control keb-input" value="<?= htmlspecialchars($val['tindakan'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Tindakan...">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php $i++; endforeach; ?>
                </div>

                <div class="app-form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Update
                    </button>
                    <a href="<?= base_url($is_audit ? 'keb_produksi/audit' : 'keb_produksi') ?>" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<script>
    $('.keb-checkbox').each(function () {
        $(this).trigger('change');
    });
</script>