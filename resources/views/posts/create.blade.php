<!DOCTYPE html>
<html>

<head>
    <title>Buat Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #141e30, #243b55);
        }
    </style>
</head>

<body>

    @if(!session('login'))
        <script>
            window.location = "/login"
        </script>
    @endif

    <nav class="navbar navbar-dark navbar-custom px-3">
        <span class="navbar-brand">🚀 Blog Laravel</span>

        <div>
            <a href="/posts" class="btn btn-light btn-sm">Home</a>
            <a href="/contact" class="btn btn-warning btn-sm">Contact</a>

            @if(session('login'))
                <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
            @else
                <a href="/login" class="btn btn-info btn-sm">Login</a>
            @endif
        </div>
    </nav>

    <div class="container mt-4">

        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <b>➕ Buat Post</b>
                <a href="/posts" class="btn btn-light btn-sm">← Kembali</a>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="/posts" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-2">
                        <label>Judul Post *</label>
                        <input name="title" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Upload Gambar</label>
                        <input type="file" name="featured_image" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Kategori *</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        <div class="mb-2">
                            <label>Konten *</label>
                            <textarea name="body" class="form-control" rows="5"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Status *</label>
                            <select name="status" class="form-control">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>

                        <button class="btn btn-primary">💾 Simpan Post</button>
                        <a href="/posts" class="btn btn-secondary">Batal</a>

                </form>

            </div>
        </div>

    </div>

</body>

</html>