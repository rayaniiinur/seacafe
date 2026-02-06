@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">

    @if($menu->image)
        <img src="{{ asset('storage/'.$menu->image) }}"
             class="w-full h-80 object-cover rounded mb-4">
    @endif

    <h1 class="text-3xl font-bold text-blue-700">
        {{ $menu->name }}
    </h1>

    <p class="text-2xl text-red-500 font-bold mt-2">
        Rp {{ number_format($menu->price) }}
    </p>

    {{-- FORM PESAN --}}
    <form method="POST" action="/order">
        @csrf

        <input type="hidden" name="menu_name" value="{{ $menu->name }}">
        <input type="hidden" name="price" value="{{ $menu->price }}">

        <input type="text"
               name="customer_name"
               placeholder="Nama kamu"
               class="border p-2 rounded w-full mt-4"
               required>

        <button class="bg-green-600 text-white px-4 py-2 rounded mt-3">
            Pesan Sekarang
        </button>
    </form>

    <a href="/menu"
       class="inline-block mt-6 text-blue-600 underline">
        ← Kembali ke Menu
    </a>

</div>

@endsection
