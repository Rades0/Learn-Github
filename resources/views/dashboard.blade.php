<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard Penulis</h1>

<p>Total Post: {{ $totalPosts }}</p>
<p>Published: {{ $published }}</p>
<p>Draft: {{ $draft }}</p>
<p>Total Views: {{ $views }}</p>
<p>Total Komentar: {{ $comments }}</p>

<h3>Post Terbaru</h3>
<ul>
@foreach($latestPosts as $post)
    <li>{{ $post->title }}</li>
@endforeach
</ul>

</body>
</html>