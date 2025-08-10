<?php

use App\Exports\ArticleExport;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\ScholarController;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/scholar', [ScholarController::class, 'view'])->name('scholar.view');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dosens', [AdminController::class, 'index'])->name('dosen.index');
    Route::get('dosen/{id}', [AdminController::class, 'show'])->name('dosen.show');
    Route::get('export-dosen', [AdminController::class, 'exportDosen'])->name('dosen.export');
    Route::get('dosens/import', [AdminController::class, 'importForm'])->name('dosen.importForm');
    Route::post('dosens/import', [AdminController::class, 'import'])->name('dosen.import');

    // Route::get('articles', [AdminController::class, 'articleIndex'])->name('articles.index');
    Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('articles/export', [ArticleController::class, 'export'])->name('articles.export');

    Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
    // Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');


});
Route::get('/', [RekapController::class, 'index'])->name('rekap.index');

