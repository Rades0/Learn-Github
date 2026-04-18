<!DOCTYPE html>
<html>

<head>
    <title>Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2>📩 Contact Us</h2>

        <a href="/posts" class="btn btn-secondary mb-3">← Kembali</a>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" enctype="multipart/form-data">
            @csrf

            <input name="name" class="form-control mb-2" placeholder="Nama">

            <input name="email" class="form-control mb-2" placeholder="Email">

            <input name="subject" class="form-control mb-2" placeholder="Subject">

            <textarea name="message" class="form-control mb-2" placeholder="Pesan"></textarea>

            <input type="file" name="file" class="form-control mb-2">

            <button class="btn btn-primary">Kirim</button>

        </form>

    </div>

</body>

</html>