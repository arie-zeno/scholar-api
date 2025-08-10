<?php

namespace App\Http\Controllers;

use App\Exports\ArticleExport;
use App\Exports\DosenExport;
use App\Http\Requests\ImportDosenRequest;
use App\Imports\DosenImport;
use App\Models\Article;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Ambil nilai filter 'prodi' dari request
        $prodiFilter = $request->get('prodi', null);

        // Ambil data prodi unik untuk dropdown filter
        $prodis = Dosen::select('prodi')->distinct()->pluck('prodi');

        // Filter dosen berdasarkan prodi jika filter diterapkan
        $dosens = Dosen::when($prodiFilter, function ($query) use ($prodiFilter) {
            $query->where('prodi', $prodiFilter);
        })->paginate(13);

        // Tampilkan view dengan data dosen dan filter
        return view('admin.dosen.index', compact('dosens', 'prodis', 'prodiFilter'));
    }

    // public function show($id)
    // {
    //     // Ambil data dosen berdasarkan ID
    //     $dosen = Dosen::findOrFail($id);

    //     // Ambil artikel dosen dengan pagination
    //     $articles = $this->getScholarData($dosen->id_google_scholar);
    //     $currentPage = request()->get('page', 1); // Halaman saat ini
    //     $perPage = 10; // Jumlah artikel per halaman
    //     $articlesCollection = collect($articles);
    //     $paginatedArticles = new \Illuminate\Pagination\LengthAwarePaginator(
    //         $articlesCollection->forPage($currentPage, $perPage),
    //         $articlesCollection->count(),
    //         $perPage,
    //         $currentPage,
    //         ['path' => request()->url(), 'query' => request()->query()]
    //     );

    //     return view('admin.dosen.show', compact('dosen', 'paginatedArticles'));
    // }

    public function getScholarData($authorId)
    {
        $apiKey = env('SERPAPI_KEY');
        $apiUrl = "https://serpapi.com/search.json?engine=google_scholar_author&author_id={$authorId}&api_key={$apiKey}";

        $response = Http::get($apiUrl);
        if ($response->successful()) {
            return $response->json()['articles'];
        }

        return [];
    }

    public function exportDosen()
    {
        return Excel::download(new DosenExport, 'dosens.xlsx');
    }

    // public function importForm()
    // {
    //     return view('admin.dosen.import');
    // }

    public function import(Request $request)  
    {  
        $request->validate([  
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',  
        ]);  
    
        try {  
            Excel::import(new DosenImport, $request->file('file'));  
            return redirect()->route('admin.dosen.index')->with('success', 'Dosen dan artikel berhasil diimpor.');  
        } catch (\Exception $e) {  
            Log::error('Import failed: ' . $e->getMessage()); // Menyimpan pesan error ke log  
            return redirect()->route('admin.dosen.index')->with('error', 'Kesalahan saat mengimpor: ' . $e->getMessage());  
        }  
    }  
}
