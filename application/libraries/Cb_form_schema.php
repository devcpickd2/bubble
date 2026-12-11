<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Satu-satunya tempat definisi isian form Crispy Bubble.
 * key = nama kolom di tabel ver_crispy_bubble (kecuali yang memakai 'columns').
 *
 *  step    : tahap proses tempat isian ditampilkan
 *  type    : text | number | combo | select | time | check
 *            number = input angka (atur 'step'), combo = ketik bebas + saran ('options'),
 *            select = dropdown pilihan tetap ('options')
 *  inc     : kelipatan angka untuk type number (mis. '0.1', '0.001')
 *  options : daftar pilihan untuk combo / select
 *  slots   : maksimal isian per batch (4 batch x slots = jumlah nilai di kolom)
 *  sep     : pemisah nilai di database
 *  empty   : pengganti nilai kosong di database
 *  columns : bila 1 batch = 1 kolom sendiri
 */
class Cb_form_schema
{
    const MAKS_BATCH    = 4;
    const MAKS_MATERIAL = 6;
    const MAKS_DIMENSI  = 3;   // mis. Panjang, Lebar, Tebal

    public function steps()
    {
        return array(
            'info'       => 'Informasi Umum',
            'persiapan'  => 'Identitas Batch',
            'material'   => 'Raw Material',
            'mixing'     => 'Mixing',
            'ekstrusi'   => 'Ekstrusi',
            'drying'     => 'Drying',
            'sensori'    => 'Sensori',
            'cooling'    => 'Cooling Down',
            'pengayakan' => 'Pengayakan',
            'packing'    => 'Packing',
            'catatan'    => 'Catatan & Simpan',
        );
    }

    /** Pilihan sensori raw material */
    public function sensori_options()
    {
        return array('OK', 'Tidak OK');
    }

    private function _p($step, $label, $type = 'text', $placeholder = '', $extra = array())
    {
        return array_merge(array(
            'step' => $step, 'label' => $label, 'type' => $type, 'placeholder' => $placeholder,
            'unit' => '', 'slots' => 1, 'sep' => ', ', 'empty' => '', 'columns' => null,
            'inc' => '', 'options' => array(),
        ), $extra);
    }

    public function params()
    {
        $jamMulai   = array('jam_mulai_proses_mixing', 'jam_mulai_proses_mixing_2', 'jam_mulai_proses_mixing_3', 'jam_mulai_proses_mixing_4');
        $jamSelesai = array();
        for ($i = 1; $i <= 4; $i++) {
            $jamSelesai[] = 'jam_selesai_proses_pengayakan_' . $i;
        }

        $p = array(
            'kode_produksi'           => $this->_p('persiapan', 'Kode Produksi', 'text', 'mis. PI 04 101 AA0'),
            'best_before'             => $this->_p('persiapan', 'Best Before', 'text', 'DD MM YYYY'),
            'jam_mulai'               => $this->_p('persiapan', 'Jam Mulai Mixing', 'time', '', array('columns' => $jamMulai)),

            'waktu_mixing_3_menit'    => $this->_p('mixing', 'Waktu Mixing', 'number', 'mis. 25', array('unit' => 'Menit', 'inc' => '1', 'sep' => ',', 'empty' => '-')),
            'hasil_mixing'            => $this->_p('mixing', 'Hasil Mixing OK', 'check', '', array('sep' => ',', 'empty' => '-')),

            'suhu_proses_ekstruksi'   => $this->_p('ekstrusi', 'Suhu Proses Ekstrusi', 'text', '4 zona, mis. 63 125 130 135', array('unit' => '°C')),
            'main_transducer'         => $this->_p('ekstrusi', 'Main Transducer', 'number', 'mis. 45', array('unit' => 'Hz', 'inc' => 'any')),
            'feeder_transducer'       => $this->_p('ekstrusi', 'Feeder Transducer', 'number', 'mis. 49', array('unit' => 'Hz', 'inc' => 'any')),
            'cutter_transducer'       => $this->_p('ekstrusi', 'Cutter Transducer', 'number', 'mis. 22', array('unit' => 'Hz', 'inc' => 'any')),
            'visual'                  => $this->_p('ekstrusi', 'Visual', 'combo', 'Pilih / ketik, mis. Bulat', array('options' => array('Bulat'))),
            'diameter_crispy_bubble'  => $this->_p('ekstrusi', 'Dimensi Produk', 'number', 'mis. 3.5', array('unit' => 'mm', 'slots' => 6, 'inc' => '0.1')),

            'speed_rotasi'            => $this->_p('drying', 'Speed Rotasi', 'number', 'mis. 20', array('unit' => 'Hz', 'inc' => '0.1')),
            'suhu_proses_60_70'       => $this->_p('drying', 'Suhu Proses Drying', 'number', 'mis. 92', array('unit' => '°C', 'inc' => '0.1')),
            'suhu_produk_50_60'       => $this->_p('drying', 'Suhu Produk Drying', 'number', 'mis. 60.5', array('unit' => '°C', 'inc' => '0.1')),
        );

        foreach (array('rasa' => 'Rasa OK', 'aroma' => 'Aroma OK', 'tekstur' => 'Tekstur OK', 'warna' => 'Warna OK') as $k => $label) {
            $p[$k] = $this->_p('sensori', $label, 'check', '', array('columns' => array($k . '_1', $k . '_2', $k . '_3', $k . '_4')));
        }

        return $p + array(
            'suhu_produk'              => $this->_p('cooling', 'Suhu Produk', 'number', 'mis. 49.5', array('unit' => '°C', 'slots' => 3, 'empty' => '-', 'inc' => '0.1')),
            'ukuran_ayakan'            => $this->_p('pengayakan', 'Ukuran Ayakan', 'number', 'mis. 5.000', array('inc' => '0.001')),
            'bulk_density'             => $this->_p('pengayakan', 'Bulk Density', 'number', 'mis. 0.140', array('slots' => 3, 'inc' => '0.001')),
            'kadar_air_produk_2'       => $this->_p('pengayakan', 'Kadar Air Produk', 'number', 'mis. 7.450', array('unit' => '%', 'inc' => '0.001')),
            'jam_selesai'              => $this->_p('pengayakan', 'Jam Selesai Pengayakan', 'time', '', array('columns' => $jamSelesai)),
            'berat_produk_per_kemasan' => $this->_p('packing', 'Berat per Kemasan', 'number', 'mis. 5', array('unit' => 'kg', 'slots' => 3, 'inc' => '0.1')),
            'kondisi_kemasan'          => $this->_p('packing', 'Kondisi Kemasan OK', 'check', '', array('slots' => 3, 'sep' => ',', 'empty' => '-')),
        );
    }

    /** Konfigurasi bawaan bila produk belum diatur */
    public function default_config()
    {
        return array(
            'jenis_default' => '', 'jumlah_batch' => self::MAKS_BATCH, 'umur_simpan_bulan' => '',
            'materials' => array(), 'params' => array(),
        );
    }

    /** Gabungkan konfigurasi tersimpan (JSON) dengan bawaan */
    public function config($json)
    {
        $c = json_decode((string) $json, true);
        $c = array_merge($this->default_config(), is_array($c) ? $c : array());

        $params = array();
        foreach ($this->params() as $key => $def) {
            $saved = isset($c['params'][$key]) ? $c['params'][$key] : array();
            $params[$key] = array_merge(array(
                'aktif' => 1, 'label' => $def['label'], 'unit' => $def['unit'],
                'placeholder' => $def['placeholder'], 'sampel' => $def['slots'], 'min' => '', 'max' => '',
            ), $saved);
        }
        $c['params'] = $params;

        // Dimensi yang diukur (disimpan di kolom diameter_crispy_bubble)
        if (empty($c['dimensi'])) {
            $d = $params['diameter_crispy_bubble'];
            $c['dimensi'] = array(array('nama' => 'Diameter', 'min' => $d['min'], 'max' => $d['max']));
        }
        return $c;
    }
}