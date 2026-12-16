
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Absensi Bhinneka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow border-0 rounded-4 p-4" style="max-width:450px;width:100%">

        <div class="text-center mb-4">
            <h3 class="text-primary fw-bold">Lupa Password?</h3>
            <p class="text-muted">
                Masukkan email yang kamu gunakan saat registrasi.
                Kami akan mengirimkan link untuk mengatur ulang password.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Terdaftar</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="contoh@gmail.com"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <button class="btn btn-primary w-100">
                Kirim Link Reset Password
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>

    </div>

</div>

</body>
</html>
