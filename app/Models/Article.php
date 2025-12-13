<?php

namespace App\Models;

use App\Models\KategoriArticle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;

    protected $fillable = ['title', 'slug', 'path_file', 'views', 'kategori_artikel_id', 'author_id', 'content', 'status', 'published_at'];

    // protected $with = ['KategoriArtikel'];

    public function scopeFilter(Builder $query): void
    {
        $query->where('title', 'like', '%' . request('search') . '%');
    }

    public function KategoriArtikel(): BelongsTo
    {
        return $this->belongsTo(KategoriArticle::class, 'kategori_artikel_id');
    }

}