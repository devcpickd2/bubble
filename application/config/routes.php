<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'login/login';
//---------------------------------------------------------------------------------------------
$route['login'] = 'login/auth';
$route['home'] = 'home';
//---------------------------------------------------------------------------------------------
$route['access_control'] = 'Access_control';

$route['access_roles'] = 'Access_roles';
$route['access_roles/create'] = 'Access_roles/create';
$route['access_roles/store'] = 'Access_roles/store';
$route['access_roles/edit/(:num)'] = 'Access_roles/edit/$1';
$route['access_roles/update/(:num)'] = 'Access_roles/update/$1';
$route['access_roles/permissions/(:num)'] = 'Access_roles/permissions/$1';
$route['access_roles/save_permissions/(:num)'] = 'Access_roles/save_permissions/$1';
$route['access_roles/delete/(:num)'] = 'Access_roles/delete/$1';

$route['access_permissions'] = 'Access_permissions';
$route['access_permissions/create'] = 'Access_permissions/create';
$route['access_permissions/store'] = 'Access_permissions/store';
$route['access_permissions/edit/(:num)'] = 'Access_permissions/edit/$1';
$route['access_permissions/update/(:num)'] = 'Access_permissions/update/$1';
$route['access_permissions/delete/(:num)'] = 'Access_permissions/delete/$1';
//---------------------------------------------------------------------------------------------
$route['master_audit'] = 'master_audit/index';
$route['master_audit/tambah'] = 'master_audit/tambah';
$route['master_audit/edit/(:any)'] = 'master_audit/edit/$1';
$route['master_audit/nonaktifkan/(:any)'] = 'master_audit/nonaktifkan/$1';
//---------------------------------------------------------------------------------------------
$route['traceability'] = 'traceability/index';
$route['traceability/search'] = 'traceability/search';
//---------------------------------------------------------------------------------------------
$route['departemen'] = 'departemen';
$route['departemen/tambah'] = 'departemen/tambah'; 
$route['departemen/edit/(:any)'] = 'departemen/edit/$1';
//---------------------------------------------------------------------------------------------
$route['pegawai'] = 'pegawai';
$route['pegawai/tambah'] = 'pegawai/tambah';
$route['pegawai/edit/(:any)'] = 'pegawai/edit/$1';
$route['pegawai/edituser/(:any)'] = 'pegawai/edituser/$1';
$route['pegawai/editpass/(:any)'] = 'pegawai/editpass/$1';
//---------------------------------------------------------------------------------------------
$route['ver_crispy_bubble'] = 'Ver_crispy_bubble';
$route['ver_crispy_bubble/tambah'] = 'Ver_crispy_bubble/tambah';
$route['ver_crispy_bubble/edit/(:any)'] = 'Ver_crispy_bubble/edit/$1';
$route['ver_crispy_bubble_spv'] = 'Ver_crispy_bubble_spv';
$route['ver_crispy_bubble_spv/edit/(:any)'] = 'Ver_crispy_bubble_spv/edit/$1';
$route['ver_crispy_bubble_produksi'] = 'Ver_crispy_bubble_produksi';
$route['ver_crispy_bubble_produksi/paraf_produksi/(:any)'] = 'Ver_crispy_bubble_produksi/paraf_produksi/$1';
$route['ver_crispy_bubble/copy-to-audit/(:any)'] = 'ver_crispy_bubble/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['suhu_ruang'] = 'Suhu_ruang';
$route['suhu_ruang/tambah'] = 'Suhu_ruang/tambah';
$route['suhu_ruang/edit/(:any)'] = 'Suhu_ruang/edit/$1';
$route['suhu_ruang_spv'] = 'Suhu_ruang_spv';
$route['suhu_ruang_spv/edit/(:any)'] = 'Suhu_ruang_spv/edit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_sanitasi'] = 'Pem_sanitasi';
$route['pem_sanitasi/tambah'] = 'Pem_sanitasi/tambah';
$route['pem_sanitasi/edit/(:any)'] = 'Pem_sanitasi/edit/$1';
$route['pem_sanitasi_spv'] = 'Pem_sanitasi_spv';
$route['pem_sanitasi_spv/edit/(:any)'] = 'Pem_sanitasi_spv/edit/$1';
$route['pem_sanitasi_produksi'] = 'Pem_sanitasi_produksi';
$route['pem_sanitasi_produksi/paraf_produksi/(:any)'] = 'Pem_sanitasi_produksi/paraf_produksi/$1';
$route['pem_sanitasi/copy-to-audit/(:any)'] = 'pem_sanitasi/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_pengayakan'] = 'Pem_pengayakan';
$route['pem_pengayakan/tambah'] = 'Pem_pengayakan/tambah';
$route['pem_pengayakan/edit/(:any)'] = 'Pem_pengayakan/edit/$1';
$route['pem_pengayakan_spv'] = 'Pem_pengayakan_spv';
$route['pem_pengayakan_spv/edit/(:any)'] = 'Pem_pengayakan_spv/edit/$1';
$route['pem_pengayakan_produksi'] = 'Pem_pengayakan_produksi';
$route['pem_pengayakan_produksi/paraf_produksi/(:any)'] = 'Pem_pengayakan_produksi/paraf_produksi/$1';
$route['pem_pengayakan/copy-to-audit/(:any)'] = 'pem_pengayakan/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['kondisi_kerja'] = 'Kondisi_kerja';
$route['kondisi_kerja/tambah'] = 'Kondisi_kerja/tambah';
$route['kondisi_kerja/edit/(:any)'] = 'Kondisi_kerja/edit/$1';
$route['kondisi_kerja_spv'] = 'Kondisi_kerja_spv';
$route['kondisi_kerja_spv/edit/(:any)'] = 'Kondisi_kerja_spv/edit/$1';
$route['kondisi_kerja_produksi'] = 'Kondisi_kerja_produksi';
$route['kondisi_kerja_produksi/paraf_produksi/(:any)'] = 'Kondisi_kerja_produksi/paraf_produksi/$1';
$route['kondisi_kerja/copy-to-audit/(:any)'] = 'kondisi_kerja/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['peneraan_termo'] = 'Peneraan_termo';
$route['peneraan_termo/tambah'] = 'Peneraan_termo/tambah';
$route['peneraan_termo/edit/(:any)'] = 'Peneraan_termo/edit/$1';
$route['peneraan_termo_spv'] = 'Peneraan_termo_spv';
$route['peneraan_termo_spv/edit/(:any)'] = 'Peneraan_termo_spv/edit/$1';
$route['peneraan_termo/copy-to-audit/(:any)'] = 'peneraan_termo/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_timbangan/copy-to-audit/(:any)'] = 'pem_timbangan/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['ver_magnet/copy-to-audit/(:any)'] = 'ver_magnet/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_pengemasan'] = 'Pem_pengemasan';
$route['pem_pengemasan/tambah'] = 'Pem_pengemasan/tambah';
$route['pem_pengemasan/edit/(:any)'] = 'Pem_pengemasan/edit/$1';
$route['pem_pengemasan_spv'] = 'Pem_pengemasan_spv';
$route['pem_pengemasan_spv/edit/(:any)'] = 'Pem_pengemasan_spv/edit/$1';
$route['pem_pengemasan_produksi'] = 'Pem_pengemasan_produksi';
$route['pem_pengemasan_produksi/paraf_produksi/(:any)'] = 'Pem_pengemasan_produksi/paraf_produksi/$1';
$route['pem_pengemasan/copy-to-audit/(:any)'] = 'pem_pengemasan/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['mon_false_rejection'] = 'Mon_false_rejection';
$route['mon_false_rejection/tambah'] = 'Mon_false_rejection/tambah';
$route['mon_false_rejection/edit/(:any)'] = 'Mon_false_rejection/edit/$1';
$route['mon_false_rejection_spv'] = 'Mon_false_rejection_spv';
$route['mon_false_rejection_spv/edit/(:any)'] = 'Mon_false_rejection_spv/edit/$1';
$route['mon_false_rejection_produksi'] = 'Mon_false_rejection_produksi';
$route['mon_false_rejection_produksi/paraf_produksi/(:any)'] = 'Mon_false_rejection_produksi/paraf_produksi/$1';
$route['mon_false_rejection/copy-to-audit/(:any)'] = 'mon_false_rejection/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_barang'] = 'Pem_barang';
$route['pem_barang/tambah'] = 'Pem_barang/tambah';
$route['pem_barang/edit/(:any)'] = 'Pem_barang/edit/$1';
$route['pem_barang_spv'] = 'Pem_barang_spv';
$route['pem_barang_spv/edit/(:any)'] = 'Pem_barang_spv/edit/$1';
$route['pem_barang_produksi'] = 'Pem_barang_produksi';
$route['pem_barang_produksi/paraf_produksi/(:any)'] = 'Pem_barang_produksi/paraf_produksi/$1';
$route['pem_barang/copy-to-audit/(:any)'] = 'pem_barang/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['keb_produksi'] = 'Keb_produksi';
$route['keb_produksi/tambah'] = 'Keb_produksi/tambah';
$route['keb_produksi/edit/(:any)'] = 'Keb_produksi/edit/$1';
$route['keb_produksi_spv'] = 'Keb_produksi_spv';
$route['keb_produksi_spv/edit/(:any)'] = 'Keb_produksi_spv/edit/$1';
$route['keb_produksi_produksi'] = 'Keb_produksi_produksi';
$route['keb_produksi_produksi/paraf_produksi/(:any)'] = 'Keb_produksi_produksi/paraf_produksi/$1';
$route['keb_produksi/update'] = 'Keb_produksi/update';
$route['keb_produksi/copy-to-audit/(:any)'] = 'keb_produksi/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['data_release'] = 'Data_release';
$route['data_release/tambah'] = 'Data_release/tambah';
$route['data_release/edit/(:any)'] = 'Data_release/edit/$1';
$route['data_release_spv'] = 'Data_release_spv';
$route['data_release_spv/edit/(:any)'] = 'Data_release_spv/edit/$1';
$route['data_release_produksi'] = 'Data_release_produksi';
$route['data_release_produksi/paraf_produksi/(:any)'] = 'Data_release_produksi/paraf_produksi/$1';
$route['data_release/copy-to-audit/(:any)'] = 'data_release/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['tidak_produk'] = 'Tidak_produk';
$route['tidak_produk/tambah'] = 'Tidak_produk/tambah';
$route['tidak_produk/edit/(:any)'] = 'Tidak_produk/edit/$1';
$route['tidak_produk_spv'] = 'Tidak_produk_spv';
$route['tidak_produk_spv/edit/(:any)'] = 'Tidak_produk_spv/edit/$1';
$route['tidak_produk_produksi'] = 'Tidak_produk_produksi';
$route['tidak_produk_produksi/paraf_produksi/(:any)'] = 'Tidak_produk_produksi/paraf_produksi/$1';
$route['tidak_produk/copy-to-audit/(:any)'] = 'tidak_produk/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['kon_asing'] = 'Kon_asing';
$route['kon_asing/tambah'] = 'Kon_asing/tambah';
$route['kon_asing/edit/(:any)'] = 'Kon_asing/edit/$1';
$route['kon_asing_spv'] = 'Kon_asing_spv';
$route['kon_asing_spv/edit/(:any)'] = 'Kon_asing_spv/edit/$1';
$route['kon_asing_produksi'] = 'Kon_asing_produksi';
$route['kon_asing_produksi/paraf_produksi/(:any)'] = 'Kon_asing_produksi/paraf_produksi/$1';
$route['kon_asing/copy-to-audit/(:any)'] = 'kon_asing/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['pem_magnet'] = 'Pem_magnet';
$route['pem_magnet/tambah'] = 'Pem_magnet/tambah';
$route['pem_magnet/edit/(:any)'] = 'Pem_magnet/edit/$1';
$route['pem_magnet_spv'] = 'Pem_magnet_spv';
$route['pem_magnet_spv/edit/(:any)'] = 'Pem_magnet_spv/edit/$1';
$route['pem_magnet_produksi'] = 'Pem_magnet_produksi';
$route['pem_magnet_produksi/paraf_produksi/(:any)'] = 'Pem_magnet_produksi/paraf_produksi/$1';
$route['pem_magnet/copy-to-audit/(:any)'] = 'pem_magnet/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['metal'] = 'Metal';
$route['metal/tambah'] = 'Metal/tambah';
$route['metal/edit/(:any)'] = 'Metal/edit/$1';
$route['metal_spv'] = 'Metal_spv';
$route['metal_spv/edit/(:any)'] = 'Metal_spv/edit/$1';
$route['metal_produksi'] = 'Metal_produksi';
$route['metal/copy-to-audit/(:any)'] = 'metal/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['retain_sample_report'] = 'Retain_sample_report';
$route['retain_sample_report/tambah'] = 'Retain_sample_report/tambah';
$route['retain_sample_report/edit/(:any)'] = 'Retain_sample_report/edit/$1';
$route['retain_sample_report_spv'] = 'Retain_sample_report_spv';
$route['retain_sample_report_spv/edit/(:any)'] = 'Retain_sample_report_spv/edit/$1';
$route['retain_sample_report_produksi'] = 'Retain_sample_report_produksi';
$route['retain_sample_report/copy-to-audit/(:any)'] = 'retain_sample_report/copy_to_audit/$1';
//---------------------------------------------------------------------------------------------
$route['my_profile'] = 'profile/my_profile';
$route['setting'] = 'profile/setting';
$route['setting/submit'] = 'profile/submit_edit';
//---------------------------------------------------------------------------------------------
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['logout'] = 'login/logout';