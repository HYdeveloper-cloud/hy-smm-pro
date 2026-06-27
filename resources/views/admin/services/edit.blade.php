@extends('layouts.dashboard')

@section('page-title','Edit Service')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Edit Service</h2>
        <a href="{{ route('admin.services.index') }}" class="btn btn-soft">Back</a>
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

    <form method="POST" action="{{ route('admin.services.update', $service->id) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Service Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $service->category ?? '') }}">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="1" {{ old('status', $service->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $service->status ?? 0) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Rate</label>
                <input type="number" step="0.01" name="rate" class="form-control" value="{{ old('rate', $service->rate) }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Min</label>
                <input type="number" name="min" class="form-control" value="{{ old('min', $service->min) }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Max</label>
                <input type="number" name="max" class="form-control" value="{{ old('max', $service->max) }}">
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-soft" type="submit">Update</button>
        </div>
    </form>
</div>
@endsection



