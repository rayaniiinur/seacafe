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
        max-width: 1200px;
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

    .btn-tambah {
        display: inline-block;
        background: linear-gradient(135deg, #00b4d8 0%, #0088aa 100%);
        color: white;
        padding: 12px 30px;
        text-decoration: none;
        border-radius: 8px;
        margin-bottom: 30px;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 136, 170, 0.3);
    }

    .btn-tambah:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 136, 170, 0.4);
    }

    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .menu-item {
        background: linear-gradient(135deg, #f0f8ff 0%, #fff5ee 100%);
        border: 2px solid #00d4ff;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 180, 216, 0.1);
        overflow: hidden;
    }

    .menu-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 180, 216, 0.25);
        border-color: #0088aa;
    }

    .menu-name {
        color: #0088aa;
        font-size: 1.3em;
        margin: 0 0 15px 0;
        font-weight: bold;
        text-transform: capitalize;
    }

    .menu-price {
        color: #ff6b6b;
        font-size: 1.2em;
        font-weight: bold;
        margin: 10px 0;
    }

    .menu-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 15px;
        border: 2px solid #00d4ff;
        transition: transform 0.3s ease;
    }

    .menu-item:hover .menu-image {
        transform: scale(1.05);
    }

    .no-image {
        color: #999;
        font-style: italic;
        padding: 40px;
        text-align: center;
        background: #f5f5f5;
        border-radius: 8px;
        margin-top: 15px;
    }

    .menu-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        justify-content: center;
    }

    .btn-edit,
    .btn-delete {
        flex: 1;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 0.95em;
    }

    .btn-edit {
        background: linear-gradient(135deg, #00b4d8 0%, #0088aa 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 136, 170, 0.3);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 136, 170, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    @media (max-width: 768px) {
        .container-menu {
            padding: 20px;
        }

        h1 {
            font-size: 1.8em;
        }

        .menu-list {
            grid-template-columns: 1fr;
        }

        .menu-actions {
            flex-direction: column;
        }
    }
</style>

<div class="container-menu">
    <h1>🌊 Daftar Menu Pantai ☀️</h1>

    <a href="/admin/menu/create" class="btn-tambah">+ Tambah Menu Baru</a>

    <ul class="menu-list">
        @foreach($menus as $menu)
            <li class="menu-item">
                <div class="menu-name">{{ $menu->name }}</div>
                <div class="menu-price">Rp {{ number_format($menu->price) }}</div>

                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="menu-image">
                @else
                    <div class="no-image">📸 Tidak ada foto</div>
                @endif

                <div class="menu-actions">
                    <a href="/admin/menu/{{ $menu->id }}/edit" class="btn-edit">✏️ Edit</a>
                    <form action="/admin/menu/{{ $menu->id }}" method="POST" style="flex: 1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">🗑️ Hapus</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
</div>

@endsection
