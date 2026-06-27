@extends('layouts.dashboard')

@section('page-title','Orders')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">All Orders</h2>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-soft">+ Add Order</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:80px;">ID</th>
                    <th style="width:140px;">User</th>
                    <th style="width:140px;">Service</th>
                    <th>Link</th>
                    <th style="width:90px;">Qty</th>
                    <th style="width:110px;">Charge</th>
                    <th style="width:200px;">Status</th>
                    <th style="width:140px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user_id }}</td>
                        <td>{{ $order->service_id }}</td>
                        <td style="max-width:360px; word-break:break-word;">{{ $order->link }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->charge }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="d-flex align-items-center gap-2">
                                @csrf
                                <select name="status" class="form-select form-select-sm" style="min-width:170px;">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>processing</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>cancelled</option>
                                </select>
                                <button class="btn btn-soft btn-sm" type="submit">Update</button>
                            </form>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-soft btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if($orders->count() === 0)
                    <tr>
                        <td colspan="8" class="text-center text-muted">No orders found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection

