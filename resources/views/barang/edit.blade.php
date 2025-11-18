<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <div class="container py-5">
        <h3 class="mb-4">Edit Data Barang</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('barang.update', $barang->kode_barang) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Kode barang</label>
                        <input type="text" class="form-control" value="{{ $barang->kode_barang }}" >
                        <input type="hidden" name="kode_barang" class="form-control" value="{{ $barang->kode_barang }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama barang</label>
                        <input type="text" class="form-control" value="{{ $barang->nama_barang }}">
                        <input type="hidden" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="text" class="form-control" value="{{ $barang->harga }}">
                        <input type="hidden" name="harga" class="form-control" value="{{ $barang->harga }}">
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>