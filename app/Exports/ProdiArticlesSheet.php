<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProdiArticlesSheet implements FromArray, WithTitle, WithStyles
{
    protected $prodiName;
    protected $articles;
    protected $rekapData;

    public function __construct($prodiName, $articles, $rekapData)
    {
        $this->prodiName = $prodiName;
        $this->articles = $articles;
        $this->rekapData = $rekapData;
    }

    public function array(): array
    {
        $data = [
            ['Daftar Sitasi Karya Ilmiah'],
            ['Universitas Lambung Mangkurat'],
            ['Tahun 2024'],
            [' '],
            ['No', 'Judul', 'Peneliti', 'Publikasi', 'Tahun Terbit', 'Banyak Sitasi di Tahun 2024',]
        ];

        $totalCitations = 0;

        $no = 0;
        foreach ($this->articles as $article) {
            $no++;
            $sitasi2024 = ($article['date'] == 2024) ? ($article['citations'] ?? '0') : '0';
            $data[] = [
                $no,
                $article['title'] ?? 'N/A',
                $article['authors'] ?? 'N/A',
                $article['publication'] ?? 'N/A',
                $article['date'] ?? 'N/A', // Ganti dengan tanggal terbit
                $sitasi2024 ?? '0',
            ];


            // $totalCitations += $article['citations'] ?? 0;
            $totalCitations += $sitasi2024 ?? '0';
        }

        // Tambahkan total sitasi di baris akhir
        $data[] = ['', '', '', '', 'Total Sitasi:', (string)$totalCitations];

        return $data;
    }

    public function title(): string
    {
        return $this->prodiName;
    }

    public function styles(Worksheet $sheet)
    {
        // baris pertama 
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah

        // baris kedua 
        $sheet->mergeCells('A2:F2');
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah
        // $sheet->getStyle('A2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('28B463'); // Latar hijau
        $sheet->mergeCells('A3:F3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah

        $sheet->getStyle('A5:F5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('0d5193');

        $sheet->getStyle('A5:F5')->getFont()->setBold(true); // Set font tebal
        $sheet->getStyle('A5:F5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Rata tengah

        $sheet->getStyle('A5:F5')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE));

        // $sheet->getColumnDimension('A')->setAutoSize(true);
        // $sheet->getColumnDimension('B')->setAutoSize(true);
        // $sheet->getColumnDimension('C')->setAutoSize(true);
        // $sheet->getColumnDimension('D')->setAutoSize(true);
        // $sheet->getColumnDimension('E')->setAutoSize(true);
        // $sheet->getColumnDimension('F')->setAutoSize(true);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->getColumnDimension('F')->setWidth(30);

        $sheet->mergeCells('A' . (6 + count($this->articles)) . ':E' . (6 + count($this->articles)));

        $sheet->setCellValue('A' . (6 + count($this->articles)) , 'Total Sitasi' );
        $sheet->getStyle('A'. (6 + count($this->articles).':E'.(6 + count($this->articles))))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        $sheet->getStyle('A'. (6 + count($this->articles)))->getFont()->setBold(true);
        $sheet->getStyle('F'. (6 + count($this->articles)))->getFont()->setBold(true);



        for ($i = 1 + 5; $i < count($this->articles) + 5; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(30);
            
        }

        $sheet->getStyle('A6:F' . count($this->articles) + 6) // Range kolom A sampai D, mulai dari baris 6 hingga baris terakhir
            ->getAlignment()
            ->setWrapText(true);

        $sheet->getStyle('A6:A' . count($this->articles) + 6)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('E6:E' . count($this->articles) + 6)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('F6:F' . count($this->articles) + 6)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);


        $sheet->getStyle('A6:A' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B6:B' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C6:C' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('D6:D' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('E6:E' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('F6:F' . count($this->articles) + 6)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }
}
