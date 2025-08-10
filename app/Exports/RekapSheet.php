<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet; // Import Worksheet class

class RekapSheet implements FromArray, WithTitle, WithStyles
{
    protected $rekapData;
    protected $totalDosen;
    public function __construct($rekapData, $totalDosen)
    {
        $this->rekapData = $rekapData;
        $this->totalDosen = $totalDosen;
    }

    public function array(): array
    {
        // Data Rekap, baris pertama adalah judul (digabung)
        $data = [
            // Baris  untuk judul
            ['Jumlah Sitasi Karya Ilmiah'],
            ['FAKULTAS KEGURUAN DAN ILMU PENDIDIKAN'],
            ['2024'],
            [''],
            [''], # Kriteria indikator
            [''], # Baseliine
            [''], # Target Capaian Indikator
            [''],

            // Baris untuk nama kolom
            ['No', 'Prodi', 'Jumlah Dosen', 'Jumlah Sitasi Karya Ilmiah', '', '', '', 'Jumlah'],
            ['']
        ];

        // Menambahkan data rekap dosen per prodi
        $T1 = 0;
        $T2 = 0;
        $T3 = 0;
        $T4 = 0;
        $jmlSitasi = 0;
        foreach ($this->rekapData as $index => $rekap) {
            $data[] = [
                $index + 1,  // No
                $rekap['prodi'],
                $rekap['jumlah_dosen'],
                (string)$rekap['T1'],
                (string)$rekap['T2'],
                (string)$rekap['T3'],
                (string)$rekap['T4'],
                (string)$rekap['jumlah_sitasi'],
            ];

            $T1 += $rekap['T1'];
            $T2 += $rekap['T2'];
            $T3 += $rekap['T3'];
            $T4 += $rekap['T4'];
            $jmlSitasi += $rekap['jumlah_sitasi'];
        }

        // $data[] = [
        //     1,
        //     "Pendidikan Komputer",
        //     4,
        //     12,
        //     33,
        //     11,
        //     23,
        //     79
        // ];
        $persentaseVolumeCapaian = [];
        $persentaseVolumeCapaian[0] = round(($T1 / 17000) * 100, 2);
        $persentaseVolumeCapaian[1] = round(($T2 / 17000) * 100, 2);
        $persentaseVolumeCapaian[2] = round(($T3 / 17000) * 100, 2);
        $persentaseVolumeCapaian[3] = round(($T4 / 17000) * 100, 2);


        $data[] = [
            '',
            "JUMLAH VOLUME CAPAIAN",
            '',
            (string)$T1,
            (string)$T2,
            (string)$T3,
            (string)$T4,
            $jmlSitasi
        ];
        $data[] = [
            '',
            "PERSENTASE VOLUME CAPAIAN",
            '',
            (string)$persentaseVolumeCapaian[0] . '%',
            (string)$persentaseVolumeCapaian[1] . '%',
            (string)$persentaseVolumeCapaian[2] . '%',
            (string)$persentaseVolumeCapaian[3] . '%',
            ''
        ];


        return $data;
    }

    public function title(): string
    {
        return 'Rekap';  // Nama sheet
    }

    public function styles(Worksheet $sheet)
    {
        // baris pertama 
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah

        // baris kedua 
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah
        $sheet->getStyle('A2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('28B463'); // Latar hijau

        // baris Ketiga 
        $sheet->mergeCells('A3:H3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah



        // baris keempat
        $sheet->setCellValue('B5', 'Kriteria Indikator');
        $sheet->mergeCells('C5:D5');
        $sheet->setCellValue('C5', ': Nominal - Jumlah');



        $sheet->setCellValue('B6', 'Baseline');
        $sheet->mergeCells('C6:D6');
        $sheet->setCellValue('C6', ': 17000');
        $sheet->getStyle('C6')->getFont()->setBold(true);


        $sheet->setCellValue('B7', 'Target Capaian Indikator');
        $sheet->mergeCells('C7:D7');
        $sheet->setCellValue('C7', '17000');
        $sheet->getStyle('C7')->getFont()->setBold(true);
        $sheet->getStyle('C7:D7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT); // Rata tengah







        // Set style untuk kolom
        $sheet->mergeCells('A9:A10');
        $sheet->mergeCells('B9:B10');
        $sheet->mergeCells('C9:C10');
        $sheet->mergeCells('H9:H10');
        $sheet->mergeCells('D9:G9');

        $sheet->getStyle('A9:H9')->getFont()->setBold(true); // Set font tebal
        $sheet->getStyle('A9:H9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah
        $sheet->getStyle('A9:H9')->getAlignment()->setVertical(Alignment::HORIZONTAL_CENTER); // Rata tengah
        $sheet->getStyle('A9:H9')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FED966'); // Latar hijau muda

        $sheet->getStyle('A10:H10')->getFont()->setBold(true); // Set font tebal
        $sheet->getStyle('A10:H10')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah
        $sheet->getStyle('A10:H10')->getAlignment()->setVertical(Alignment::HORIZONTAL_CENTER); // Rata tengah
        $sheet->getStyle('A10:H10')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FED966'); // Latar kuning

        $sheet->setCellValue('D10', 'T1');
        $sheet->setCellValue('E10', 'T2');
        $sheet->setCellValue('F10', 'T3');
        $sheet->setCellValue('G10', 'T4');

        // Set tinggi baris untuk baris pertama (judul gabungan)
        // $sheet->getRowDimension(1)->setRowHeight(30);  // Tinggi baris pertama
        // $sheet->getRowDimension(2)->setRowHeight(25);  // Tinggi baris kedua

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);

        // Set perataan tengah pada kolom A, C, D mulai dari baris 3 dan seterusnya
        $sheet->getStyle('A11:A' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom A

        $sheet->getStyle('C11:C' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom C

        $sheet->getStyle('D11:D' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom D

        $sheet->getStyle('E11:E' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom E

        $sheet->getStyle('F11:F' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom F

        $sheet->getStyle('G11:G' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom G

        $sheet->getStyle('H11:H' . (12 + count($this->rekapData)))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah kolom H

        // Baris Terakhir
        $sheet->setCellValue('A' . (11 + count($this->rekapData)), 'JUMLAH VOLUME CAPAIAN');
        $sheet->mergeCells('A' . (11 + count($this->rekapData)) . ':B' . (11 + count($this->rekapData)));
        $sheet->getStyle('A' . (11 + count($this->rekapData)))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . (11 + count($this->rekapData)) . ':H'.(11 + count($this->rekapData)) )->getFont()->setBold(true); // Set font tebal

        $sheet->setCellValue('C' . (11 + count($this->rekapData)), (count($this->rekapData)));
        $sheet->getStyle('C' . (11 + count($this->rekapData)) . ':H' . (11 + count($this->rekapData)))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Terakhor kedua
        $sheet->setCellValue('A' . (12 + count($this->rekapData)), 'PERSENTASE VOLUME CAPAIAN');
        $sheet->mergeCells('A' . (12 + count($this->rekapData)) . ':B' . (12 + count($this->rekapData)));
        $sheet->getStyle('A' . (12 + count($this->rekapData)))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . (12 + count($this->rekapData)))->getFont()->setBold(true); // Set font tebal
    }
}
