<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembelian Sepatu</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white text-secondary py-3">
                        <h6 class="mb-0">Form Pembelian Sepatu</h6>
                    </div>
                    <div class="card-body text-secondary">
                        <form action="{{ route('sepatu.proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Pembeli</label>
                                <input type="text" name="nama_pembeli" class="form-control" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No Telp/HP</label>
                                <input type="text" name="no_hp" class="form-control" placeholder="No Telp/HP" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Merk Sepatu</label>
                                <select name="merk" class="form-select" required>
                                    <option value="">-Pilih Merk-</option>
                                    <option value="Nike">Nike</option>
                                    <option value="Adidas">Adidas</option>
                                    <option value="Kickers">Kickers</option>
                                    <option value="Eiger">Eiger</option>
                                    <option value="Bucherri">Bucherri</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ukuran Sepatu</label>
                                <select name="ukuran" class="form-select" required>
                                    <option value="">-Pilih Ukuran-</option>
                                    @for($i = 32; $i <= 44; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Jumlah Beli</label>
                                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah Beli" required>
                            </div>
                            <button type="submit" class="btn btn-primary px-4">Proses</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>