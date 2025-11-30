<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body text-center">
            <h3>Selamat datang, {{ session('name') }}!</h3>

            <a href="/logout" class="btn btn-danger mt-3">Logout</a>
        </div>
    </div>

</div>

</body>
</html>
