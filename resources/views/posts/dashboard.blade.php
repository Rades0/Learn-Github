<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1 class="mb-4">📊 Dashboard</h1>

        <a href="/posts" class="btn btn-secondary mb-3">← Kembali</a>

        <div class="row">

            <div class="col-md-4">
                <div class="card p-3 mb-3 shadow">
                    <h5>Post per Kategori</h5>
                    @foreach($postsPerCategory as $c)
                    <p>{{ $c->name }}: {{ $c->posts_count }}</p>
                    @endforeach
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 mb-3 shadow">
                    <h5>Post Terpopuler</h5>
                    @foreach($popularPosts as $p)
                    <p>{{ $p->title }} ({{ $p->views }} views)</p>
                    @endforeach
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 mb-3 shadow">
                    <h5>Post Terbaru</h5>
                    @foreach($latestPosts as $p)
                    <p>{{ $p->title }}</p>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

</body>

</html>