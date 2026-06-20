<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Fill, Alignment, Border, Font};

class SpkController extends Controller
{
    /**
     * Kriteria dan bobot AHP
     * Benefit (+) = semakin tinggi semakin baik
     * Cost   (-) = semakin tinggi semakin buruk
     */
    private array $kriteria = [
        'jumlah_penduduk'        => ['label' => 'Jumlah Penduduk (Ribu)',           'tipe' => 'cost'],
        'tingkat_pengangguran'   => ['label' => 'Tingkat Pengangguran (%)',          'tipe' => 'benefit'],
        'upah_minimum'           => ['label' => 'Upah Minimum (Rp)',                 'tipe' => 'cost'],
        'pdrb'                   => ['label' => 'PDRB (Rp)',                         'tipe' => 'cost'],
        'garis_kemiskinan'       => ['label' => 'Garis Kemiskinan (Rp)',             'tipe' => 'cost'],
        'penduduk_miskin'        => ['label' => 'Jumlah Penduduk Miskin (Ribu Jiwa)','tipe' => 'benefit'],
    ];

    /**
     * Matriks perbandingan berpasangan AHP (6x6)
     * Skala: 1=sama, 3=sedikit lebih, 5=lebih, 7=jauh lebih, 9=mutlak lebih
     *
     * Urutan: jumlah_penduduk, tingkat_pengangguran, upah_minimum, pdrb, garis_kemiskinan, penduduk_miskin
     */
    private array $matriksAhp = [
        //  JP     TP      UM      PDRB    GK      PM
        [1,     1,      1/3,    1/3,    0.2,    1/3],  // Jumlah Penduduk
        [1,     1,      3,      1,      1,      3  ],  // Tingkat Pengangguran
        [3,     1/3,    1,      1/3,    1/3,    1  ],  // Upah Minimum
        [3,     1,      1,      1,      1,      3  ],  // PDRB
        [5,     1,      1,      1,      1,      3  ],  // Garis Kemiskinan
        [3,     1/3,    1,      1/3,    1/3,    1  ],  // Penduduk Miskin
    ];

    // ─────────────────────────────────────────────
    //  Halaman Upload
    // ─────────────────────────────────────────────
    public function index()
    {
        return view('upload');
    }

    // ─────────────────────────────────────────────
    //  Proses File & Hitung AHP-TOPSIS
    // ─────────────────────────────────────────────
    public function proses(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            // 1. Baca file
            $data = $this->bacaFile($request->file('file'));

            // 2. Hitung AHP → dapatkan bobot
            $ahp = $this->hitungAHP();

            // 3. Hitung TOPSIS
            $topsis = $this->hitungTOPSIS($data, $ahp['bobot']);

            // 4. Simpan ke session untuk download
            session(['hasil_topsis' => $topsis, 'ahp_data' => $ahp]);

            return view('hasil', [
                'hasil'    => $topsis,
                'ahp'      => $ahp,
                'kriteria' => $this->kriteria,
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Gagal memproses file: ' . $e->getMessage()]);
        }
    }

    // ─────────────────────────────────────────────
    //  Download Excel
    // ─────────────────────────────────────────────
    public function downloadExcel()
    {
        $hasil    = session('hasil_topsis');
        $ahp      = session('ahp_data');

        if (!$hasil) {
            return redirect()->route('upload')->withErrors(['msg' => 'Tidak ada data untuk diunduh.']);
        }

        $spreadsheet = new Spreadsheet();
        $this->buatSheetHasil($spreadsheet, $hasil);
        $this->buatSheetAHP($spreadsheet, $ahp);

        $writer = new Xlsx($spreadsheet);
        $namaFile = 'SPK_Kemiskinan_JawaTimur_' . date('Ymd_His') . '.xlsx';
        $path = storage_path('app/public/' . $namaFile);
        $writer->save($path);

        return response()->download($path, $namaFile)->deleteFileAfterSend(true);
    }

    // ─────────────────────────────────────────────
    //  BACA FILE EXCEL / CSV
    // ─────────────────────────────────────────────
    private function bacaFile($file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());

        if ($ext === 'csv') {
            return $this->bacaCsv($file->getRealPath());
        }

        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows  = $sheet->toArray(null, true, true, false);

        // Deteksi header — asumsikan baris pertama adalah header
        $header = array_map(function($h) {
        return strtolower(trim(str_replace(["\n", "\r", "\t"], ' ', $h)));
        }, $rows[0]);
        $data   = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            if (empty(array_filter($row))) continue;

            $data[] = $this->mapRow($header, $row);
        }

        return $data;
    }

    private function bacaCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = array_map('strtolower', array_map('trim', fgetcsv($handle)));
        $data   = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) continue;
            $data[] = $this->mapRow($header, $row);
        }
        fclose($handle);
        return $data;
    }

    private function mapRow(array $header, array $row): array
    {
        // Mapping fleksibel berdasarkan keyword di nama kolom
        $map = [
            'kabupaten'        => $row[0] ?? '-',
            'jumlah_penduduk'  => (float)($row[1] ?? 0),
            'tingkat_pengangguran' => (float)($row[2] ?? 0),
            'upah_minimum'     => (float)($row[3] ?? 0),
            'pdrb'             => (float)($row[4] ?? 0),
            'garis_kemiskinan' => (float)($row[5] ?? 0),
            'penduduk_miskin'  => (float)($row[6] ?? $row[7] ?? 0),
        ];

        foreach ($header as $idx => $col) {
            $val = $row[$idx] ?? null;
            if (str_contains($col, 'kabupaten') || str_contains($col, 'kota') || str_contains($col, 'wilayah')) {
                $map['kabupaten'] = $val;
            } elseif (str_contains($col, 'jumlah penduduk') && !str_contains ($col, 'miskin')) {
                $map['jumlah_penduduk'] = (float)$val;
            } elseif (str_contains($col, 'pengangguran')) {
                $map['tingkat_pengangguran'] = (float)$val;
            } elseif (str_contains($col, 'upah')) {
                $map['upah_minimum'] = (float)$val;
            } elseif (str_contains($col, 'pdrb')) {
                $map['pdrb'] = (float)$val;
            } elseif (str_contains($col, 'garis')) {
                $map['garis_kemiskinan'] = (float)$val;
            } elseif (str_contains($col, 'miskin')) {
                // Hanya "penduduk miskin", bukan jumlah penduduk
                if (!str_contains($col, 'jumlah penduduk ribu')) {
                    $map['penduduk_miskin'] = (float)$val;
                }
            }
        }

        // Fallback: mapping by index jika header tidak dikenali
        if ($map['kabupaten'] === null) {
            $map['kabupaten']            = $row[0] ?? '-';
            $map['jumlah_penduduk']      = (float)($row[1] ?? 0);
            $map['tingkat_pengangguran'] = (float)($row[2] ?? 0);
            $map['upah_minimum']         = (float)($row[3] ?? 0);
            $map['pdrb']                 = (float)($row[4] ?? 0);
            $map['garis_kemiskinan']     = (float)($row[5] ?? 0);
            $map['penduduk_miskin']      = (float)($row[6] ?? 0);
        }

        return $map;
    }

    // ─────────────────────────────────────────────
    //  ALGORITMA AHP
    // ─────────────────────────────────────────────
    private function hitungAHP(): array
    {
        $n       = count($this->matriksAhp);
        $matriks = $this->matriksAhp;

        // 1. Jumlah tiap kolom
        $jumlahKolom = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $jumlahKolom[$j] += $matriks[$i][$j];
            }
        }

        // 2. Normalisasi matriks
        $matriksNorm = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matriksNorm[$i][$j] = $matriks[$i][$j] / $jumlahKolom[$j];
            }
        }

        // 3. Bobot prioritas (rata-rata baris)
        $bobot = [];
        $keys  = array_keys($this->kriteria);
        for ($i = 0; $i < $n; $i++) {
            $bobot[$keys[$i]] = array_sum($matriksNorm[$i]) / $n;
        }

        // 4. Consistency Check (λmax, CI, CR)
        $RI = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];

        // λmax = rata-rata (jumlahKolom * bobot)
        $lambdaMax = 0;
        for ($j = 0; $j < $n; $j++) {
            $lambdaMax += $jumlahKolom[$j] * $bobot[$keys[$j]];
        }

        $ci = ($lambdaMax - $n) / ($n - 1);
        $cr = $ci / $RI[$n];

        return [
            'bobot'      => $bobot,
            'lambdaMax'  => round($lambdaMax, 4),
            'ci'         => round($ci, 4),
            'cr'         => round($cr, 4),
            'konsisten'  => $cr < 0.1,
            'matriksNorm'=> $matriksNorm,
            'keys'       => $keys,
        ];
    }

    // ─────────────────────────────────────────────
    //  ALGORITMA TOPSIS
    // ─────────────────────────────────────────────
    private function hitungTOPSIS(array $data, array $bobot): array
    {
        $keys = array_keys($this->kriteria);
        $n    = count($data);
        $m    = count($keys);

        // === LANGKAH 1: Matriks Keputusan ===
        $matriks = [];
        foreach ($data as $i => $row) {
            foreach ($keys as $j => $key) {
                $matriks[$i][$j] = (float)($row[$key] ?? 0);
            }
        }

        // === LANGKAH 2: Normalisasi (Euclidean) ===
        // Hitung akar jumlah kuadrat tiap kolom
        $akarJumlahKuadrat = array_fill(0, $m, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $akarJumlahKuadrat[$j] += $matriks[$i][$j] ** 2;
            }
        }
        for ($j = 0; $j < $m; $j++) {
            $akarJumlahKuadrat[$j] = sqrt($akarJumlahKuadrat[$j]);
        }

        $matriksNorm = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $matriksNorm[$i][$j] = $akarJumlahKuadrat[$j] > 0
                    ? $matriks[$i][$j] / $akarJumlahKuadrat[$j]
                    : 0;
            }
        }

        // === LANGKAH 3: Matriks Ternormalisasi Berbobot ===
        $bobotArr     = array_values($bobot);
        $matriksBerbobot = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $m; $j++) {
                $matriksBerbobot[$i][$j] = $matriksNorm[$i][$j] * $bobotArr[$j];
            }
        }

        // === LANGKAH 4: Solusi Ideal Positif (A+) dan Negatif (A-) ===
        $aPlus  = [];
        $aMinus = [];
        for ($j = 0; $j < $m; $j++) {
            $kolom = array_column($matriksBerbobot, $j);
            $aPlus[$j]  = max($kolom);
            $aMinus[$j] = min($kolom);
        }

        // === LANGKAH 5: Jarak ke Solusi Ideal ===
        $dPlus  = [];
        $dMinus = [];
        for ($i = 0; $i < $n; $i++) {
            $dPlus[$i]  = 0;
            $dMinus[$i] = 0;
            for ($j = 0; $j < $m; $j++) {
                $dPlus[$i]  += ($matriksBerbobot[$i][$j] - $aPlus[$j])  ** 2;
                $dMinus[$i] += ($matriksBerbobot[$i][$j] - $aMinus[$j]) ** 2;
            }
            $dPlus[$i]  = sqrt($dPlus[$i]);
            $dMinus[$i] = sqrt($dMinus[$i]);
        }

        // === LANGKAH 6: Nilai Preferensi (Skor TOPSIS) ===
        $skor = [];
        for ($i = 0; $i < $n; $i++) {
            $total = $dPlus[$i] + $dMinus[$i];
            $skor[$i] = $total > 0 ? $dMinus[$i] / $total : 0;
        }

        // === LANGKAH 7: Perangkingan ===
        $hasil = [];
        for ($i = 0; $i < $n; $i++) {
            $hasil[] = [
                'no'                     => $i + 1,
                'kabupaten'              => $data[$i]['kabupaten'],
                'jumlah_penduduk'        => $data[$i]['jumlah_penduduk'],
                'tingkat_pengangguran'   => $data[$i]['tingkat_pengangguran'],
                'upah_minimum'           => $data[$i]['upah_minimum'],
                'pdrb'                   => $data[$i]['pdrb'],
                'garis_kemiskinan'       => $data[$i]['garis_kemiskinan'],
                'penduduk_miskin'        => $data[$i]['penduduk_miskin'],
                'skor'                   => round($skor[$i], 6),
                'd_plus'                 => round($dPlus[$i], 6),
                'd_minus'                => round($dMinus[$i], 6),
                'matriks_berbobot'       => $matriksBerbobot[$i],
            ];
        }

        // Urutkan berdasarkan skor ASCENDING (skor tertinggi = tingkat kemiskinan tinggi)
        usort($hasil, fn($a, $b) => $b['skor'] <=> $a['skor']);

        // Tambah ranking
        foreach ($hasil as $idx => &$h) {
            $h['ranking'] = $idx + 1;

            // Kategorisasi tingkat kemiskinan
            $h['kategori'] = match(true) {
                $h['skor'] >= 0.65 => 'Sangat Tinggi',
                $h['skor'] >= 0.50 => 'Tinggi',
                $h['skor'] >= 0.35 => 'Sedang',
                default            => 'Rendah',
            };

            $h['kategori_class'] = match($h['kategori']) {
                'Sangat Tinggi' => 'danger',
                'Tinggi'        => 'warning',
                'Sedang'        => 'info',
                default         => 'success',
            };
        }

        return $hasil;
    }

    // ─────────────────────────────────────────────
    //  BUAT SHEET HASIL EXCEL
    // ─────────────────────────────────────────────
    private function buatSheetHasil(Spreadsheet $spreadsheet, array $hasil): void
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Hasil Perangkingan');

        // Header style
        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a5f']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ];

        // Judul
        $sheet->mergeCells('A1:M1');
        $sheet->setCellValue('A1', 'SISTEM PENUNJANG KEPUTUSAN - TINGKAT KEMISKINAN JAWA TIMUR');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a5f']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A2', 'Metode: AHP-TOPSIS | Tanggal: ' . date('d/m/Y H:i'));
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '555555']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Header tabel
        $headers = ['Ranking', 'Kabupaten/Kota', 'Jml Penduduk (Ribu)', 'Pengangguran (%)',
                    'Upah Minimum (Rp)', 'PDRB (Rp)', 'Garis Kemiskinan (Rp)',
                    'Penduduk Miskin (Ribu)', 'D+', 'D-', 'Skor TOPSIS', 'Kategori'];

        $col = 'A';
        $sheet->getRowDimension(4)->setRowHeight(40);
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $sheet->getStyle($col . '4')->applyFromArray($headerStyle);
            $col++;
        }

        // Data
        $kategoriColor = [
            'Sangat Tinggi' => 'dc2626',
            'Tinggi'        => 'f59e0b',
            'Sedang'        => '3b82f6',
            'Rendah'        => '16a34a',
        ];

        foreach ($hasil as $row => $item) {
            $r = $row + 5;
            $bgColor = ($row % 2 === 0) ? 'f8fafc' : 'ffffff';

            $values = [
                $item['ranking'],
                $item['kabupaten'],
                number_format($item['jumlah_penduduk'], 2),
                number_format($item['tingkat_pengangguran'], 2) . '%',
                'Rp ' . number_format($item['upah_minimum'], 0, ',', '.'),
                'Rp ' . number_format($item['pdrb'], 0, ',', '.'),
                'Rp ' . number_format($item['garis_kemiskinan'], 0, ',', '.'),
                number_format($item['penduduk_miskin'], 2),
                number_format($item['d_plus'], 6),
                number_format($item['d_minus'], 6),
                number_format($item['skor'], 6),
                $item['kategori'],
            ];

            $col = 'A';
            foreach ($values as $idx => $val) {
                $sheet->setCellValue($col . $r, $val);
                $style = [
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'e2e8f0']]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ];
                // Kolom kategori
                if ($idx === 11) {
                    $style['font'] = ['bold' => true, 'color' => ['rgb' => $kategoriColor[$item['kategori']] ?? '000000']];
                    $style['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                }
                if (in_array($idx, [0, 2, 3, 8, 9, 10])) {
                    $style['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                }
                $sheet->getStyle($col . $r)->applyFromArray($style);
                $col++;
            }
        }

        // Auto width
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function buatSheetAHP(Spreadsheet $spreadsheet, array $ahp): void
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Bobot AHP');

        $sheet->setCellValue('A1', 'BOBOT KRITERIA AHP');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13],
        ]);

        $sheet->setCellValue('A3', 'Kriteria');
        $sheet->setCellValue('B3', 'Bobot');
        $sheet->setCellValue('C3', 'Tipe');

        $keys = array_keys($this->kriteria);
        foreach ($keys as $i => $key) {
            $r = $i + 4;
            $sheet->setCellValue('A' . $r, $this->kriteria[$key]['label']);
            $sheet->setCellValue('B' . $r, round($ahp['bobot'][$key] * 100, 2) . '%');
            $sheet->setCellValue('C' . $r, strtoupper($this->kriteria[$key]['tipe']));
        }

        $sheet->setCellValue('A12', 'Consistency Ratio (CR)');
        $sheet->setCellValue('B12', number_format($ahp['cr'], 4));
        $sheet->setCellValue('C12', $ahp['konsisten'] ? 'KONSISTEN (CR < 0.1)' : 'TIDAK KONSISTEN');

        $sheet->setCellValue('A13', 'Lambda Max');
        $sheet->setCellValue('B13', $ahp['lambdaMax']);

        foreach (range('A', 'C') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
