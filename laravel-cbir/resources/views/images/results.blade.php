@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
    <h3>Hasil Pencarian</h3>

    <div class="card card-body mb-4 col-md-4">
        <p class="mb-2"><strong>Gambar query:</strong></p>
        <img src="{{ $queryPreview }}" class="img-fluid rounded mb-2">
        <p class="mb-1 small text-muted">Warna dominan:</p>
        <div>
            @foreach ($queryColors as $warna)
                <span title="{{ $warna['hex'] }} ({{ $warna['percent'] }}%)"
                      style="display:inline-block;width:30px;height:30px;border-radius:4px;border:1px solid #ccc;background-color:{{ $warna['hex'] }};"></span>
            @endforeach
        </div>
    </div>

    <a href="{{ route('images.search.form') }}" class="btn btn-success mb-3">Cari Lagi</a>

    <div class="row">
        @forelse ($results as $result)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $result['image']->image_path) }}" class="card-img-top">
                    <div class="card-body">
                        <h6>#{{ $loop->iteration }} - {{ $result['image']->name }}</h6>
                        <p class="mb-1">Skor: <strong>{{ number_format($result['score'] * 100, 2) }}%</strong></p>
                        <span class="badge bg-primary">{{ $result['label'] }}</span>
                        <div class="mt-2">
                            @if ($result['image']->dominant_colors)
                                @foreach ($result['image']->dominant_colors as $warna)
                                    <span title="{{ $warna['hex'] }} ({{ $warna['percent'] }}%)"
                                          style="display:inline-block;width:22px;height:22px;border-radius:4px;border:1px solid #ccc;background-color:{{ $warna['hex'] }};"></span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada gambar di database yang sudah memiliki fitur. Tambahkan gambar terlebih dahulu.</p>
        @endforelse
    </div>
@endsection