<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wisata Probolinggo</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #56ccf2, #2f80ed);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      font-family: 'Poppins', sans-serif;
    }

    h3 {
      font-weight: 700;
      margin-bottom: 30px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
    }

    .card {
      background: white;
      color: #333;
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    }

    .card-title {
      font-weight: 600;
      color: #2f80ed;
    }

    .btn-wisata {
      background: linear-gradient(45deg, #56ccf2, #2f80ed);
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 12px;
      padding: 10px 20px;
      transition: 0.3s ease;
    }

    .btn-wisata:hover {
      background: linear-gradient(45deg, #2f80ed, #56ccf2);
      transform: scale(1.05);
    }
  </style>
</head>
<body>

  <div class="text-center">
    <h3>🌴 Selamat Datang di Tempat Wisata Probolinggo 🌄</h3>

    <div class="container mt-4">
      <div class="row justify-content-center g-4">
        <!-- Mandakaripura -->
        <div class="col-md-4">
          <div class="card text-center p-4">
            <img src="{{ asset('image/madakaripura.jpeg') }}" class="card-img-top rounded mb-3" alt="Mandakaripura">
            <h5 class="card-title">Air Terjun Madakaripura</h5>
            <p class="card-text">Nikmati keindahan alam dan kesegaran air terjun yang menakjubkan.</p>
            <a href="{{ url('/tiket/mandakaripura/30000') }}" class="btn btn-wisata">Lihat Tempat </a>
          </div>
        </div>

        <!-- Bromo -->
        <div class="col-md-4">
          <div class="card text-center p-4">
            <img src="{{ asset('image/bromo.jpg') }}"class="card-img-top rounded mb-3" alt="Bromo">
            <h5 class="card-title">Gunung Bromo</h5>
            <p class="card-text">Rasakan sensasi melihat matahari terbit dari puncak Bromo.</p>
            <a href="{{ url('/tiket/bromo/30000') }}" class="btn btn-wisata">Lihat Tempat </a>
          </div>
        </div>

        <!-- BJBR -->
        <div class="col-md-4">
          <div class="card text-center p-4">
            <img src="{{ asset('image/bjbr.jpeg') }}" class="card-img-top rounded mb-3" alt="BJBR">
            <h5 class="card-title">BJBR Probolinggo</h5>
            <p class="card-text">Nikmati wisata hutan bakau dan spot foto estetik di BJBR.</p>
            <a href="{{ url('/tiket/bjbr/30000') }}" class="btn btn-wisata">Lihat Tempat </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
