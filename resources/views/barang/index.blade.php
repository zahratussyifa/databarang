<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

    <style>
    .container {
        margin-top: 50px;
    }

    .card {
        margin-top: 0px;
    }
</style>

</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3"></div>
        <h3 class="mb-4">Data Barang</h3>

        <div class="card shadow-sm">
            <div class="d-flex justify-content-end p-3">
                <a href="{{ route('barang.create') }}" class="btn btn-success btn-md  mt-4" style="border-radius: 6px;">Tambah Barang</a>
            </div>
            <hr>
            <div class="card-body ">
                <table class="table table-bordered table-striped mb-0" id="tabel-barang">
                    <thead class="table text-center">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Kode Barang</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $item)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kode_barang }}</td>
                            <td>{{ optional($item->kategori_barang)->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->nama_barang }}</td>
                             <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('barang.edit', $item->kode_barang) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('barang.destroy', $item->kode_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('yakin hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm btn-lg" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">belum ada data barang.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tabel-barang').DataTable();
        });
    </script>
</body>
</html>