<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian Sepatu</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-secondary">Struk Pembelian Sepatu</h6>
                        <a href="{{ route('sepatu.form') }}" class="btn btn-info btn-sm text-white rounded-pill px-3 fw-bold" style="background-color: #17a2b8; border: none;">Kembali ke Form</a>
                    </div>
                    <div class="card-body text-secondary p-4">
                        <table class="table table-borderless table-striped mb-0">
                            <tr>
                                <td width="35%" class="fw-bold">Nama Pembeli</td>
                                <td width="5%">:</td>
                                <td>{{ $sepatu->nama_pembeli }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">No telp/HP</td>
                                <td>:</td>
                                <td>{{ $sepatu->no_hp }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Merk Sepatu</td>
                                <td>:</td>
                                <td>{{ $sepatu->merk }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Ukuran Sepatu</td>
                                <td>:</td>
                                <td>{{ $sepatu->ukuran }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Harga</td>
                                <td>:</td>
                                <td>{{ $harga }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jumlah Beli</td>
                                <td>:</td>
                                <td>{{ $sepatu->jumlah }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Total Harga</td>
                                <td>:</td>
                                <td>{{ $total }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>