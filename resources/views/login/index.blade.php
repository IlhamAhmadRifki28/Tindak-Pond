<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tindak Pond | {{ $title ?? 'Login' }}</title>

    <link href="{{ asset('bootstrap-5.3.8-examples/assets/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        /* CSS Tambahan HANYA untuk Background Image */
        body {
            /* Ganti 'background.jpg' dengan nama file gambar Anda */
            background-image: url("{{ asset('img/background.png') }}"); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>

<body class="d-flex align-items-center py-4 vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                
                <div class="card border-0 shadow-lg rounded-4 bg-white bg-opacity-90">
                    <div class="card-body p-4 p-sm-5">
                        
                        <div class="text-center mb-4">
                            <img src="/img/Logo Tindak hitam.png" width="80" class="mb-3">
                            <h4 class="fw-bold">Silahkan Login</h4>
                            <p class="text-muted small">Masuk ke aplikasi Tindak Pond</p>
                        </div>

                        <form action="/login" method="POST">
                            @csrf

                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3" id="floatingInput" placeholder="name@example.com" required>
                                <label for="floatingInput"><i class="bi bi-envelope me-1"></i> Email</label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" name="password" class="form-control rounded-3" id="floatingPassword" placeholder="Password" required>
                                <label for="floatingPassword"><i class="bi bi-lock me-1"></i> Password</label>
                            </div>

                            <button class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm" type="submit">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </button>

                            <div class="text-center mt-4">
                                <small class="text-muted">Belum punya akun?</small><br>
                                <a href="/register" class="text-decoration-none fw-semibold">
                                    Registrasi Sekarang <i class="bi bi-arrow-right-short"></i>
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap-5.3.8-examples/assets/dist/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>