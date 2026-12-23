@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
<h4 class="fw-semibold mb-4">Pesanan</h4>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if($errors->has('status'))
    <div class="alert alert-danger">{{ $errors->first('status') }}</div>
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
                        <th>Oleh Staff</th>
                        <th>Aksi</th>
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
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>
                            @php($transitions = $statusTransitions[$order->status] ?? [])
                            @if($transitions)
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Ubah Status</button>
                                    <ul class="dropdown-menu">
                                        @foreach($transitions as $status)
                                            @php($labels = ['pending' => 'Pending', 'booked' => 'Booked', 'sold' => 'Terjual', 'cancelled' => 'Batal'])
                                            <li>
                                                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $status }}">
                                                    <button class="dropdown-item small" type="submit">{{ $labels[$status] }}</button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <span class="text-muted">Selesai</span>
                            @endif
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
