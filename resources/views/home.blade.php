@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #e0f6f6 0%, #ffe4b5 50%, #fff0f5 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }

    .hero {
        position: relative;
        height: 500px;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        overflow: hidden;
        margin: 20px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 150, 180, 0.2);
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 136, 170, 0.4);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero h1 {
        font-size: 3.5em;
        margin: 20px 0;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
        font-weight: bold;
        letter-spacing: 2px;
    }

    .hero p {
        font-size: 1.5em;
        margin: 15px 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .hero .btn-lihat-menu {
        display: inline-block;
        background: linear-gradient(135deg, #00b4d8 0%, #0088aa 100%);
        color: white;
        padding: 15px 40px;
        text-decoration: none;
        border-radius: 8px;
        margin-top: 20px;
        font-weight: bold;
        font-size: 1.1em;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 136, 170, 0.3);
        border: none;
        cursor: pointer;
    }

    .hero .btn-lihat-menu:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 136, 170, 0.4);
    }

    @media (max-width: 768px) {
        .hero {
            height: 350px;
            margin: 10px;
        }

        .hero h1 {
            font-size: 2em;
        }

        .hero p {
            font-size: 1em;
        }
    }
</style>

<section class="hero" style="background-image: url('{{ asset('image/download (1).jpg') }}');">
    <div class="hero-content">
        <h1>☕ Welcome to Sea Café ☀️</h1>
        <p>Nikmati kopi & suasana laut yang menenangkan</p>
        <a href="/menu" class="btn-lihat-menu">Lihat Menu</a>
    </div>
</section>

@endsection
