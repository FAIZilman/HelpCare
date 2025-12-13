<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriArticle extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriArticleFactory> */
    use HasFactory;

    protected $fillable = ['nama_kategori', 'slug_kategori', 'deskripsi_kategori'];

    // protected $with = 'ShowArtikels';


    public function ShowArtikels(): HasMany
    {
        return $this->hasMany(Article::class, 'kategori_artikel_id');
    }
}