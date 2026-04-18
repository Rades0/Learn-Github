<?php  

namespace App\Models;  

use Illuminate\Database\Eloquent\Model;  
use Illuminate\Database\Eloquent\SoftDeletes;  
use Illuminate\Support\Str;  
use App\Models\Post;

class Category extends Model  
{  
    use SoftDeletes;  

    protected $fillable = [  
        'name',  
        'slug',  
        'description',  
        'color',  
        'is_active'  
    ];  

    protected $casts = [  
        'is_active' => 'boolean',  
    ];  

    protected static function booted()  
    {  
        static::creating(function ($category) {  
            if (empty($category->slug)) {  
                $category->slug = Str::slug($category->name);  
            }  
        });  
    }  

    /**
     * Relasi: category memiliki banyak post
     */
    public function posts()  
    {  
        return $this->hasMany(Post::class);  
    }  

    /**
     * Post yang sudah published
     */
    public function publishedPosts()
    {
        return $this->posts()->published();
    }

    /**
     * Jumlah post published
     */
    public function getPublishedCountAttribute()
    {
        return $this->publishedPosts()->count();
    }

    /**
     * Scope kategori aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope kategori populer
     */
    public function scopeWithMostPosts($query)
    {
        return $query->withCount('posts')
                     ->orderBy('posts_count', 'desc');
    }
}