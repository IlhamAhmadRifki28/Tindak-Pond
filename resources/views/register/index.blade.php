<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tindak Pond | {{ $title ?? 'Register' }}</title>

    <link href="{{ asset('bootstrap-5.3.8-examples/assets/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        /* CSS untuk Background Image (Sama seperti Login) */
        body {
            /* Ganti 'background.jpg' dengan nama file gambar Anda */
            background-image: url("{{ asset('img/background.png') }}"); 
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed; /* Agar background tetap saat scroll jika form panjang */
        }
    </style>
</head>

<body class="d-flex align-items-center py-4 vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card border-0 shadow-lg rounded-4 bg-white bg-opacity-90">
                    <div class="card-body p-4 p-sm-5">
                        
                        <div class="text-center mb-4">
                            <img src="/img/Logo Tindak hitam.png" width="80" class="mb-3">
                            <h4 class="fw-bold">Form Registrasi</h4>
                            <p class="text-muted small">Buat akun baru Tindak Pond</p>
                        </div>

                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <div class="form-floating mb-3">
                                <input type="text" name="nama" class="form-control rounded-3 @error('nama') is-invalid @enderror" 
                                       id="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                                <label for="nama"><i class="bi bi-person me-1"></i> Nama Lengkap</label>
                                @error('nama') 
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" name="username" class="form-control rounded-3 @error('username') is-invalid @enderror" 
                                       id="username" placeholder="Username" value="{{ old('username') }}" required>
                                <label for="username"><i class="bi bi-at me-1"></i> Username</label>
                                @error('username') 
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                                       id="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                                <label for="email"><i class="bi bi-envelope me-1"></i> Email address</label>
                                @error('email') 
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" 
                                       id="password" placeholder="Password" required>
                                <label for="password"><i class="bi bi-lock me-1"></i> Password</label>
                                @error('password') 
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm" type="submit">
                                <i class="bi bi-person-plus me-1"></i> Register
                            </button>

                            <div class="text-center mt-4">
                                <small class="text-muted">Sudah punya akun?</small><br>
                                <a href="/login" class="text-decoration-none fw-semibold">
                                    Login di sini <i class="bi bi-arrow-right-short"></i>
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