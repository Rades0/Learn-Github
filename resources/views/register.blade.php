<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="col-md-6 mx-auto">

            <h2 class="mb-4">📝 Register</h2>

            @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST">
                @csrf

                <input name="name" class="form-control mb-2" placeholder="Nama">

                <input name="email" class="form-control mb-2" placeholder="Email">

                <input type="password" name="password" class="form-control mb-2" placeholder="Password">

                <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Konfirmasi Password">

                <button class="btn btn-success w-100">Register</button>

            </form>

            <div class="mt-3 text-center">
                <a href="/login">Sudah punya akun? Login</a>
            </div>

        </div>

    </div>

</body>

</html>