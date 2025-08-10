<?php

namespace App\Http\Controllers;

use App\Exports\ArticleExport;
use App\Exports\ProdiArticlesSheet;
use App\Exports\RekapSheet;
use App\Models\Article;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $prodiFilter = $request->get('prodi', null);
        $prodis = Dosen::select('prodi')->distinct()->pluck('prodi');

        $articles = Article::when($prodiFilter, function ($query) use ($prodiFilter) {
            $query->whereHas('dosen', function ($query) use ($prodiFilter) {
                $query->where('prodi', $prodiFilter);
            });
        })->paginate(10); // Atur jumlah artikel per halaman sesuai kebutuhan  

        return view('admin.articles.index', compact('articles', 'prodis', 'prodiFilter'));
    }
    // public function index(Request $request)
    // {
    //     $prodiFilter = $request->get('prodi', null); // Ambil filter Prodi dari request
    //     $dosens = $prodiFilter ? Dosen::where('prodi', $prodiFilter)->get() : Dosen::all(); // Filter dosen berdasarkan Prodi jika ada
    //     $allArticles = [];

    //     // Iterasi pada setiap dosen dan ambil artikelnya
    //     foreach ($dosens as $dosen) {
    //         $articles = $this->getScholarData($dosen->id_google_scholar);
    //         foreach ($articles as &$article) {
    //             $article['prodi'] = $dosen->prodi; // Tambahkan informasi Prodi ke artikel

    //             // Cek jika artikel memiliki citation_id dan ambil detailnya
    //             // if (!empty($article['citation_id'])) {
    //             //     $detail = $this->getArticleDetail($article['citation_id']);
    //             //     $article['detail'] = $detail; // Tambahkan detail artikel ke data
    //             // }
    //         }
    //         $allArticles = array_merge($allArticles, $articles); // Gabungkan artikel-artikel
    //     }

    //     // Urutkan artikel berdasarkan jumlah sitasi (cited_by)
    //     usort($allArticles, function ($a, $b) {
    //         $aCitedBy = $a['cited_by']['value'] ?? 0; // Default 0 jika tidak ada sitasi
    //         $bCitedBy = $b['cited_by']['value'] ?? 0;

    //         return $bCitedBy <=> $aCitedBy;
    //     });

    //     // Pagination
    //     $currentPage = $request->get('page', 1); // Ambil halaman saat ini
    //     $perPage = 10; // Jumlah item per halaman
    //     $articlesCollection = collect($allArticles); // Ubah array ke koleksi
    //     $paginatedArticles = new LengthAwarePaginator(
    //         $articlesCollection->forPage($currentPage, $perPage),
    //         $articlesCollection->count(),
    //         $perPage,
    //         $currentPage,
    //         ['path' => $request->url(), 'query' => $request->query()]
    //     );

    //     // Ambil daftar Prodi untuk dropdown filter
    //     $prodis = Dosen::select('prodi')->distinct()->pluck('prodi');

    //     return view('admin.articles.index', compact('paginatedArticles', 'prodis', 'prodiFilter'));
    // }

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
    // public function getArticleDetail($citationId)
    // {
    //     $apiKey = env('SERPAPI_KEY');
    //     $apiUrl = "https://serpapi.com/search.json?engine=google_scholar_author&view_op=view_citation&citation_id={$citationId}&api_key={$apiKey}";

    //     $response = Http::get($apiUrl);

    //     // Memeriksa jika request berhasil
    //     if ($response->successful()) {
    //         $data = $response->json();
    //         return $data; // Mengembalikan data detail artikel
    //     }

    //     return null; // Mengembalikan null jika gagal
    // }

    public function export()
    {
        try {
            // Ambil hanya dosen dengan id_google_scholar valid
            $dosens = Dosen::where('id_google_scholar', '!=', '-')->get();

            $articlesByProdi = [];
            $rekapData = [];
            $totalDosen = $dosens->count();

            // Kelompokkan dosen berdasarkan Prodi untuk meminimalkan operasi
            $dosensByProdi = $dosens->groupBy('prodi');

            foreach ($dosensByProdi as $prodiName => $prodiDosens) {
                $totalCitationsProdi = 0;
                $citationPerYear = [2021 => 0, 2022 => 0, 2023 => 0, 2024 => 0];
                $articles = [];

                foreach ($prodiDosens as $dosen) {
                    // Ambil artikel untuk dosen ini
                    $dosenArticles = $this->getScholarData($dosen->id_google_scholar);

                    if (!empty($dosenArticles)) {
                        foreach ($dosenArticles as $article) {
                            $year = $article['year'] ?? null;
                            $citations = $article['cited_by']['value'] ?? 0;

                            // Rekap per tahun
                            if ($year && isset($citationPerYear[$year])) {
                                $citationPerYear[$year] += $citations;
                            }

                            // Tambahkan artikel ke daftar
                            $articles[] = [
                                'title'       => $article['title'] ?? 'N/A',
                                'authors'     => $article['authors'] ?? 'N/A',
                                'publication' => $article['publication'] ?? 'N/A',
                                'date'        => $year,
                                'citations'   => $citations,
                                'link'        => $article['link'] ?? '#',
                            ];

                            $totalCitationsProdi += $citations;
                        }
                    }
                }

                // Hanya tambahkan Prodi jika ada artikel
                if (!empty($articles)) {
                    $articlesByProdi[$prodiName] = $articles;

                    $rekapData[] = [
                        'prodi'          => $prodiName,
                        'jumlah_dosen'   => $prodiDosens->count(),
                        'jumlah_sitasi'  => $totalCitationsProdi,
                        'T1'             => $citationPerYear[2021],
                        'T2'             => $citationPerYear[2022],
                        'T3'             => $citationPerYear[2023],
                        'T4'             => $citationPerYear[2024],
                    ];
                }
            }

            // Siapkan data untuk export ke Excel
            $sheets = [];

            // Tambahkan sheet Rekap jika ada data
            if (!empty($rekapData)) {
                $sheets[] = new RekapSheet($rekapData, $totalDosen);
            }

            // Tambahkan sheet per Prodi
            foreach ($articlesByProdi as $prodiName => $articles) {
                $sheets[] = new ProdiArticlesSheet($prodiName, $articles, $rekapData);
            }

            // Tampilkan SweetAlert untuk notifikasi sukses
            session()->flash('success', 'Export data berhasil!');

            return Excel::download(new ArticleExport($sheets), 'articles_by_prodi.xlsx');
        } catch (\Exception $e) {
            Log::error('Export gagal: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat melakukan export data.');
        }
    }
}
