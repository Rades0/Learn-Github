<!DOCTYPE html>
<html>

<head>
    <title>Admin Komentar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #141e30, #243b55);
        }

        .comment-card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

{{-- 🔐 PROTECT --}}
@if(!session('login'))
<script>window.location = "/login"</script>
@endif

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-dark navbar-custom px-3">
    <span class="navbar-brand">⚙️ Admin Panel</span>

    <div>
        <a href="/posts" class="btn btn-light btn-sm">Posts</a>
        <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-3">💬 Manajemen Komentar</h3>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($comments as $comment)
        <div class="card comment-card p-3 mb-3 shadow-sm">

            <div class="d-flex justify-content-between">

                <div>
                    <b>{{ $comment->author_name }}</b><br>
                    <small class="text-muted">{{ $comment->author_email }}</small><br>
                    <small class="text-muted">
                        Post ID: {{ $comment->post_id }}
                    </small>
                </div>

                <div>
                    {{-- STATUS BADGE --}}
                    @if($comment->status == 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @else
                        <span class="badge bg-success">Approved</span>
                    @endif
                </div>

            </div>

            <hr>

            <p>{{ $comment->content }}</p>

            <div class="d-flex gap-2">

                {{-- APPROVE --}}
                @if($comment->status == 'pending')
                    <form action="/comments/{{ $comment->id }}/approve" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm">
                            ✅ Approve
                        </button>
                    </form>
                @endif

                {{-- DELETE --}}
                <form action="/comments/{{ $comment->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus komentar ini?')">
                        ❌ Hapus
                    </button>
                </form>

            </div>

        </div>
    @empty
        <div class="alert alert-info">Belum ada komentar</div>
    @endforelse

</div>

</body>

</html>