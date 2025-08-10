<?php

namespace App\Imports;

use App\Models\Dosen;
use App\Models\Article;
use Hamcrest\Core\HasToString;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DosenImport implements ToModel
{
    public function model(array $row)
    {
        Log::info('Mengimpor baris: ', $row);
        // dd(number_format( (int) $row[0], 0, '', ''));

        // Pastikan ada cukup kolom  
        if (count($row) < 5) {
            Log::warning('Baris tidak memiliki cukup kolom: ', $row);
            return null;
        }

        // Cek apakah id_google_scholar valid  
        if ($row[4] === '-') {
            // Jika id_google_scholar adalah '-', lewati hanya simpan dosen  
            Dosen::updateOrCreate(
                [
                    'id' =>  number_format( (int) $row[0], 0, '', ''),
                ],
                [
                    'id' =>  number_format( (int) $row[0], 0, '', ''),
                    'nama_dosen' => $row[1],
                    'prodi' => $row[2],
                    'fakultas' => $row[3],
                    'id_google_scholar' => $row[4],
                ]
            );
            return null; // Tidak perlu mengembalikan di sini  
        }

        // Dapatkan atau buat dosen  
        $dosen = Dosen::updateOrCreate(
            [
                'id' =>  number_format( (int) $row[0], 0, '', ''),
            ],
            [
                'id' =>  number_format( (int) $row[0], 0, '', ''),
                'nama_dosen' => $row[1],
                'prodi' => $row[2],
                'fakultas' => $row[3],
                'id_google_scholar' => $row[4],
            ]
        );

        // Ambil data artikel dosen menggunakan id_google_scholar  
        $articles = $this->getScholarData($row[4]);

        // Simpan artikel ke database  
        foreach ($articles as $article) {
            // Memastikan penulis tersedia  
            $authors = $article['authors'] ?? 'N/A'; // mengambil penulis dari JSON  

            // Log artikel yang ditangani  
            Log::info('Menghandle artikel', [
                'title' => $article['title'] ?? 'N/A',
                'authors' => $authors,
                'publication' => $article['publication'] ?? 'N/A',
            ]);

            // Simpan atau perbarui artikel  
            Article::updateOrCreate(
                ['dosen_id' => $dosen->id, 'title' => $article['title'] ?? 'N/A'],
                [
                    'authors' => $authors,
                    'publication' => $article['publication'] ?? 'N/A',
                    'year' => $article['year'] ?? null,
                    'cited_by' => $article['cited_by']['value'] ?? 0,
                    'link' => $article['link'] ?? null,
                    'citation_id' => $article['citation_id'] ?? null, // Menambahkan citation_id  
                ]
            );
        }

        return $dosen;
    }
    protected function getScholarData($authorId)
    {
        // Panggil API untuk mendapatkan data artikel  
        $apiKey = env('SERPAPI_KEY');
        $apiUrl = "https://serpapi.com/search.json?engine=google_scholar_author&author_id={$authorId}&api_key={$apiKey}";

        $response = Http::get($apiUrl);
        if ($response->successful()) {
            return $response->json()['articles'];
        }

        return [];
    }

    public function messages()
    {
        return [
            'file.required' => 'File harus diunggah.',
            'file.mimes' => 'File harus berupa file Excel (xlsx, xls) atau CSV.',
            'file.max' => 'File terlalu besar, maksimal 10MB.',
        ];
    }
}
