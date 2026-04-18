<!DOCTYPE html>
<html>

<head>
    <title>Detail Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #141e30, #243b55);
        }

        .post-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
        }

        .comment-box {
            background: white;
            border-radius: 10px;
            padding: 10px;
        }
    </style>
</head>

<body>

    {{-- 🔐 PROTECT --}}
    @if(!session('login'))
        <script>window.location = "/login"</script>
    @endif

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark navbar-custom px-3">
        <span class="navbar-brand">🚀 Blog Laravel</span>

        <div>
            <a href="/posts" class="btn btn-light btn-sm">Home</a>
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">

        <a href="/posts" class="btn btn-secondary mb-3">← Kembali</a>

        <!-- POST -->
        <div class="card shadow p-4 mb-4">

            @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" class="post-img mb-3">
            @endif

            <h2>{{ $post->title }}</h2>

            <p class="text-muted">
                {{ $post->category->name ?? '-' }} |
                {{ $post->created_at->format('d M Y') }}
            </p>

            <hr>

            <p>{!! nl2br(e($post->body)) !!}</p>

        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- 💬 FORM KOMENTAR -->
        <div class="card p-3 mb-3 shadow-sm">
            <h5>💬 Tambah Komentar</h5>

            {{-- 🔥 FIX 419 ADA DI SINI --}}
            <form action="/comments" method="POST">
                @csrf

                <input type="hidden" name="post_id" value="{{ $post->id }}">

                <input type="text" name="author_name" class="form-control mb-2" placeholder="Nama kamu" required>

                <input type="email" name="author_email" class="form-control mb-2" placeholder="Email kamu" required>

                <textarea name="content" class="form-control mb-2" placeholder="Tulis komentar..." required></textarea>

                <button class="btn btn-primary btn-sm">Kirim</button>
            </form>
        </div>

        <!-- 💬 LIST KOMENTAR -->
        <div class="card p-3 shadow-sm">
            <h5>💬 Komentar</h5>

            @forelse($post->comments->where('status', 'approved') as $comment)
                <div class="comment-box mb-2 border">

                    <div class="d-flex justify-content-between">
                        <div>
                            <b>{{ $comment->author_name }}</b><br>
                            <small class="text-muted">{{ $comment->author_email }}</small>
                        </div>

                        <form action="/comments/{{ $comment->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus komentar?')">X</button>
                        </form>

                        <form action="/posts/{{ $post->id }}/like" method="POST">
                            @csrf
                            <button type="submit">
                                👍 Like ({{ $post->likes->count() }})
                            </button>
                        </form>
                    </div>

                    <small class="text-muted">
                        {{ $comment->created_at->diffForHumans() }}
                    </small>

                    <p class="mb-0">{{ $comment->content }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada komentar</p>
            @endforelse

        </div>

    </div>

</body>

</html>