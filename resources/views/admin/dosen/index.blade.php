@extends('admin.layouts.main')

@section('header')
    <h1 class="h2">Daftar Dosen</h1>
@endsection

@section('container')
    <form method="GET" action="{{ route('admin.dosen.index') }}" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <select name="prodi" class="form-control form-select" onchange="this.form.submit()">
                    <option value="">Semua Prodi</option>
                    @foreach ($prodis as $prodi)
                        <option value="{{ $prodi }}" {{ $prodiFilter == $prodi ? 'selected' : '' }}>
                            {{ $prodi }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>
    <table class="table table-hover">
        <thead class="align-middle">
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Nama Dosen</th>
                <th scope="col">Prodi</th>
                <th scope="col">Fakultas</th>
                <th scope="col">Artikel</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($dosens as $dosen)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dosen->nama_dosen }}</td>
                    <td>{{ $dosen->prodi }}</td>
                    <td>{{ $dosen->fakultas }}</td>
                    <td>
                        @if ($dosen->id_google_scholar !== '-')
                            <a class="btn btn-sm btn-outline-info"
                                href="{{ route('admin.dosen.show', $dosen->id) }}">Detail</a>
                        @else
                            <span class="text-muted">Tidak Tersedia</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

    <!-- Navigasi Pagination -->
    <div class="mt-3">
        {{ $dosens->links('pagination::bootstrap-5') }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                timer: 3000, // menampilkan selama 3 detik
                showConfirmButton: false // Tidak menampilkan tombol
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000, // menampilkan selama 3 detik
                showConfirmButton: false // Tidak menampilkan tombol
            });
        </script>
    @endif

    <!-- Modal -->
    <div class="modal  fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="importModalLabel">Import File</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.dosen.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="file" class="form-label">Upload File Excel/CSV</label>
                            <input type="file" name="file" id="file" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('import-export')
    <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal">Import</a>
    <a href="{{ route('admin.dosen.export') }}" class="btn btn-sm btn-outline-success">Export</a>
@endsection

@section('scripts')
    <!-- Sweet Alert -->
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

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
@endsection
