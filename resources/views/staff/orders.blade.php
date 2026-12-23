@extends('layouts.staff')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Riwayat Pesanan</h4>
    <a href="{{ route('staff.orders.create') }}" class="btn text-white btn-sm" style="background-color: #1a73e8;">
        <i class="fas fa-plus me-1"></i>Input Pesanan Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_phone }}</small></td>
                        <td>
                            {{ $order->product->brand ?? '-' }} {{ $order->product->model ?? '-' }}
                            <br><small class="text-muted">Jumlah: {{ $order->quantity }}</small>
                            <br><small class="text-muted">Rp {{ number_format($order->product->price ?? 0, 0, ',', '.') }}</small>
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection
