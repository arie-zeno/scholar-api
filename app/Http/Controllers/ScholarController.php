<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScholarController extends Controller
{
    public function view()
    {
        $apiResponse = $this->getScholarData();

        // Pass data to the view
        return view('scholar.index', ['data' => $apiResponse]);
    }
    
    public function getScholarData()
    {
        try {
            // Mendapatkan API key dan Author ID dari environment
            $apiKey = env('SERPAPI_KEY');
            $authorId = env('SERPAPI_AUTHOR_ID');

            // URL API SerpAPI
            $apiUrl = "https://serpapi.com/search.json?engine=google_scholar_author&author_id={$authorId}&api_key={$apiKey}";

            // Permintaan ke SerpAPI
            $response = Http::get($apiUrl);

            // Memeriksa apakah data berhasil didapatkan
            if ($response->successful()) {
                $data = $response->json();

                // Memformat data
                // $formattedData = [
                //     'author' => [
                //         'name' => $data['author']['name'] ?? 'N/A',
                //         'affiliations' => $data['author']['affiliations'] ?? 'N/A',
                //         'email' => $data['author']['email'] ?? 'N/A',
                //     ],
                //     'cited_by' => [
                //         'table' => $data['cited_by']['table'] ?? [],
                //     ],
                //     'articles' => collect($data['articles'])->map(function ($article) {
                //         return [
                //             'title' => $article['title'] ?? 'N/A',
                //             'authors' => $article['authors'] ?? 'N/A',
                //             'year' => $article['year'] ?? 'N/A',
                //             'publication' => $article['publication'] ?? 'N/A',
                //             'cited_by' => [
                //                 'value' => $article['cited_by']['value'] ?? 0,
                //                 'serpapi_link' => $article['cited_by']['serpapi_link'] ?? '',
                //             ],
                //             'link' => $article['link'] ?? '',
                //         ];
                //     }),
                // ];

                // return response()->json($formattedData);
                return $data;
            }

            // Jika gagal
            return response()->json(['error' => 'Failed to fetch data from SerpAPI'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
