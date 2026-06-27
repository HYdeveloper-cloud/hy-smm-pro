@extends('layouts.dashboard')

@section('page-title','Create Order')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Create Order</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-soft">Back</a>
    </div>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.orders.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">User ID</label>
                <input type="number" name="user_id" class="form-control" required value="{{ old('user_id') }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Service</label>
                <select name="service_id" class="form-select" required onchange="this.form.submit();">
                    <option value="">-- Select Service --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ (old('service_id') == $service->id) ? 'selected' : '' }}>
                            {{ $service->name }} (rate: {{ $service->rate }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Link</label>
                <input type="text" name="link" class="form-control" required value="{{ old('link') }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" required value="{{ old('quantity') }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Charge (auto-calculated)</label>
                <input type="text" class="form-control" readonly value="{{ isset($charge) ? $charge : 0 }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="pending" {{ old('status','pending')=='pending' ? 'selected' : '' }}>pending</option>
                    <option value="processing" {{ old('status')=='processing' ? 'selected' : '' }}>processing</option>
                    <option value="completed" {{ old('status')=='completed' ? 'selected' : '' }}>completed</option>
                    <option value="cancelled" {{ old('status')=='cancelled' ? 'selected' : '' }}>cancelled</option>
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-soft" type="submit">Save</button>
        </div>
    </form>
</div>
@endsection



