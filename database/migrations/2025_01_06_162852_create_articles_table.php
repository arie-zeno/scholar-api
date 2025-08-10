<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id(); // Primary key  
            $table->unsignedBigInteger('dosen_id'); // Foreign key ke tabel dosen  
            $table->string('title'); // Judul artikel  
            $table->text('authors')->nullable(); // Penulis artikel  
            $table->string('publication')->nullable(); // Nama publikasi  
            $table->year('year')->nullable(); // Tahun publikasi  
            $table->unsignedInteger('cited_by')->default(0); // Jumlah sitasi  
            $table->string('link')->nullable(); // Tautan ke artikel  
            $table->string('citation_id')->nullable(); // Menambahkan citation_id  

            $table->timestamps(); // Kolom timestamps (created_at & updated_at)  

            // Menambahkan foreign key constraint (opsional, sesuaikan jika tabel dosen ada)  
            // $table->foreign('dosen_id')->references('id')->on('dosens')->onDelete('cascade');  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
