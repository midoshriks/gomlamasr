<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory;

    public $table = "news";
    protected $fillable = ['title_en', 'title_ar', 'content_en', 'content_ar', 'user_id', 'status'];
    public $appends = ['title', 'content'];

    public function getTitleAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getContentAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->content_ar : $this->content_en;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
