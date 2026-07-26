<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    use HasFactory;

    protected $table = 'news_articles';

    protected $fillable = [
        'country_id',
        'title',
        'description',
        'content',
        'source',
        'source_name',
        'author',
        'url',
        'article_url',
        'image_url',
        'sentiment',
        'published_at',
        'status',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * The URL to open when the user clicks "Read Article".
     * Prefers article_url (direct source link) over legacy url.
     */
    public function getReadUrlAttribute(): ?string
    {
        return $this->article_url ?: $this->url ?: null;
    }

    /**
     * Display name of the source.
     * Prefers source_name over legacy source field.
     */
    public function getSourceDisplayAttribute(): string
    {
        return $this->source_name ?: $this->source ?: __('news.unknown_source');
    }
}
