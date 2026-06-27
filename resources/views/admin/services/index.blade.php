@extends('layouts.dashboard')

@section('page-title','Services')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Services</h2>
        <a href="{{ route('admin.services.create') }}" class="btn btn-soft">+ Add Service</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:90px;">ID</th>
                    <th>Name</th>
                    <th style="width:110px;">Rate</th>
                    <th style="width:100px;">Min</th>
                    <th style="width:100px;">Max</th>
                    <th style="width:180px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $service->name }}</div>
                            @if(isset($service->category) && $service->category)
                                <div class="text-muted" style="font-size:12px;">{{ $service->category }}</div>
                            @endif
                        </td>
                        <td>{{ $service->rate }}</td>
                        <td>{{ $service->min }}</td>
                        <td>{{ $service->max }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-soft btn-sm">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if($services->count() === 0)
                    <tr>
                        <td colspan="6" class="text-center text-muted">No services found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection


