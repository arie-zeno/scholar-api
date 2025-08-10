@extends('admin.layouts.main')  
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  

@if (session('success'))  
    <script>  
        Swal.fire({  
            icon: 'success',  
            title: 'Berhasil',  
            text: '{{ session('success') }}',  
            timer: 3000,  
            showConfirmButton: false  
        });  
    </script>  
@endif  

@section('header')  
    <h1 class="h2">Daftar Artikel Dosen</h1>  
@endsection  

@section('container')  
<form method="GET" action="{{ route('admin.articles.index') }}" class="mb-3">  
    <div class="row">  
        <div class="col-md-4">  
            <select name="prodi" class="form-control form-select" onchange="this.form.submit()">  
                <option value="">Semua Prodi</option>  
                @foreach ($prodis as $prodi)  
                    <option value="{{ $prodi }}" {{ $prodiFilter == $prodi ? 'selected' : '' }}>{{ $prodi }}</option>  
                @endforeach  
            </select>  
        </div>  
    </div>  
</form>  

<table class="table table-responsive table-hover">  
    <thead class="align-middle">  
        <tr>  
            <th>Judul Artikel</th>  
            <th>Penulis</th>  
            <th>Publikasi</th>  
            <th>Tanggal Terbit</th>  
            <th>Jumlah Sitasi</th>  
            <th>Link</th>  
        </tr>  
    </thead>  
    <tbody>  
        @foreach ($articles as $article) <!-- Pastikan data artikel diambil dari database -->  
            <tr>  
                <td>{{ $article->title }}</td>  
                <td>{{ $article->authors }}</td>  
                <td>{{ $article->publication }}</td>  
                <td>{{ $article->year }}</td>  
                <td>{{ $article->cited_by }}</td>  
                <td>  
                    <a href="{{ $article->link }}" target="_blank" class="btn btn-sm btn-primary">Lihat</a>  
                </td>  
            </tr>  
        @endforeach  
    </tbody>  
</table>  

<!-- Tambahkan navigasi paginasi jika Anda ingin -->  
<div>  
    {{ $articles->links('pagination::bootstrap-5') }}  
</div>  
@endsection  

@section('import-export')  
<a href="articles/export" class="btn btn-sm btn-success">Export</a>  
@endsection