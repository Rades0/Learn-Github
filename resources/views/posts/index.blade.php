@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">Daftar Post</h3>

    @forelse($posts as $post)

        <div class="card mb-3 p-3">

            <h4>{{ $post->title }}</h4>

            <p>{{ $post->excerpt }}</p>

            <p>
                Kategori: {{ $post->category->name ?? '-' }}
            </p>

            <p>
                Jumlah Komentar: {{ $post->comments->count() }}
            </p>

            <a href="/posts/{{ $post->id }}" class="btn btn-primary">
                Lihat Detail
            </a>

        </div>

    @empty

        <p>Tidak ada post</p>

    @endforelse

</div>
@endsection