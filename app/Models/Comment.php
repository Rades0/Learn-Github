<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Post;
use App\Models\User;

class Comment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'post_id',
        'author_name',
        'author_email',
        'content',
        'is_approved'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    /**
     * Relasi ke Post
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Relasi ke User (optional)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: komentar yang disetujui
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope: komentar pending
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    /**
     * Method: approve komentar
     */
    public function approve()
    {
        $this->update(['is_approved' => true]);
        return $this;
    }
}