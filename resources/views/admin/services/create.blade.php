@extends('layouts.dashboard')

@section('page-title','Add Service')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Add Service</h2>
        <a href="{{ route('admin.services.index') }}" class="btn btn-soft">Back</a>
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

    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Service Name</label>
                <input type="text" name="name" class="form-control" placeholder="Service Name" value="{{ old('name') }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" placeholder="Category" value="{{ old('category') }}">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" placeholder="Description">{{ old('description') }}</textarea>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', '0') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Rate</label>
                <input type="number" step="0.01" name="rate" class="form-control" placeholder="Rate" value="{{ old('rate') }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Min</label>
                <input type="number" name="min" class="form-control" placeholder="Min" value="{{ old('min') }}">
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Max</label>
                <input type="number" name="max" class="form-control" placeholder="Max" value="{{ old('max') }}">
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-soft" type="submit">Save</button>
        </div>
    </form>
</div>
@endsection


