@extends('layouts.app')

@section('content')
<section class="section">
    <h1>Kontak Sea Café</h1>

    <p>📍 Alamat: Jl. Pantai No. 12</p>
    <p>📞 Telepon: 0812-3456-7890</p>
    <p>📸 Instagram: @seacafe</p>

    <h2>Lokasi Kami</h2>

    <div class="map">
        <iframe 
            src="https://www.google.com/maps?q=pantai&output=embed"
            width="100%" 
            height="300" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>
@endsection
