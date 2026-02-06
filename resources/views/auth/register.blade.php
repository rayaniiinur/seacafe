@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #e0f6f6 0%, #ffe4b5 50%, #fff0f5 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    .container-menu {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 150, 180, 0.15);
        padding: 40px;
    }

    h1 {
        color: #0088aa;
        text-align: center;
        font-size: 2.5em;
        margin-bottom: 30px;
        text-shadow: 2px 2px 4px rgba(0, 150, 180, 0.1);
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        color: #0088aa;
        font-weight: bold;
        margin-bottom: 8px;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    input[type="email"],
    input[type="password"],
    textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #00d4ff;
        border-radius: 8px;
        font-size: 1em;
        font-family: inherit;
        box-sizing: border-box;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #f0f8ff 0%, #fff5ee 100%);
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="file"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    textarea:focus {
        outline: none;
        border-color: #0088aa;
        box-shadow: 0 0 10px rgba(0, 136, 170, 0.3);
    }

    button {
        width: 100%;
        background: linear-gradient(135deg, #00b4d8 0%, #0088aa 100%);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        font-size: 1.1em;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 136, 170, 0.3);
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 136, 170, 0.4);
    }

    .form-link {
        text-align: center;
        margin-top: 20px;
    }

    .form-link a {
        color: #0088aa;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .form-link a:hover {
        color: #00d4ff;
        text-decoration: underline;
    }

    .error-message {
        color: #ff6b6b;
        font-size: 0.9em;
        margin-top: 5px;
    }

    @media (max-width: 768px) {
        .container-menu {
            padding: 20px;
        }

        h1 {
            font-size: 1.8em;
        }
    }
</style>

<div class="container-menu">
    <h1>📝 Daftar</h1>

    @if ($errors->any())
        <div style="background: #ffe0e0; color: #ff6b6b; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama Anda" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password" required>
        </div>

        <button type="submit">Daftar</button>

        <div class="form-link">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </form>
</div>

@endsection
