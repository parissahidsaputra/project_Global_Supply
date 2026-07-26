<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnalysisArticle extends Model
{
    use HasFactory;

    protected $table = 'analysis_articles';

    protected $fillable = [
        'title', 'category', 'country_id', 'summary',
        'content', 'image', 'status', 'created_by',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
