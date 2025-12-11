<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        body { background: #fde2e4; font-family: Arial, sans-serif; margin: 0; }

        .navbar {
            background: #9fa91f;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
        }

        .navbar a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #fef6d8;
        }

        .btn-add {
            background: #9fa91f;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-edit, .btn-delete {
            display: inline-block;
            width: 70px;          
            height: 36px;         
            line-height: 36px;  
            text-align: center;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            border: none;
        }

        .btn-edit {
            background: #facc15;
            color: black;
            text-decoration: none;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }
    </style>
</head>
<body>

<div class="navbar">
    <strong>Dashboard Produk</strong>
    <div>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
    </div>
</div>


<div class="container">
    <h2>📦 Daftar Produk</h2>

    <a href="{{ route('products.create') }}" class="btn-add">+ Tambah Produk</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Toko</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->description }}</td>
            <td>{{ $p->stocks->first()->store->store_name ?? '-' }}</td>
            <td>{{ $p->stocks->first()->quantity ?? '-' }}</td>
            <td>
                <a href="{{ route('products.edit', $p->id) }}" class="btn-edit">Edit</a>

                <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
