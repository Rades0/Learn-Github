<!DOCTYPE html>
<html>

<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <h2>Edit Post</h2>

    <a href="/posts" class="btn btn-secondary mb-3">← Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/posts/{{ $post->id }}" method="POST">
        @csrf
        @method('PUT')

        <!-- JUDUL -->
        <input name="title" class="form-control mb-2"
               value="{{ $post->title }}" placeholder="Judul">

        <!-- KONTEN -->
        <textarea name="body" class="form-control mb-2"
                  placeholder="Isi konten">{{ $post->body }}</textarea>

        <!-- KATEGORI -->
        <select name="category_id" class="form-control mb-2">
            @foreach($categories as $c)
                <option value="{{ $c->id }}"
                    {{ $post->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>

        <!-- 🔥 STATUS (FIX ERROR DI SINI) -->
        <select name="status" class="form-control mb-3">
            <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>
                Draft
            </option>
            <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>
                Published
            </option>
            <option value="archived" {{ $post->status == 'archived' ? 'selected' : '' }}>
                Archived
            </option>
        </select>

        <small class="text-muted d-block mb-3">
            Draft = tidak tampil | Published = tampil di feed
        </small>

        <button class="btn btn-success">Update</button>

    </form>

</div>

</body>

</html>