@extends('admin.layouts.main')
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

<style>
    /* Animasi loading sederhana */
    .loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .loading-overlay.show {
        display: flex;
    }

    .loading-overlay .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

@section('header')
    <h1 class="h2">Rekap Data</h1>
@endsection
@section('import-export')
    {{-- <a href="#" class="btn btn-sm btn-outline-secondary">Import</a> --}}
    <a href="articles/export" class="btn btn-sm btn-success">Export</a>
@endsection
@section('container')
    <div class="row gy-5 my-4 justify-content-evenly">
        <div class="px-0 col-sm-11 shadow rounded">
            <div class="rounded-top-2 py-3" style="background-color: #4e1f9e">
                <h3 class="text-center text-light">Jumlah Dosen</h3>
            </div>
            <canvas id="chartDosen"></canvas>
        </div>

        <div class="px-0 col-sm-11 shadow rounded">
            <div class="rounded-top-2 py-3" style="background-color: #4e1f9e">
                <h3 class="text-center text-light">Jumlah Sitasi</h3>
            </div>
            <canvas id="chartDosenBar"></canvas>
        </div>

    </div>




    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('chartDosen');
        const ctx2 = document.getElementById('chartDosenBar');
        const prodiLabel = {!! json_encode($chart['prodi']) !!}
        const jmlDosen = {!! json_encode($chart['jumlah_dosen']) !!}
        const jmlSitasi = {!! json_encode($chart['jumlah_sitasi']) !!}

        new Chart(ctx, {

            type: 'bar',
            data: {
                labels: prodiLabel,
                datasets: [{
                    label: 'Jumlah Dosen',
                    data: jmlDosen,
                    backgroundColor: ['#4e1f9e7d'],
                    borderColor: ['#4e1f9e'],
                    borderWidth: 2
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14 // Ukuran font label
                            },
                            padding: 20
                        },
                    },
                },
                layout: {
                    padding: {
                        top: 30, // Tambahkan ruang di atas chart
                        bottom: 10 // Tambahkan ruang di bawah chart (antar chart dan label)
                    },
                },
            }
        });

        new Chart(ctx2, {

            type: 'line',
            data: {
                labels: prodiLabel,
                datasets: [{
                    label: 'Jumlah Sitasi',
                    data: jmlSitasi,
                    backgroundColor: ['#4e1f9e7d'],
                    borderColor: ['#4e1f9e'],
                    borderWidth: 2
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14 // Ukuran font label
                            },
                            padding: 20
                        },
                    },
                },
                layout: {
                    padding: {
                        top: 30, // Tambahkan ruang di atas chart
                        bottom: 10 // Tambahkan ruang di bawah chart (antar chart dan label)
                    },
                },
            }
        });
    </script>
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    <script>
        // Menangkap tombol Import dan Export
        
        // document.querySelectorAll('a[href="articles/export"]').forEach(button => {
        //     button.addEventListener('click', function(event) {
        //         const loadingOverlay = document.getElementById('loadingOverlay');
        //         loadingOverlay.classList.add('show'); // Menampilkan overlay

        //         // Tambahkan timeout jika diperlukan
        //         setTimeout(() => {
        //             loadingOverlay.classList.remove('show'); // Sembunyikan jika export selesai
        //         }, 5000); // Simulasi 5 detik
        //     });
        // });

        
    </script>
@endsection
