<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f8cae4;
        }

        .card {
            background: white;
            max-width: 430px;
            margin: 70px auto;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        input {
            margin-top: 6px;
            margin-bottom: 5px;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #aaa;
        }

        label {
            font-weight: bold;
            color: #4a4a4a;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #cfdd9d;
            color: #4a4a4a;
            border-radius: 12px;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #b7cb83;
        }

        .text-center {
            text-align: center;
            margin-top: 12px;
        }

        .text-center a {
            color: #447a5f;
            text-decoration: none;
        }

        .error-text {
            color: red;
            font-size: 13px;
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

<div class="card">

    @if(session('success'))
        <p style="color:green; font-weight:bold;">{{ session('success') }}</p>
    @endif

    <h2 style="text-align:center;">Daftar Akun Baru</h2>

    <form action="{{ route('signup') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>
        @error('nama')
            <p class="error-text">{{ $message }}</p>
        @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="error-text">{{ $message }}</p>
        @enderror

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password')
            <p class="error-text">{{ $message }}</p>
        @enderror

        <button type="submit">Daftar</button>
    </form>

    <p class="text-center">
        Sudah punya akun? <a href="/login">Masuk</a>
    </p>
</div>

</body>
</html>
