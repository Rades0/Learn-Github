<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Post;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    protected static function booted()
    {
        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name);
            }
        });
    }

    /**
     * Relasi many-to-many ke Post
     */
    public function posts()
    {
        return $this->belongsToMany(Post::class)->withTimestamps();
    }

    /**
     * Mendapatkan post yang sudah published
     */
    public function publishedPosts()
    {
        return $this->posts()->published();
    }

    /**
     * Scope: tag populer (berdasarkan jumlah post)
     */
    public function scopePopular($query)
    {
        return $query->withCount('posts')
                     ->orderBy('posts_count', 'desc');
    }
}