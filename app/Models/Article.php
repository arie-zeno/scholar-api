<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    protected $fillable = [
        'dosen_id',
        'title',
        'authors',
        'publication',
        'year',
        'cited_by',
        'link',
    ];

    // Relasi ke model Dosen  
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
