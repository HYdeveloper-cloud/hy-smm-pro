@extends('layouts.dashboard')

@section('page-title','SMM Dashboard')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="border rounded p-3 bg-white">
                <div style="font-size:12px;color:#6b7280;">Total Orders</div>
                <div style="font-size:26px;font-weight:800;">—</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">Last 30 days</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="border rounded p-3 bg-white">
                <div style="font-size:12px;color:#6b7280;">Pending</div>
                <div style="font-size:26px;font-weight:800;">—</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">Awaiting processing</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="border rounded p-3 bg-white">
                <div style="font-size:12px;color:#6b7280;">Completed</div>
                <div style="font-size:26px;font-weight:800;">—</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">Successfully delivered</div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="border rounded p-3 bg-white">
                <div style="font-size:12px;color:#6b7280;">Total Services</div>
                <div style="font-size:26px;font-weight:800;">—</div>
                <div style="font-size:12px;color:#6b7280;margin-top:6px;">Available packages</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-12 col-lg-7">
            <div class="border rounded bg-white">
                <div class="p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mb-0">Recent Orders</h5>
                        <a class="btn btn-soft btn-sm" href="{{ route('admin.orders.index') }}">View all</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Service</th>
                                <th>User</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No data yet (UI placeholders).
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="border rounded bg-white">
                <div class="p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>

                    <div class="d-grid gap-2">
                        <a class="btn btn-soft" href="{{ route('admin.services.index') }}">Manage Services</a>
                        <a class="btn btn-soft" href="{{ route('admin.orders.create') }}">Create New Order</a>
                        <button class="btn btn-soft" type="button" disabled>Provider Settings (UI)</button>
                        <button class="btn btn-soft" type="button" disabled>Wallet/Transactions (UI)</button>
                    </div>

                    <div class="mt-4 pt-3" style="border-top:1px solid #e5e7eb;">
                        <div style="font-size: 12px; color: #6b7280;">System status</div>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <div class="d-flex align-items-center gap-2">
                                <span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
                                <strong style="font-size:14px;">Operational</strong>
                            </div>
                            <span style="font-size:12px; color: #6b7280;">All checks passed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


