<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aktivasi Whatsapp - {{ settings('app_name') }}</title>
  <link rel="icon" type="image/png" sizes="16x16" href="{{ $provider_share_favicon }}">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #0086C1, #004866);
      color: white;
      font-family: 'Arial', sans-serif;
    }
    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    .card-title {
      font-size: 1.8rem;
      font-weight: bold;
      color: #2e7d32;
    }
    .card-text {
      font-size: 1.1rem;
      color: #333;
    }
    .icon-success {
      font-size: 5rem;
      color: #4caf50;
    }
    .btn-login {
      margin-top: 20px;
      font-size: 1rem;
      font-weight: bold;
      background-color: #2e7d32;
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
    }
    .btn-login:hover {
      background-color: #1b5e20;
      color: white;
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center">
    <div class="card text-center">
      <div class="card-body">
        <!-- Ikon berhasil aktivasi -->
        <i class="bi bi-check-circle-fill icon-success"></i>
        <h1 class="card-title mt-3">Akun Seimbang Anda Berhasil Aktivasi</h1>
        <p class="card-text">Selamat! akun Anda telah berhasil diaktivasi.</p>
        <a href="{{ route('auth.login.show-whatsapp') }}" class="btn btn-login">Masuk ke Akun</a>
      </div>
    </div>
  </div>
  <!-- Bootstrap 5 Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>