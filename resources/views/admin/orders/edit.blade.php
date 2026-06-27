@extends('layouts.dashboard')

@section('page-title','Edit Order')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Edit Order</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-soft">Back</a>
    </div>


    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">User ID</label>
                <input type="number" name="user_id" class="form-control" required value="{{ old('user_id', $order->user_id) }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Service</label>
                <select name="service_id" class="form-select" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ $order->service_id == $service->id ? 'selected' : '' }}>
                            {{ $service->name }} (rate: {{ $service->rate }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Link</label>
                <input type="text" name="link" class="form-control" required value="{{ old('link', $order->link) }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" required value="{{ old('quantity', $order->quantity) }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Charge (auto-calculated)</label>
                <input type="text" class="form-control" readonly value="{{ $charge }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="pending" {{ old('status', $order->status)=='pending' ? 'selected' : '' }}>pending</option>
                    <option value="processing" {{ old('status', $order->status)=='processing' ? 'selected' : '' }}>processing</option>
                    <option value="completed" {{ old('status', $order->status)=='completed' ? 'selected' : '' }}>completed</option>
                    <option value="cancelled" {{ old('status', $order->status)=='cancelled' ? 'selected' : '' }}>cancelled</option>
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-soft" type="submit">Update</button>
        </div>
    </form>
</div>
@endsection


