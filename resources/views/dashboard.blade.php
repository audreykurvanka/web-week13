<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            background: #fde2e4;
            margin: 0;
            font-family: Arial, sans-serif;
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

        .nav-links a {
            margin-left: 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .box {
            max-width: 900px;
            margin: 40px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn {
            padding: 12px 25px;
            display: inline-block;
            border-radius: 10px;
            margin-top: 15px;
            text-decoration: none;
            font-weight: bold;
            background: #9fa91f;
            color: white;
        }

        .btn:hover {
            background: #7e8618;
        }
    </style>
</head>
<body>

<div class="navbar">
    <strong>Dashboard</strong>
    <div>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
    </div>
</div>


<div class="box">
    <h2>Selamat Datang 🎉</h2>
    <br>

    <a href="/products" class="btn">Kelola Produk</a>
</div>

</body>
</html>
