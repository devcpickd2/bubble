<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH KEBERSIHAN RUANG PRODUKSI</h5>
                <div class="app-actions">
                    <a href="<?= base_url('keb_produksi') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">

                <form class="app-form" action="<?= base_url('keb_produksi/tambah') ?>" method="post">

                    <?php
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

                    $now = date('H:i');

                    if ($now >= "07:00" && $now <= "14:59") {
                        $shiftNow = "1";
                    } elseif ($now >= "15:00" && $now <= "22:59") {
                        $shiftNow = "2";
                    } else {
                        $shiftNow = "3";
                    }
                    ?>

                    <!-- INFORMASI PEMERIKSAAN -->
                    <div class="app-form-grid mb-4">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal"
                            class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select">
                                <option value="1" <?= $shiftNow == "1" ? "selected" : "" ?>>Shift 1</option>
                                <option value="2" <?= $shiftNow == "2" ? "selected" : "" ?>>Shift 2</option>
                                <option value="3" <?= $shiftNow == "3" ? "selected" : "" ?>>Shift 3</option>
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
                                    <?php foreach ($bagians as $b): ?>
                                        <tr>
                                            <td class="keb-bagian">
                                                <?= str_replace("_", " ", $b) ?>
                                            </td>

                                            <td class="text-center">
                                                <input type="checkbox"
                                                class="form-check-input keb-checkbox"
                                                name="data[<?= $area ?>][<?= $b ?>][bersih]"
                                                value="1">
                                            </td>

                                            <td>
                                                <select name="data[<?= $area ?>][<?= $b ?>][kotor]"
                                                    class="form-select keb-input">
                                                    <option value="">-- Pilih kondisi --</option>
                                                    <?php foreach ($kotorOptions as $key => $opt): ?>
                                                        <option value="<?= $key ?>"><?= $opt ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>

                                            <td>
                                                <input type="text"
                                                name="data[<?= $area ?>][<?= $b ?>][keterangan]"
                                                class="form-control keb-input"
                                                placeholder="Keterangan...">
                                            </td>

                                            <td>
                                                <input type="text"
                                                name="data[<?= $area ?>][<?= $b ?>][tindakan]"
                                                class="form-control keb-input"
                                                placeholder="Tindakan...">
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
                        <i class="bx bx-save"></i> Simpan
                    </button>

                    <a href="<?= base_url('keb_produksi') ?>" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
</div>
<script>
    $(document).on('change', '.keb-checkbox', function () {
        var row = $(this).closest('tr');
        var dropdown = row.find('select[name*="[kotor]"]');

        if ($(this).is(':checked')) {
            dropdown.prop('disabled', true).val('');
        } else {
            dropdown.prop('disabled', false);
        }
    });
</script>