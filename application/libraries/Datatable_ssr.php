<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Library Datatable_ssr
 *
 * Library ini digunakan untuk menangani proses DataTables
 * dengan metode Server Side Processing (SSR).
 *
 * Alur utama:
 *
 * DataTables Browser
 *      ↓
 * Controller
 *      ↓
 * $this->datatable_ssr->run()
 *      ↓
 * get_params()
 *      ↓
 * Model:
 *   - count_all()
 *   - count_filtered()
 *   - get_datatables()
 *      ↓
 * Formatter pada Model
 *      ↓
 * response()
 *      ↓
 * JSON kembali ke DataTables
 */
class Datatable_ssr
{
	protected $CI;

	/**
	 * Constructor
	 *
	 * Mengambil instance CodeIgniter agar library
	 * dapat mengakses fitur CI seperti:
	 *
	 * - input
	 * - output
	 * - session
	 * - config
	 * dan library/model lain yang sudah tersedia.
	 */
	public function __construct()
	{
		$this->CI =& get_instance();
	}

	/**
	 * Menjalankan seluruh proses Server Side DataTables.
	 *
	 * Parameter:
	 *
	 * $model
	 * = model yang menyediakan query DataTables.
	 *
	 * $formatter
	 * = method pada model yang bertugas mengubah
	 *   setiap hasil query menjadi format row DataTables.
	 *
	 * $options
	 * = parameter tambahan jika formatter membutuhkan
	 *   konfigurasi tertentu.
	 *
	 * Alur:
	 *
	 * 1. Ambil parameter dari DataTables
	 * 2. Hitung jumlah seluruh data
	 * 3. Hitung jumlah data setelah filter/search
	 * 4. Ambil data sesuai pagination
	 * 5. Format setiap row
	 * 6. Kirim response JSON ke DataTables
	 */
	public function run($model, $formatter = 'format_datatable_row', $options = [])
	{
		try {

			// Mengambil parameter yang dikirim DataTables,
			// seperti start, length, search, order, dan tanggal.
			$params = $this->get_params();

			// Menghitung jumlah seluruh data sebelum filter/search.
			// Digunakan oleh DataTables untuk recordsTotal.
			$total = $model->count_all();

			// Menghitung jumlah data setelah filter/search diterapkan.
			// Digunakan oleh DataTables untuk recordsFiltered.
			$filtered = $model->count_filtered(
				$params['tanggal'],
				$params['search']
			);

			// Mengambil data sesuai:
			// - filter tanggal
			// - search
			// - sorting
			// - start
			// - length
			//
			// Query sebenarnya tetap berada di Model,
			// sedangkan library hanya meneruskan parameter.
			$rows = $model->get_datatables(
				$params['tanggal'],
				$params['search'],
				$params['order_idx'],
				$params['order_dir'],
				$params['start'],
				$params['length']
			);

			// Menyiapkan array untuk hasil akhir yang akan
			// dikirimkan ke DataTables.
			$data = [];

			// Nomor urut dimulai dari posisi start.
			// Contoh:
			// start = 0  → row pertama nomor 1
			// start = 10 → row pertama nomor 11
			$no = $params['start'];

			// Memproses setiap data hasil query.
			foreach ($rows as $row) {

				// Menambah nomor urut untuk setiap row.
				$no++;

				// Memanggil formatter yang ditentukan dari Controller.
				//
				// Contoh:
				// 'format_datatable_row'
				// 'format_verifikasi_row'
				//
				// Formatter berada di Model dan bertugas
				// membentuk array kolom untuk DataTables.
				$data[] = $model->$formatter(
					$row,
					$no,
					$options
				);
			}

			// Mengirim seluruh hasil dalam format JSON
			// yang dapat dibaca oleh DataTables.
			return $this->response(
				$params['draw'],
				$total,
				$filtered,
				$data
			);

		} catch (Throwable $e) {

			// Jika terjadi error pada proses SSR,
			// error ditangani oleh method error().
			return $this->error($e);
		}
	}

	/**
	 * Mengambil parameter yang dikirim oleh DataTables.
	 *
	 * DataTables secara otomatis mengirim parameter seperti:
	 *
	 * start
	 * length
	 * search[value]
	 * order[0][column]
	 * order[0][dir]
	 *
	 * Selain parameter bawaan DataTables,
	 * aplikasi juga dapat mengirim parameter tambahan
	 * seperti "tanggal".
	 */
	private function get_params()
	{
		// Mengambil object search dari DataTables.
		// Biasanya berbentuk:
		// search[value]
		$search_data = $this->CI->input->post('search');

		// Mengambil informasi sorting dari DataTables.
		// Biasanya berbentuk:
		// order[0][column]
		// order[0][dir]
		$order = $this->CI->input->post('order');

		// Nilai default search adalah kosong.
		$search = '';

		// Memastikan parameter search memiliki format array
		// dan memiliki nilai "value".
		if (is_array($search_data) && isset($search_data['value'])) {
			$search = trim($search_data['value']);
		}

		// start menentukan posisi data yang diminta.
		//
		// Contoh:
		// start = 0  → mulai dari data pertama
		// start = 10 → mulai dari data ke-11
		$start = (int) $this->CI->input->post('start');

		// length menentukan jumlah data yang diminta.
		//
		// Contoh:
		// length = 10 → ambil maksimal 10 data.
		$length = (int) $this->CI->input->post('length');

		// Nilai default sorting.
		$order_idx = null;
		$order_dir = 'desc';

		// Memastikan DataTables mengirim informasi sorting.
		if (is_array($order) && isset($order[0])) {

			// Mengambil index kolom yang ingin di-sort.
			//
			// Contoh:
			// column = 1 berarti kolom index 1.
			if (isset($order[0]['column'])) {
				$order_idx = (int) $order[0]['column'];
			}

			// Mengambil arah sorting:
			// asc  = kecil → besar / A → Z
			// desc = besar → kecil / Z → A
			if (isset($order[0]['dir'])) {
				$dir = strtolower($order[0]['dir']);

				// Hanya menerima asc atau desc
				// untuk mencegah nilai sorting yang tidak valid.
				if (in_array($dir, ['asc', 'desc'])) {
					$order_dir = $dir;
				}
			}
		}

		// Mengembalikan seluruh parameter dalam satu array
		// agar mudah digunakan oleh method run().
		return [
			'draw' => (int) $this->CI->input->post('draw'),
			'start' => $start,
			'length' => $length,
			'search' => $search,

			// "tanggal" bukan parameter bawaan DataTables.
			// Parameter ini dikirim sendiri dari view untuk
			// kebutuhan filter tanggal.
			'tanggal' => $this->CI->input->post('tanggal'),

			// Informasi sorting yang akan diteruskan ke Model.
			'order_idx' => $order_idx,
			'order_dir' => $order_dir
		];
	}

	/**
	 * Membuat response JSON untuk DataTables.
	 *
	 * DataTables membutuhkan struktur:
	 *
	 * draw
	 * recordsTotal
	 * recordsFiltered
	 * data
	 *
	 * Method ini bertugas mengubah hasil query menjadi
	 * response yang sesuai dengan format DataTables.
	 */
	private function response($draw, $total, $filtered, $data)
	{
		return $this->CI->output
		->set_content_type('application/json')
		->set_output(
			json_encode(
				[
					// draw digunakan DataTables untuk
					// mencocokkan request dengan response.
					'draw' => (int) $draw,

					// Jumlah seluruh data sebelum filter.
					'recordsTotal' => (int) $total,

					// Jumlah data setelah filter/search.
					'recordsFiltered' => (int) $filtered,

					// Data yang benar-benar ditampilkan
					// pada halaman saat ini.
					'data' => $data
				],

				// Mengganti karakter UTF-8 yang tidak valid
				// agar json_encode tidak gagal.
				JSON_INVALID_UTF8_SUBSTITUTE
			)
		);
	}

	/**
	 * Menangani error yang terjadi selama proses SSR.
	 *
	 * Error:
	 * - dicatat ke log CodeIgniter
	 * - dikirim ke browser dalam format JSON
	 * - HTTP status diubah menjadi 500
	 *
	 * Dengan cara ini, error AJAX DataTables lebih mudah
	 * diketahui melalui Network → Response pada browser.
	 */
	private function error($e)
	{
		// Menyimpan detail error ke log CodeIgniter.
		log_message(
			'error',
			'Datatable SSR ERROR: ' .
			$e->getMessage() .
			' | Line: ' .
			$e->getLine() .
			' | File: ' .
			$e->getFile()
		);

		// Mengembalikan HTTP 500 dan response JSON
		// agar error dapat dibaca oleh AJAX/DataTables.
		return $this->CI->output
		->set_status_header(500)
		->set_content_type('application/json')
		->set_output(
			json_encode([
				// Pesan error PHP.
				'error' => $e->getMessage(),

				// Nomor baris tempat error terjadi.
				'line' => $e->getLine(),

				// File tempat error terjadi.
				'file' => $e->getFile()
			])
		);
	}
}