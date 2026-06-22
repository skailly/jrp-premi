<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JRP System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
        }

        .left-side {
            background: linear-gradient(rgba(17, 91, 171, 0.8), rgba(7, 84, 167, 0.8)),
                        url('https://reliance-life.co.id/storage/news-image/x71YtSDA06qKqttnSpiDj3A44LhOmly0c95x9JBI.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px;
        }

        .right-side {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .login-logo {
            display: block;
            margin: -40px auto 10px auto;
            max-width: 200px;
            height: auto;
        }

        .login-title {
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .login-subtitle {
            margin-bottom: 18px;
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row vh-100">
        <div class="col-md-7 left-side d-flex flex-column justify-content-center">
            <h1 class="fw-bold">JRP Premi Calculator and Management</h1>
            <p>Melakukan perhitungan dan manajemen premi dengan efektif melalui sistem terintegrasi.</p>

            <br><br>
            <h5><b>VISI</b></h5>
            <p>"Menjadi perusahaan asuransi terkemuka di Indonesia"</p>

            <h5><b>MISI</b></h5>
            <p>"Menyediakan produk tepat guna dengan pelayanan prima"</p>
        </div>

        <div class="col-md-5 right-side">
            <div class="login-box text-center">
                <img src="{{ asset('images/logo-jrp.png') }}" alt="logo-jrp" class="login-logo">

                <h3 class="login-title mb-1">Selamat Datang</h3>
                <p class="login-subtitle mb-4">Silakan login untuk masuk</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3 text-start">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="karyawan" {{ old('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                            <option value="pimpinan" {{ old('role') == 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>