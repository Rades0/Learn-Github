<!DOCTYPE html>
<html>

<head>
    <title>Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2 class="text-success">✅ Register Berhasil</h2>

        <hr>

        <p><b>Nama:</b> {{ $data['name'] }}</p>
        <p><b>Email:</b> {{ $data['email'] }}</p>
        <p><b>Tanggal Lahir:</b> {{ $data['birth'] }}</p>
        <p><b>Gender:</b> {{ $data['gender'] }}</p>

        <a href="/register" class="btn btn-primary">Kembali</a>

    </div>

</body>

</html>