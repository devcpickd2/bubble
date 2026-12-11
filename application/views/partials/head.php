<?php
// --- Deteksi menu aktif ---
$current_url = $this->uri->segment(1); 

// helper kecil buat ngecek aktif
if (!function_exists('is_active')) {
  function is_active($current, $targets) {
    if (!is_array($targets)) $targets = [$targets];
    return in_array($current, $targets) ? 'active' : '';
  }
}

// --- Menu Form QC, dipisah per bagian ---
// Format item: [segmen URL, label menu]. Ubah / pindahkan item di sini saja.
// 'perm' = permission yang dibutuhkan untuk melihat grup menu.
$qc_menu = [
  [
    'label' => 'KEBERSIHAN',
    'icon'  => 'bx-brush-alt',
    'perm'  => 'can access cleaning form',
    'items' => [
      ['pem_sanitasi',  'Pemeriksaan Sanitasi'],
      ['keb_produksi',  'Kebersihan Ruang Produksi'],
      ['kondisi_kerja', 'Kondisi Kerja Selama Produksi'],
    ],
  ],
  [
    'label' => 'PRODUKSI',
    'icon'  => 'bx-cog',
    'perm'  => 'can access production form',
    'items' => [
      ['peneraan_termo',      'Peneraan Thermometer'],
      ['pem_timbangan',       'Pemeriksaan Timbangan'],
      ['pem_pengayakan',      'Pemeriksaan Pengayakan'],
      ['ver_magnet',          'Verifikasi Magnet Trap'],
      ['pem_magnet',          'Pemeriksaan Kekuatan Magnet Trap'],
      ['ver_crispy_bubble',   'Verifikasi Proses Produksi'],
      ['tidak_produk',        'Ketidaksesuaian Produk'],
      ['retain_sample_report','Retain Sample Report'],
    ],
  ],
  [
    'label' => 'PACKING',
    'icon'  => 'bx-package',
    'perm'  => 'can access packing form',
    'items' => [
      // ['pem_pengemasan', 'Pemeriksaan Pengemasan'], // dinonaktifkan
      ['metal',               'Pemeriksaan Metal Detector'],
      ['mon_false_rejection', 'Monitoring False Rejection'],
      ['kon_asing',           'Kontaminasi Benda Asing'],
      ['data_release',        'Data Release Packing'],
      ['pem_barang',          'Pemusnahan Barang / Produk'],
    ],
  ],
];

// Tampilkan header "FORM" hanya jika user punya akses ke minimal satu grup
$show_form_header = false;
foreach ($qc_menu as $g) {
  if (can_access($g['perm'])) { $show_form_header = true; break; }
}

// data user untuk topbar
$username   = $this->session->userdata('username');
$nama = $this->session->userdata('nama');
$type_map   = [
  '0' => 'Admin', '1' => 'Manager', '2' => 'Supervisor QC', '3' => 'Foreman/Forelady QC',
  '4' => 'Enginer', '5' => 'QC Inspector', '6' => 'Auditor', '7' => 'Foreman/Forelady Produksi', '9' => 'Superadmin',
];
$type_key   = (string) $this->session->userdata('tipe_user');
$type_label = isset($type_map[$type_key]) ? $type_map[$type_key] : 'User';

// identitas aplikasi
$app_name    = 'Paperless Bubble Crumb';
$app_version = '1.1'; 
?>
<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
data-assets-path="<?= base_url() ?>assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title><?= htmlspecialchars($app_name) ?></title>
  <meta name="description" content="" />
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/bubble-crumb.svg') ?>" />
  <link rel="alternate icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>" />
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet" />
  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/boxicons.css" />
  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/css/demo.css" />
  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/apex-charts/apex-charts.css" />
  <!-- CSS aplikasi (satu file; dimuat terakhir agar menimpa template) -->
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css'); ?>?v=<?= filemtime(FCPATH . 'assets/css/style.css'); ?>">
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/traceability.css'); ?>?v=<?= filemtime(FCPATH . 'assets/css/traceability.css'); ?>">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <!-- Helpers -->
  <script src="<?= base_url() ?>assets/vendor/js/helpers.js"></script>
  <script src="<?= base_url() ?>assets/js/config.js"></script>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="<?= base_url('home'); ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
              <img src="<?= base_url('assets/img/bubble-crumb.svg') ?>" alt="Bubble Crumb" width="40" height="40" style="display:block;">
            </span>
            <span class="app-brand-text demo menu-text ms-2">
              <span class="brand-name"><?= htmlspecialchars($app_name) ?></span>
              <span class="brand-ver">v <?= htmlspecialchars($app_version) ?></span>
            </span>
          </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
          </a>
        </div>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1">

          <!-- Dashboard -->
          <li class="menu-item <?= is_active($current_url, 'home') ?>">
            <a href="<?= base_url('home'); ?>" class="menu-link">
              <i class="menu-icon tf-icons bx bx-home-circle"></i>
              <div data-i18n="Analytics">Dashboard</div>
            </a>
          </li>

          <!-- Master Data -->
          <?php if (can_access('can access master data')): ?>
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Master Data</span></li>
            <?php
            $master_group = ['pegawai', 'departemen', 'data_form', 'master_audit', 'master_produk_cb'];
            $is_master_open = in_array($current_url, $master_group) ? 'active open' : '';
            ?>
            <li class="menu-item <?= $is_master_open ?>">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Form Elements">Master Data</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item <?= is_active($current_url, 'pegawai') ?>">
                  <a href="<?= base_url('pegawai') ?>" class="menu-link">
                    <div data-i18n="Basic Inputs">Pegawai</div>
                  </a>
                </li>
                <li class="menu-item <?= is_active($current_url, 'departemen') ?>">
                  <a href="<?= base_url('departemen') ?>" class="menu-link">
                    <div data-i18n="Basic Inputs">Departemen</div>
                  </a>
                </li>
                <li class="menu-item <?= is_active($current_url, 'data_form') ?>">
                  <a href="<?= base_url('data_form') ?>" class="menu-link">
                    <div data-i18n="Basic Inputs">Form</div>
                  </a>
                </li>
                <li class="menu-item <?= is_active($current_url, 'master_produk_cb') ?>">
                  <a href="<?= base_url('master_produk_cb') ?>" class="menu-link">
                    <div data-i18n="Basic Inputs">Produk</div>
                  </a>
                </li>
                <?php if (can_access('can access audit page')): ?>
                  <li class="menu-item <?= is_active($current_url, 'master_audit') ?>">
                    <a href="<?= base_url('master_audit') ?>" class="menu-link">
                      <div data-i18n="Basic Inputs">Standar Audit</div>
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </li>
          <?php endif ?>

          <!-- Access Control (khusus Superadmin) -->
          <?php if ((int) $this->session->userdata('tipe_user') === 9): ?>
          <li class="menu-header small text-uppercase"><span class="menu-header-text">Access Control</span></li>
          <?php
          $ac_group = ['access_control', 'access_roles', 'access_permissions'];
          $is_ac_open = in_array($current_url, $ac_group) ? 'active open' : '';
          ?>
          <li class="menu-item <?= $is_ac_open ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
              <div>Access Control</div>
            </a>
            <ul class="menu-sub">
              <li class="menu-item <?= is_active($current_url, ['access_roles', 'access_control']) ?>">
                <a href="<?= base_url('access_roles') ?>" class="menu-link">
                  <div>Role</div>
                </a>
              </li>
              <li class="menu-item <?= is_active($current_url, 'access_permissions') ?>">
                <a href="<?= base_url('access_permissions') ?>" class="menu-link">
                  <div>Permission</div>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?>

        <!-- Data Tonase -->
        <?php if (can_access('can access tonnage')): ?>
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Data Tonase</span>
          </li>
          <li class="menu-item <?= is_active($current_url, 'tonase') ?>">
            <a href="<?= base_url('tonase') ?>" class="menu-link">
              <i class="menu-icon tf-icons bx bx-chart"></i>
              <div>Tonase</div>
            </a>
          </li>
        <?php endif; ?>

        <!-- Traceability -->
        <?php if (can_access('can access traceability')): ?>
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Traceability</span>
          </li>
          <li class="menu-item <?= is_active($current_url, 'traceability') ?>">
            <a href="<?= base_url('traceability') ?>" class="menu-link">
              <i class="menu-icon tf-icons bx bx-git-branch"></i>
              <div>Traceability</div>
            </a>
          </li>
        <?php endif; ?>

        <!-- QC Menu: dipisah per bagian (Kebersihan, Produksi, Packing) -->
        <?php if ($show_form_header): ?>
          <li class="menu-header small text-uppercase"><span class="menu-header-text">FORM</span></li>
        <?php endif; ?>
        <?php foreach ($qc_menu as $group):
          if (!can_access($group['perm'])) continue;
          $group_slugs = array_map(function ($it) { return $it[0]; }, $group['items']);
          $group_open  = in_array($current_url, $group_slugs) ? 'active open' : '';
          ?>
          <li class="menu-item <?= $group_open ?>">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx <?= $group['icon'] ?>"></i>
              <div data-i18n="<?= $group['label'] ?>"><?= $group['label'] ?></div>
            </a>
            <ul class="menu-sub">
              <?php foreach ($group['items'] as $item): ?>
                <li class="menu-item <?= is_active($current_url, $item[0]) ?>">
                  <a href="<?= base_url($item[0]) ?>" class="menu-link">
                    <div data-i18n="Basic Inputs"><?= $item[1] ?></div>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>
    <!-- / Menu -->
    <!-- Layout container -->
    <div class="layout-page">
      <!-- Navbar -->
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
          </a>
        </div>
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <!-- Kiri: perusahaan, tipe user, jam -->
          <div class="tb-left">
            <span class="tb-company">PT Charoen Pokphand Indonesia Tbk</span>
            <span class="tb-sep"></span>
            <span class="tb-chip"><?= htmlspecialchars($type_label) ?></span>
            <span class="tb-clock">
              <i class="bx bx-time-five"></i>
              <span class="tb-date" id="tbDate"></span>
              <strong id="tbTime"></strong>
            </span>
          </div>
          <!-- Kanan: sambutan + dropdown profile -->
          <ul class="navbar-nav flex-row align-items-center tb-right">
            <li class="tb-welcome">
              <small>Hai,</small>
              <span><?= htmlspecialchars($nama) ?></span>
            </li>
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
              <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                <div class="avatar avatar-online">
                  <img src="<?= base_url() ?>assets/img/avatars/user.png" alt class="w-px-40 h-auto rounded-circle" />
                </div>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href="#">
                    <div class="d-flex">
                      <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                          <img src="<?= base_url() ?>assets/img/avatars/user.png" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                          <span class="fw-semibold d-block"><?= htmlspecialchars($nama) ?></span>
                        </div>
                      </div>
                    </div>
                  </a>
                </li>
                <li><div class="dropdown-divider"></div></li>
                <li>
                  <a class="dropdown-item" href="<?= base_url('my_profile'); ?>">
                    <i class="bx bx-user"></i><span class="align-middle">My Profile</span>
                  </a>
                </li>
                <li><div class="dropdown-divider"></div></li>
                <li>
                  <a class="dropdown-item" href="<?= base_url('logout') ?>">
                    <i class="bx bx-power-off me-2"></i><span class="align-middle">Log Out</span>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <!-- / Navbar -->
      <script>
        (function () {
          var tz = 'Asia/Jakarta';
          function tick() {
            var now = new Date();
            document.getElementById('tbDate').textContent =
            now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric', timeZone: tz });
            document.getElementById('tbTime').textContent =
            now.toLocaleTimeString('id-ID', { hour12: false, timeZone: tz }).replace(/\./g, ':') + ' WIB';
          }
          tick();
          setInterval(tick, 1000);
        })();
      </script>

      <!-- Core JS -->
      <!-- build:js assets/vendor/js/core.js -->
      <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.js"></script>
      <script src="<?= base_url() ?>assets/vendor/libs/popper/popper.js"></script>
      <script src="<?= base_url() ?>assets/vendor/js/bootstrap.js"></script>
      <script src="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
      <script>
        AOS.init();
      </script>
      <script src="<?= base_url() ?>assets/vendor/js/menu.js"></script>
      <!-- endbuild -->
      <!-- Vendors JS -->
      <script src="<?= base_url() ?>assets/vendor/libs/apex-charts/apexcharts.js"></script>
      <!-- Main JS -->
      <script src="<?= base_url() ?>assets/js/main.js"></script>
      <script src="<?= base_url('assets/js/cb-select.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/cb-select.js') ?>"></script>
      <!-- Page JS -->
      <script src="<?= base_url() ?>assets/js/dashboards-analytics.js"></script>
      <!-- Place this tag in your head or just before your close body tag. -->
      <script async defer src="https://buttons.github.io/buttons.js"></script>
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>