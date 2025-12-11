<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            background: #fde2e4;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .navbar {
            background: #9fa91f;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            color: white;
        }

        .navbar a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 18px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 18px;
            border-radius: 10px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #9fa91f;
            color: white;
            border-radius: 12px;
            border: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="navbar">
    <strong>Tambah Produk</strong>
    <div>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
    </div>
</div>


<div class="card">
    <h2 style="text-align:center;">Tambah Produk</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="name" required>

        <label>Harga</label>
        <input type="number" name="price" required>

        <label>Deskripsi</label>
        <textarea name="description" required></textarea>

        <label>Pilih Toko</label>
        <select name="store_id" required>
            <option value="">-- Pilih Toko --</option>
            @foreach($stores as $store)
                <option value="{{ $store->id }}">{{ $store->store_name }}</option>
            @endforeach
        </select>

        <label>Stok</label>
        <input type="number" name="quantity" required>

        <button type="submit">Simpan Produk</button>
    </form>
</div>

</body>
</html>
