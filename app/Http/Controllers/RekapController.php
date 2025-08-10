<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $allProdi = Dosen::distinct()->pluck('prodi'); // Ambil semua prodi unik
        $dosens = Dosen::where('id_google_scholar', '!=', '-')->get(); // Dosen dengan ID Google Scholar valid
        $rekapData = [];
        $chart = ['prodi' => [], 'jumlah_dosen' => [], 'jumlah_sitasi' => []];
        $totalDosen = Dosen::count(); // Total seluruh dosen

        // Iterasi berdasarkan semua prodi
        foreach ($allProdi as $prodiName) {
            $dosenInProdi = $dosens->where('prodi', $prodiName); // Filter dosen berdasarkan prodi
            $jumlahDosen = Dosen::where('prodi', $prodiName)->count(); // Total dosen di prodi
            $totalCitations = 0;

            // Hitung sitasi hanya untuk dosen dengan ID Google Scholar
            foreach ($dosenInProdi as $dosen) {
                $articles = $this->getScholarData($dosen->id_google_scholar);
                foreach ($articles as $article) {
                    $totalCitations += $article['cited_by']['value'] ?? 0;
                }
            }

            // Rekap data
            $rekapData[] = [
                'prodi'         => $prodiName,
                'jumlah_dosen'  => $jumlahDosen,
                'jumlah_sitasi' => $totalCitations,
            ];

            // Data untuk chart
            $chart['prodi'][] = $prodiName;
            $chart['jumlah_dosen'][] = $jumlahDosen;
            $chart['jumlah_sitasi'][] = $totalCitations;
        }

        return view('admin.rekap.index', compact('rekapData', 'totalDosen', 'chart'));
    }

    public function getScholarData($authorId)
    {
        $apiKey = env('SERPAPI_KEY');
        $apiUrl = "https://serpapi.com/search.json?engine=google_scholar_author&author_id={$authorId}&api_key={$apiKey}";

        $response = Http::get($apiUrl);

        // Memeriksa jika request berhasil
        if ($response->successful()) {
            $data = $response->json();
            return $data['articles'] ?? [];
        }

        return []; // Mengembalikan array kosong jika gagal
    }
}
