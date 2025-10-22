<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Ubah Harga Produk</title>
    
    <style>
        /* Menambahkan sedikit kustomisasi untuk nuansa "biru langit" */
        body {
            /* Menggunakan kelas 'bg-info-subtle' dari Bootstrap 5.3 
               untuk background biru muda (mirip biru langit) */
            background-color: #f0f8ff; /* AliceBlue, alternatif jika bg-info-subtle tidak ada */
        }
    </style>
</head>
<body class="bg-info-subtle"> <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                
                <div class="card shadow-lg border-info">
                    
                    <div class="card-header bg-info text-white text-center">
                        <h2 class="mb-0">Form Ubah Harga Produk</h2>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <div class="mb-3">
                            <p class="mb-1"><strong>Nama Produk:</strong> Laptop ASUS</p>
                            <p class="mb-1"><strong>Kategori:</strong> Elektronik</p>
                            <p class="mb-3"><strong>Harga Saat Ini:</strong> 
                                <span class="badge text-bg-info fs-6">Rp5.000.000</span>
                            </p>
                        </div>

                        <hr class="my-3"> <form action="/produk/update-harga" method="POST">
                            @csrf
                            @method('PATCH')
                            
                            <div class="mb-3">
                                <label for="hargaBaru" class="form-label fs-5">Harga Baru:</label>
                                <input type="number" name="harga" id="hargaBaru" class="form-control form-control-lg" value="5000000" required>
                            </div>
                            
                            <div class="d-grid"> <button type="submit" class="btn btn-info btn-lg text-white">
                                    Perbarui Harga
                                </button>
                            </div>
                        </form>
                        
                    </div> </div> </div> </div> </div> </body>
</html>