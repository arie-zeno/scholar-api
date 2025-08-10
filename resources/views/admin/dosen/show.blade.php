@extends('admin.layouts.main')

@section('header')
    <h1 class="h2">{{ $dosen->nama_dosen }}</h1>
@endsection

@section('container')

    <h3>Artikel</h3>
    <table class="table table-hover">
        <thead class="align-middle">
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Publikasi</th>
                <th>Tahun</th>
                <th>Jumlah Sitasi</th>
                <th>Link</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paginatedArticles as $article)
                <tr>
                    <td>{{ $article['title'] }}</td>
                    <td>{{ $article['authors'] }}</td>
                    <td>{{ $article['publication'] }}</td>
                    <td>{{ $article['year'] }}</td>
                    <td>{{ $article['cited_by']['value'] }}</td>
                    <td><a href="{{ $article['link'] }}" target="_blank">Link</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div>
        {{ $paginatedArticles->links('pagination::bootstrap-5') }}
    </div>
@endsection
