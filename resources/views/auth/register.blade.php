<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SewaKos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .card-register {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .register-header {
            background: #198754;
            /* Hijau untuk kesan 'Daftar/Success' */
            padding: 30px;
            color: white;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #eee;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #198754;
        }

        .btn-register {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: #198754;
            border: none;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #157347;
            transform: translateY(-2px);
        }

        .role-option {
            background: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
            display: inline-block;
            width: 48%;
            text-align: center;
            transition: 0.3s;
        }

        input[type="radio"]:checked+.role-option {
            background: #e9ecef;
            border-color: #198754;
            color: #198754;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card card-register">
                    <div class="register-header">
                        <h3 class="fw-bold mb-0">Daftar Akun</h3>
                        <p class="small mb-0">Bergabunglah dengan komunitas SewaKos</p>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold d-block text-center mb-3">Daftar Sebagai:</label>
                                <div class="d-flex flex-column gap-2">
                                    <div class="w-100">
                                        <input type="radio" name="role" value="pembeli" class="btn-check" id="role2" checked required>
                                        <label class="btn btn-outline-success w-100 rounded-pill py-2" for="role2">
                                            <i class="bi bi-person me-1"></i> Saya ingin cari kos (Penyewa)
                                        </label>
                                    </div>

                                    <div class="text-center my-2">
                                        <small class="text-muted">Atau</small>
                                    </div>

                                    <a href="https://wa.me/6289662197949?text={{ urlencode("Halo Admin SewaKos, saya ingin mendaftar sebagai Penyedia Kos.\n\nBerikut data diri saya:\n- Nama Lengkap:\n- No. HP:\n- Alamat:\n- Nama Kos:\n- Lokasi Kos:\n\nMohon bantuannya untuk dibuatkan akun. Terima kasih.") }}"
                                        target="_blank"
                                        class="btn btn-outline-secondary w-100 rounded-pill py-2">
                                        <i class="bi bi-whatsapp me-1"></i> Daftar Sebagai Pemilik (Hubungi Admin)
                                    </a>
                                    <p class="text-center x-small text-muted mt-2" style="font-size: 0.7rem;">
                                        *Pendaftaran pemilik kos memerlukan verifikasi identitas oleh tim Admin kami.
                                    </p>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-register w-100 text-white">Buat Akun Sekarang</button>
                        </form>

                        <div class="mt-4 text-center">
                            <p class="small text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-success">Login di sini</a></p>
                            <a href="/" class="small text-decoration-none text-muted">← Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 999;">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%2C%20saya%20butuh%20bantuan%20mengenai%20SewaKos"
            class="btn btn-success rounded-circle shadow-lg p-3 d-flex align-items-center justify-content-center"
            style="width: 60px; height: 60px;"
            target="_blank">
            <i class="bi bi-chat-dots-fill fs-3"></i>
        </a>
    </div>


    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function(e) {
            // Toggle tipe input antara password dan text
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            // Toggle ikon antara mata terbuka dan tertutup
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    </script>
</body>

</html>