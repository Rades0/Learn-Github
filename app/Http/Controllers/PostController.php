<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * LIST POST
     */
    public function index(Request $request)
    {
        $query = Post::with('category', 'comments');

        // search
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // filter kategori
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // sorting
        if ($request->sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $posts = $query->get();
        $categories = Category::all();

        return view('posts.index', compact('posts', 'categories'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    /**
     * SIMPAN POST
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:5',
            'slug' => 'nullable|unique:posts,slug',
            'body' => 'required|min:10',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required'
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (empty($data['excerpt'])) {
            $data['excerpt'] = Str::limit(strip_tags($data['body']), 100);
        }

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('posts', $filename, 'public');

            $data['featured_image'] = $path;
        }

        Post::create($data);

        return redirect('/posts')->with('success', 'Post berhasil dibuat');
    }

    /**
     * DETAIL POST
     */
    public function show($id)
    {
        $post = Post::with('comments', 'category')->findOrFail($id);

        return view('posts.show', compact('post'));
    }

    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();

        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * UPDATE POST
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|min:5',
            'slug' => 'nullable|unique:posts,slug,' . $post->id,
            'body' => 'required|min:10',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required'
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('posts', $filename, 'public');

            $data['featured_image'] = $path;
        }

        $post->update($data);

        return redirect('/posts')->with('success', 'Berhasil update');
    }

    /**
     * HAPUS POST
     */
    public function destroy($id)
    {
        Post::findOrFail($id)->delete();

        return redirect('/posts')->with('success', 'Post berhasil dihapus');
    }
}