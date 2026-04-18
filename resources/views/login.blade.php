<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="col-md-4 mx-auto">

            <h3 class="mb-3">🔐 Login</h3>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST">
                @csrf

                <input name="email" class="form-control mb-2" placeholder="Email">

                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-primary w-100">Login</button>

            </form>

            <div class="mt-3 text-center">
                <a href="/register">Belum punya akun? Register</a>
            </div>

        </div>

    </div>

</body>

</html>