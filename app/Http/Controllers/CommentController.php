<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    /**
     * SIMPAN KOMENTAR (status pending)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'author_name' => 'required|max:100',
            'author_email' => 'required|email',
            'content' => 'required|min:3'
        ]);

        // 🔥 default pending
        $data['status'] = 'pending';

        Comment::create($data);

        return back()->with('success', 'Komentar dikirim, menunggu persetujuan admin');
    }

    /**
     * APPROVE KOMENTAR
     */
    public function approve($id)
{
    $comment = Comment::findOrFail($id);
    $comment->update(['is_approved' => true]);

    return back();
}

    /**
     * HAPUS KOMENTAR
     */
    public function destroy($id)
    {
        Comment::findOrFail($id)->delete();

        return back()->with('success', 'Komentar berhasil dihapus');
    }
}