<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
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

        input, textarea {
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
    <strong>Edit Produk</strong>
    <div>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
    </div>
</div>


<div class="card">
    <h2 style="text-align:center;">Edit Produk</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}" required>

        <label>Harga</label>
        <input type="number" name="price" value="{{ $product->price }}" required>

        <label>Deskripsi</label>
        <textarea name="description" required>{{ $product->description }}</textarea>

        <label>Stok</label>
        <input type="number" name="quantity"
               value="{{ $product->stocks->first()->quantity ?? 0 }}" required>

        <button type="submit">Update Produk</button>
    </form>
</div>

</body>
</html>
