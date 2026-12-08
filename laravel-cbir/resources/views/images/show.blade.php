@extends('layouts.app')

@section('title', 'Detail Gambar')

@section('content')
    <div class="card col-md-8">
        <img src="{{ asset('storage/' . $image->image_path) }}" class="card-img-top">
        <div class="card-body">
            <h4 class="card-title">{{ $image->name }}</h4>
            <p class="card-text">{{ $image->description }}</p>
            <p class="text-muted small">Lokasi file: storage/{{ $image->image_path }}</p>

            @if ($image->features)
                <p><strong>Jumlah fitur:</strong> {{ count($image->features) }}</p>
                <p><strong>10 fitur pertama:</strong></p>
                <code>{{ implode(', ', array_slice($image->features, 0, 10)) }} ...</code>
            @else
                <p class="text-danger">Fitur belum diekstrak. Klik "Reindex Fitur" di halaman daftar.</p>
            @endif

            @if ($image->dominant_colors)
                <p class="mt-3 mb-1"><strong>Warna dominan:</strong></p>
                @foreach ($image->dominant_colors as $warna)
                    <div class="d-flex align-items-center mb-1">
                        <span style="display:inline-block;width:30px;height:30px;border-radius:4px;border:1px solid #ccc;background-color:{{ $warna['hex'] }};"></span>
                        <span class="ms-2">{{ $warna['hex'] }} ({{ $warna['percent'] }}% piksel)</span>
                    </div>
                @endforeach
            @endif

            <div class="mt-3">
                <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection