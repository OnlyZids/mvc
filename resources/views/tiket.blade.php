<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Tiket Wisata</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(120deg, #56ccf2, #2f80ed);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .ticket-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      padding: 40px;
      width: 90%;
      max-width: 500px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .ticket-card:hover {
      transform: translateY(-6px);
    }

    .ticket-title {
      font-weight: 700;
      color: #2f80ed;
      margin-bottom: 20px;
    }

    .ticket-info {
      font-size: 1.1rem;
      margin-bottom: 10px;
    }

    .btn-wisata {
      background: linear-gradient(45deg, #56ccf2, #2f80ed);
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 12px;
      padding: 10px 25px;
      margin: 10px;
      text-decoration: none;
      transition: 0.3s ease;
      display: inline-block;
    }

    .btn-wisata:hover {
      transform: scale(1.05);
      background: linear-gradient(45deg, #2f80ed, #56ccf2);
      color: white;
    }
  </style>
</head>
<body>

  <div class="ticket-card">
    <h2 class="ticket-title">🎟️ Informasi Tiket Wisata</h2>

    <p class="ticket-info">Tempat Wisata: <strong>{{ $tempat }}</strong></p>
    <p class="ticket-info">Harga Tiket: <strong>Rp {{ number_format($harga, 0, ',', '.') }}</strong></p>

    <div class="mt-4">
      <a href="{{ url('/') }}" class="btn-wisata">⬅️ Kembali</a>
      <a href="{{ url('/') }}" class="btn-wisata">🛒 Beli Tiket</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
