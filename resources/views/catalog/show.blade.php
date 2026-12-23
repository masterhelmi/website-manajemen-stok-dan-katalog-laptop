@extends('layouts.public')

@section('title', $product->brand . ' ' . $product->model)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" style="color: #1a73e8;">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->brand }} {{ $product->model }}</li>
        </ol>
    </nav>

    @php
        $badgeClass = match($product->status) {
            'available' => 'badge-available',
            'booked' => 'badge-booked',
            'sold' => 'badge-sold',
            default => 'bg-secondary',
        };
        $badgeText = match($product->status) {
            'available' => 'Tersedia',
            'booked' => 'Booked',
            'sold' => 'Terjual',
            default => $product->status,
        };
    @endphp

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body text-center py-4 position-relative">
                    <span class="badge position-absolute top-0 end-0 m-3 fs-6 {{ $badgeClass }}">{{ $badgeText }}</span>

                    @php $photos = $product->photos; @endphp
                    @php $mainPhoto = $product->primaryPhoto ?? $photos->first(); @endphp

                    <div class="main-photo mb-3" style="min-height: 300px; display: flex; align-items: center; justify-content: center;">
                        @if($mainPhoto)
                            <img src="{{ $mainPhoto->url() }}" alt="{{ $product->brand }} {{ $product->model }}"
                                 class="img-fluid rounded" id="mainPhoto"
                                 style="max-height: 350px; object-fit: contain; cursor: zoom-in;"
                                 data-bs-toggle="modal" data-bs-target="#photoZoomModal">
                        @else
                            <i class="fas fa-laptop fa-6x" style="color: #64748b;"></i>
                        @endif
                    </div>

                    @if($photos->count() > 1)
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        @foreach($photos as $photo)
                        <img src="{{ $photo->url() }}" alt="Foto {{ $loop->iteration }}"
                             class="rounded border thumb-photo"
                             style="width: 60px; height: 60px; object-fit: cover; cursor: pointer; {{ $photo->is($mainPhoto) ? 'border-color: #1a73e8 !important; border-width: 2px;' : '' }}"
                             onclick="document.getElementById('mainPhoto').src = this.src; document.querySelectorAll('.thumb-photo').forEach(t => { t.style.borderColor = ''; t.style.borderWidth = '1px'; }); this.style.borderColor = '#1a73e8'; this.style.borderWidth = '2px';">
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <p class="text-uppercase small fw-semibold mb-1" style="color: #64748b; letter-spacing: 1px;">{{ $product->brand }}</p>
                    <h3 class="fw-bold mb-3">{{ $product->model }}</h3>
                    <p class="mb-2" style="color: #64748b;">
                        <i class="fas fa-tag me-1"></i> {{ $product->category->name ?? '-' }}
                    </p>

                    <hr>
                    <h5 class="fw-semibold mb-3">Spesifikasi</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td class="fw-medium" style="width: 120px; color: #64748b;">Prosesor</td>
                            <td>{{ $product->processor }}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium" style="color: #64748b;">RAM</td>
                            <td>{{ $product->ram }}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium" style="color: #64748b;">Storage</td>
                            <td>{{ $product->storage }}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium" style="color: #64748b;">Layar</td>
                            <td>{{ $product->display }}</td>
                        </tr>
                        <tr>
                            <td class="fw-medium" style="color: #64748b;">Stok</td>
                            <td>{{ $product->stock }}</td>
                        </tr>
                    </table>

                    <hr>
                    <p class="h3 fw-bold mb-3" style="color: #ef4444;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    @if($product->status === 'available')
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan '.$product->brand.' '.$product->model.' (Rp '.number_format($product->price, 0, ',', '.').')') }}" target="_blank" class="btn w-100 text-white fw-medium py-2" style="background-color: #0d9488;">
                            <i class="fab fa-whatsapp me-2"></i>Pesan via WhatsApp
                        </a>
                    @elseif($product->status === 'booked')
                        <button class="btn w-100 fw-medium py-2 text-white" style="background-color: #f59e0b;" disabled>
                            <i class="fas fa-clock me-2"></i>Sedang Dipesan
                        </button>
                    @else
                        <button class="btn w-100 fw-medium py-2 text-white" style="background-color: #ef4444;" disabled>
                            <i class="fas fa-times-circle me-2"></i>Terjual
                        </button>
                    @endif

                    @if($product->description)
                        <hr>
                        <h5 class="fw-semibold mb-2">Deskripsi</h5>
                        <p style="color: #64748b;">{{ $product->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($photos->count() > 0)
<div class="modal fade" id="photoZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-body p-0 bg-transparent border-0 text-center position-relative">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-1" data-bs-dismiss="modal" aria-label="Tutup" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));"></button>
            <img src="{{ $mainPhoto->url() }}" alt="{{ $product->brand }} {{ $product->model }}" id="zoomImage"
                 class="img-fluid rounded" style="max-height: 90vh; width: auto;">
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('mainPhoto')?.addEventListener('click', function() {
    document.getElementById('zoomImage').src = this.src;
});
document.querySelectorAll('.thumb-photo').forEach(function(t) {
    t.addEventListener('click', function() {
        document.getElementById('zoomImage').src = this.src;
    });
});
</script>
@endpush
@endif
@endsection
