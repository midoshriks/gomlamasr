<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    use HasFactory;

    public $table = "banners";
    // protected $fillable = ['name', 'path', 'user_id', 'status'];
    // protected $guarded = [];
    protected $fillable = [
        'user_id',
        'name',
        'path',
        'status',
        'link_type',
        'link_id',
        'link_url',
        'isPublic'
    ];

    // public $appends = ['title', 'content'];
    // public $appends = ['title', 'content', 'isPublic'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visibleBanners()
    {
        return Banner::where(function ($q) {
            $q->where('user_id', $this->id)
                ->orWhere('isPublic', 1);
        })->where('status', 1);
    }
}
