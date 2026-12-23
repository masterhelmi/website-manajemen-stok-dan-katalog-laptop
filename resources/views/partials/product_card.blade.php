<div class="col-md-6 col-lg-4">
    <div class="card shadow-sm h-100 border-0">
        <div class="card-body d-flex flex-column position-relative">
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
            <span class="badge position-absolute top-0 end-0 m-2 {{ $badgeClass }}">{{ $badgeText }}</span>

            @php($photo = $product->primaryPhoto ?? $product->photos->first())
            <div class="text-center mb-3" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                @if($photo)
                    <img src="{{ $photo->url() }}" alt="{{ $product->brand }} {{ $product->model }}"
                         class="img-fluid rounded" style="max-height: 200px; max-width: 100%; object-fit: contain;">
                @else
                    <i class="fas fa-laptop fa-4x" style="color: #64748b;"></i>
                @endif
            </div>

            <p class="text-uppercase small fw-semibold mb-1" style="color: #64748b;">{{ $product->brand }}</p>
            <h5 class="fw-semibold mb-2">{{ $product->model }}</h5>
            <ul class="list-unstyled small mb-3">
                <li><strong>Prosesor:</strong> {{ $product->processor }}</li>
                <li><strong>RAM:</strong> {{ $product->ram }}</li>
                <li><strong>Storage:</strong> {{ $product->storage }}</li>
                <li><strong>Layar:</strong> {{ $product->display }}</li>
            </ul>

            <div class="mt-auto">
                <p class="h5 fw-bold mb-2" style="color: #ef4444;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="small mb-2" style="color: #64748b;">
                    Stok: {{ $product->stock }} | {{ $product->category->name ?? '-' }}
                </p>
                <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline-primary w-100" style="border-color: #1a73e8; color: #1a73e8;">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
</div>
