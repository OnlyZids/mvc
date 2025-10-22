<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Edit Produk</title>
    
    <style>
        /* Opsi fallback jika bg-info-subtle tidak ada di versi BS Anda */
        body {
            background-color: #f0f8ff; /* AliceBlue */
        }
    </style>
</head>
<body class="bg-info-subtle"> <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-lg border-info">
                    
                    <div class="card-header bg-info text-white text-center">
                        <h2 class="mb-0">Form Edit Produk</h2>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <form action="/produk/update" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="namaProduk" class="form-label fw-bold">Nama Produk:</label>
                                <input type="text" name="nama" id="namaProduk" class="form-control form-control-lg" value="Laptop Lama" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="hargaProduk" class="form-label fw-bold">Harga Produk:</label>
                                <input type="number" name="harga" id="hargaProduk" class="form-control form-control-lg" value="5000000" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="kategoriProduk" class="form-label fw-bold">Kategori:</label>
                                <select name="kategori" id="kategoriProduk" class="form-select form-select-lg">
                                    <option value="Elektronik" selected>Elektronik</option>
                                    <option value="Makanan">Makanan</option>
                                    <option value="Minuman">Minuman</option>
                                </select>
                            </div>
                            
                            <div class="d-grid mt-4"> <button type="submit" class="btn btn-info btn-lg text-white">
                                    Perbarui Data
                                </button>
                            </div>
                        </form>
                        
                    </div> </div> </div> </div> </div> </body>
</html>