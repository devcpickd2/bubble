<?php
defined('BASEPATH') or exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Mpdf\Mpdf;
class Ver_crispy_bubble_spv extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ver_crispy_bubble_model');
        $this->load->library('form_validation');
        $this->load->model('login_model');
        if (!$this->login_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $data = array(
            'ver_crispy_bubble' => $this->ver_crispy_bubble_model->get_all(),
            'active_nav' => 'ver_crispy_bubble',
        );

        $this->load->view('partials/head', $data);
        $this->load->view('supervisor/ver_crispy_bubble_spv');
        $this->load->view('partials/footer');
    }


    public function edit($uuid)
    {
        $data['data'] = $this->ver_crispy_bubble_model->get_by_uuid($uuid);

        $this->load->view('partials/head', $data);
        $this->load->view('supervisor/ver_crispy_bubble_spv-edit', $data);
        $this->load->view('partials/footer');
    }

    public function update()
    {
        // Cek apakah form sudah disubmit dengan metode POST
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Ambil data dari form yang disubmit
            $uuid = $this->input->post('uuid');
            $existing_data = $this->ver_crispy_bubble_model->get_by_uuid($uuid);

            // Siapkan data untuk diupdate berdasarkan input dari form
            $data = array(
                'supervisor' => $this->input->post('supervisor'),
                'paraf_supervisor' => $this->input->post('paraf_supervisor'),
                'modified_at' => date('Y-m-d H:i:s') // Update timestamp
            );

            // Isi QR Code dengan supervisor dan modified_at
            $supervisor = $data['supervisor'];
            $modified_at = $data['modified_at'];
            $qrContent = "Diverifikasi secara digital oleh Supervisor $supervisor di tanggal $modified_at";

            // Generate QR Code menggunakan Endroid
            $qrCode = QrCode::create($qrContent) // Data QR Code diisi sesuai kebutuhan
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->setSize(300)
                ->setMargin(10);

            // Tentukan path untuk menyimpan QR Code
            $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

            // Gunakan PngWriter untuk menulis QR Code ke file
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $result->saveToFile($qrPath);

            // Tambahkan path QR Code ke data yang akan diupdate
            $data['qrcode'] = 'uploads/qrcode/' . $uuid . '.png';

            // Proses update ke model
            $update = $this->ver_crispy_bubble_model->update($uuid, $data);

            // Cek apakah update berhasil
            if ($update) {
                $this->session->set_flashdata('success_msg', 'Verifikasi Data Proses Produksi Berhasil');
                redirect('ver_crispy_bubble_spv');
            } else {
                $this->session->set_flashdata('error_msg', 'Gagal Verifikasi');
                redirect('ver_crispy_bubble_spv/edit/' . $uuid);
            }
        }

        // Siapkan data untuk ditampilkan di form edit
        $data = array(
            'ver_crispy_bubble' => $this->ver_crispy_bubble_model->get_all(),
            'active_nav' => 'ver_crispy_bubble',
        );

        // Load view untuk form edit
        $this->load->view('partials/head', $data);
        $this->load->view('supervisor/ver_crispy_bubble_spv-edit', $data);
        $this->load->view('partials/footer');
    }



    public function hapus($uuid)
    {
        $delete = $this->ver_crispy_bubble_model->delete($uuid);
        if ($delete) {
            $this->session->set_flashdata('success_msg', 'Data ver_crispy_bubble berhasil dihapus');
        } else {
            $this->session->set_flashdata('error_msg', 'Gagal menghapus data ver_crispy_bubble');
        }
        redirect('ver_crispy_bubble_spv');
    }


    public function print_multiple_excel()
    {

        function getColumnLetter($index)
        {
            $letters = '';
            while ($index > 0) {
                $index--;
                $letters = chr(65 + ($index % 26)) . $letters;
                $index = floor($index / 26);
            }
            return $letters;
        }
        function getColumnLetter_2($index)
        {
            $letters = '';
            while ($index > 0) {
                $index--;
                $letters = chr(65 + ($index % 26)) . $letters;
                $index = floor($index / 26);
            }
            return $letters;
        }

        function writeDataWithOffset($sheet, $startingRow, $startingColumn, $data)
        {
            $values = explode(',', $data); // Split data by commas
            $currentColumn = ord($startingColumn); // Convert starting column to ASCII code
            $currentRow = $startingRow; // Start in the specified row

            // Update the max column to 'M' (ASCII code of 'M' is 77)
            $maxColumn = ord('M');

            foreach ($values as $index => $value) {
                // If the current column goes beyond 'M', move to the next row
                if ($currentColumn > $maxColumn) {
                    $currentColumn = ord('A'); // Reset to column 'A'
                    $currentRow++; // Move to the next row
                }

                // Set the cell value in the appropriate column and row
                $sheet->setCellValue(chr($currentColumn) . $currentRow, trim($value));

                // Move to the next column
                $currentColumn++;
            }
        }

        // Get the selected UUIDs from the query string (GET request)
        $selected_uuids = $this->input->get('uuids');
        $selected_uuids = explode(',', $selected_uuids);

        // Path to your Excel template
        $filePath = FCPATH . 'assets/excel/FM QB 15 unregistered Verifikasi Proses Produksi (Crispy Bubble).xlsx';
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();

        // Set company name
        $sheet->setCellValue('A1', 'PT Charoen Pokphand Indonesia');

        // Initialize variables
        $dateSet = false;
        $productSet = false;
        $shiftArray = [];
        $catatanString = '';
        $allData = [];
        $startingRow = 9;


        // Process selected UUIDs
        if (!empty($selected_uuids)) {
            foreach ($selected_uuids as $uuid) {
                $data = $this->ver_crispy_bubble_model->get_by_uuid($uuid);
                if (!empty($data)) {
                    $allData[] = $data;
                }
            }

            // Sort data by 'created_at'
            usort($allData, function ($a, $b) {
                return strtotime($a->created_at) - strtotime($b->created_at);
            });

            // Loop through sorted data and write to the Excel sheet
            foreach ($allData as $data) {
                // Set date and product
                if (!$dateSet || !empty($data->date)) {
                    $sheet->setCellValue('A7', 'Hari / Tanggal : ' . ($data->date ?? ''));
                    $dateSet = true;
                }

                if (!$productSet || !empty($data->nama_produk)) {
                    $sheet->setCellValue('E7', 'Nama Produk : ' . ($data->nama_produk ?? ''));
                    $productSet = true;
                }

                // Set unique shift values
                if (!empty($data->shift) && !in_array($data->shift, $shiftArray)) {
                    $shiftArray[] = $data->shift;
                }

                // Write main data vertically starting at the current row
                $items = explode(',', $data->jenis_produk ?? '');
                $sheet->setCellValue('B' . $startingRow, trim($items[0] ?? ''));
                $sheet->setCellValue('H' . $startingRow, trim($items[1] ?? ''));

                // Explicitly set kode_produksi and split if there are multiple values
                if (!empty($data->kode_produksi)) {
                    $kode_produksi_values = explode(',', $data->kode_produksi);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai kode produksi
                    foreach ($kode_produksi_values as $index => $value) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 1), trim($value));
                        }
                    }
                }
                // Explicitly set best_before and split if there are multiple values
                if (!empty($data->best_before)) {
                    $best_before_values = explode(',', $data->best_before);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai best_before
                    foreach ($best_before_values as $index => $value) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 2), trim($value));
                        }
                    }
                }

                // Other sheet data
                $sheet->setCellValue('B' . ($startingRow + 3), $data->jam_mulai_proses_mixing ?? '');
                $sheet->setCellValue('E' . ($startingRow + 3), $data->jam_mulai_proses_mixing_2 ?? '');
                $sheet->setCellValue('H' . ($startingRow + 3), $data->jam_mulai_proses_mixing_3 ?? '');
                $sheet->setCellValue('K' . ($startingRow + 3), $data->jam_mulai_proses_mixing_4 ?? '');

                writeDataWithOffset($sheet, $startingRow + 6, 'A', $data->raw_material ?? ''); // Raw material in A15 to M15

                // Mixing 3 Menit Data
                // Mixing 3 Menit Data
                if (!empty($data->waktu_mixing_3_menit)) {
                    $mixing3Menit = explode(',', $data->waktu_mixing_3_menit);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai mixing 3 menit
                    foreach ($mixing3Menit as $index => $item) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 12), trim($item));
                        }
                    }
                }

                // Hasil Mixing Data
                if (!empty($data->hasil_mixing)) {
                    $hasilMixing = explode(',', $data->hasil_mixing);

                    // Kolom-kolom yang akan diisi
                    $columns = ['B', 'E', 'H', 'K'];

                    // Iterasi melalui nilai-nilai hasil mixing
                    foreach ($hasilMixing as $index => $item) {
                        if (isset($columns[$index])) {
                            $sheet->setCellValue($columns[$index] . ($startingRow + 13), trim($item));
                        }
                    }
                }

                // List of variables and their corresponding row offsets
                $variables = [
                    'suhu_proses_ekstruksi' => $startingRow + 15,
                    'main_transducer' => $startingRow + 16,
                    'feeder_transducer' => $startingRow + 17,
                    'cutter_transducer' => $startingRow + 18,
                    'visual' => $startingRow + 19,
                    // 'diameter_crispy_bubble' => $startingRow + 20, // Tetap pakai getColumnLetter_2
                    'speed_rotasi' => $startingRow + 23,
                    'suhu_proses_60_70' => $startingRow + 24,
                    'suhu_produk_50_60' => $startingRow + 25,
                    'kadar_air_produk' => $startingRow + 26,
                    'suhu_produk' => $startingRow + 33, // Tetap pakai getColumnLetter_2

                    'ukuran_ayakan' => $startingRow + 35,
                    'bulk_density' => $startingRow + 36, // Tetap pakai getColumnLetter_2
                    'kadar_air_produk_2' => $startingRow + 37,
                    'berat_produk_per_kemasan' => $startingRow + 43, // Tetap pakai getColumnLetter_2
                    'kondisi_kemasan' => $startingRow + 44, // Tetap pakai getColumnLetter_2
                ];

                // Kolom khusus untuk sebagian besar variabel
                $columns = ['B', 'E', 'H', 'K'];

                // Variabel yang harus tetap menggunakan getColumnLetter_2
                $excludedVariables = ['diameter_crispy_bubble', 'suhu_produk', 'bulk_density', 'berat_produk_per_kemasan', 'kondisi_kemasan'];

                // Loop through each variable and process its data
                foreach ($variables as $varName => $row) {
                    $values = isset($data->{$varName}) ? explode(',', $data->{$varName}) : [''];

                    // Gunakan kolom B, E, H, K untuk semua variabel kecuali yang dikecualikan
                    if (!in_array($varName, $excludedVariables)) {
                        foreach ($values as $index => $item) {
                            if (isset($columns[$index])) {
                                $sheet->setCellValue($columns[$index] . $row, trim($item));
                            }
                        }
                    } else {
                        // Gunakan getColumnLetter_2 untuk variabel yang dikecualikan
                        foreach ($values as $index => $item) {
                            $columnLetter = getColumnLetter_2(2 + $index); // Mulai dari kolom B (index 2)
                            $sheet->setCellValue($columnLetter . $row, trim($item));
                        }
                    }
                }

                // Mengambil data diameter_crispy_bubble
                $diameterValues = isset($data->diameter_crispy_bubble) ? explode(',', $data->diameter_crispy_bubble) : [''];

                // Kolom yang digunakan untuk setiap set
                $columnSets = [
                    ['B', 'C', 'D'], // Set pertama
                    ['E', 'F', 'G'], // Set kedua
                    ['H', 'I', 'J'], // Set ketiga
                    ['K', 'L', 'M'], // Set keempat
                ];

                // Baris awal
                $baseRow = 29;

                // Iterasi untuk mengisi nilai
                foreach ($diameterValues as $index => $value) {
                    $groupIndex = intdiv($index, 6); // Setiap 6 angka, pindah ke kolom baru
                    $columnIndex = $index % 3;       // Posisi dalam set kolom
                    $rowOffset = ($index % 6) < 3 ? 0 : 1; // 3 pertama ke baris 29, 3 berikutnya ke 30

                    // Menentukan set kolom yang digunakan
                    $columns = $columnSets[$groupIndex];

                    // Menentukan baris
                    $row = $baseRow + $rowOffset;

                    // Mengisi sel di Excel
                    $sheet->setCellValue($columns[$columnIndex] . $row, trim($value));
                }




                // Rasa
                $sheet->setCellValue('B37', $data->rasa_1 ?? '');
                $sheet->setCellValue('E37', $data->rasa_2 ?? '');
                $sheet->setCellValue('H37', $data->rasa_3 ?? '');
                $sheet->setCellValue('K37', $data->rasa_4 ?? '');


                // Aroma
                $sheet->setCellValue('B38', $data->aroma_1 ?? '');
                $sheet->setCellValue('E38', $data->aroma_2 ?? '');
                $sheet->setCellValue('H38', $data->aroma_3 ?? '');
                $sheet->setCellValue('K38', $data->aroma_4 ?? '');


                // Tekstur
                $sheet->setCellValue('B39', $data->tekstur_1 ?? '');
                $sheet->setCellValue('E39', $data->tekstur_2 ?? '');
                $sheet->setCellValue('H39', $data->tekstur_3 ?? '');
                $sheet->setCellValue('K39', $data->tekstur_4 ?? '');


                // Warna
                $sheet->setCellValue('B40', $data->warna_1 ?? '');
                $sheet->setCellValue('E40', $data->warna_2 ?? '');
                $sheet->setCellValue('H40', $data->warna_3 ?? '');
                $sheet->setCellValue('K40', $data->warna_4 ?? '');


                $sheet->setCellValue('B47', $data->jam_selesai_proses_pengayakan_1 ?? '');
                $sheet->setCellValue('E47', $data->jam_selesai_proses_pengayakan_2 ?? '');
                $sheet->setCellValue('H47', $data->jam_selesai_proses_pengayakan_3 ?? '');
                $sheet->setCellValue('K47', $data->jam_selesai_proses_pengayakan_4 ?? '');

                if (!empty($data->gambar_1)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_1); // Full path to the image
                    $drawing->setCoordinates('B49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                // Insert the second image at cell E48
                if (!empty($data->gambar_2)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_2); // Full path to the image
                    $drawing->setCoordinates('E49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                if (!empty($data->gambar_3)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_3); // Full path to the image
                    $drawing->setCoordinates('H49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                // Insert the second image at cell E48
                if (!empty($data->gambar_4)) {
                    $drawing = new Drawing();
                    $drawing->setPath(FCPATH . $data->gambar_4); // Full path to the image
                    $drawing->setCoordinates('K49'); // Cell to place the image
                    $drawing->setWidth(100); // Adjust width (optional)
                    $drawing->setHeight(100); // Adjust height (optional)
                    $drawing->setWorksheet($sheet);
                }

                $startingRow = 55;
                $currentRow = $startingRow;

                // Add catatan values into separate rows
                if (!empty($data->catatan)) {
                    $catatanArray = explode(',', $data->catatan); // Split multiple values by comma
                    foreach ($catatanArray as $catatan) {
                        $sheet->setCellValue('C' . $currentRow, trim($catatan)); // Set value in the current row
                        $currentRow++; // Move to the next row
                    }
                }

                if (!empty($data->nama)) {
                    $namaString = is_array($data->nama) ? implode(', ', $data->nama) : $data->nama;
                    $sheet->setCellValue('A68', $namaString);
                }
                if (!empty($data->produksi)) {
                    $produksiString = is_array($data->produksi) ? implode(', ', $data->produksi) : $data->produksi;
                    $sheet->setCellValue('F68', $produksiString);
                }
                if (!empty($data->supervisor)) {
                    $supervisorString = is_array($data->supervisor) ? implode(', ', $data->supervisor) : $data->supervisor;
                    $sheet->setCellValue('L68', $supervisorString);
                }


            }

            // Set final unique shift values and concatenated catatan
            $sheet->setCellValue('D7', implode(', ', $shiftArray));
            if (!empty($data->paraf_qc) && $data->paraf_qc === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathQc = realpath(FCPATH . 'uploads/qrcode_qc/' . $uuid . '.png');
            
                if ($uuid && file_exists($qrPathQc)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode QC');
                    $drawing->setDescription('QRCode QC Image');
                    $drawing->setPath($qrPathQc);
                    $drawing->setHeight(50);
                    $drawing->setWidth(50); // Ensure correct aspect ratio
                    $drawing->setCoordinates('A63');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('A63', 'QR code not found');
                    log_message('error', "QR Code QC not found for UUID: " . ($uuid ?? 'Unknown UUID'));
                }
            }
            
            if (!empty($data->paraf_produksi) && $data->paraf_produksi === '✔') {
                $uuid = $data->uuid ?? null;
                $qrPathProduksi = realpath(FCPATH . 'uploads/qrcode_produksi/' . $uuid . '.png');
            
                if ($uuid && file_exists($qrPathProduksi)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode Produksi');
                    $drawing->setDescription('QRCode Produksi Image');
                    $drawing->setPath($qrPathProduksi);
                    $drawing->setHeight(50);
                    $drawing->setWidth(50); // Maintain aspect ratio
                    $drawing->setCoordinates('F63');
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('F63', 'QR code not found');
                    log_message('error', "QR Code Produksi not found for UUID: " . ($uuid ?? 'Unknown UUID'));
                }
            }
            if ($data->paraf_supervisor === '✔') {
                $uuid = $data->uuid;
                $qrPath = FCPATH . 'uploads/qrcode/' . $uuid . '.png';

                if (file_exists($qrPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('QRCode');
                    $drawing->setDescription('QRCode Image');
                    $drawing->setPath($qrPath);
                    $drawing->setHeight(50); // Atur tinggi barcode
                    $drawing->setCoordinates('L63'); // Letakkan di sel J47
                    $drawing->setWorksheet($sheet);
                } else {
                    $sheet->setCellValue('L63', 'QR code not found');
                }
            }

        }

        // Set writer and output file
        $writer = IOFactory::createWriter($spreadsheet, 'Xls');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="ver_crispy_bubble_Multiple_Report.xls"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }


}
?>