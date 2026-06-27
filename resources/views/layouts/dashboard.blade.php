<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('page-title','Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{background:#f5f7fb;}
        .admin-shell{min-height:100vh; display:flex;}
        .admin-sidebar{width:260px; background:#1f2937; color:#fff; padding:20px 14px;}
        .admin-brand{font-weight:700; letter-spacing:.2px; margin-bottom:18px;}
        .admin-brand .title{font-size:14px;}
        .admin-brand .sub{font-size:12px; color:rgba(255,255,255,.75);}
        .admin-nav a{display:block; color:rgba(255,255,255,.9); text-decoration:none; padding:10px 12px; border-radius:8px; margin-bottom:8px; border:1px solid transparent;}
        .admin-nav a:hover{background:rgba(255,255,255,.08); border-color:rgba(255,255,255,.12)}
        .admin-nav a.active{background:rgba(255,255,255,.14); border-color:rgba(255,255,255,.18)}
        .admin-main{flex:1; padding:18px;}
        .admin-topbar{background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:14px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px;}
        .admin-topbar h1{margin:0; font-size:18px;}
        .admin-topbar .muted{color:#6b7280; font-size:12px; margin-top:3px;}
        .admin-content{background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:16px;}
        .btn-soft{background:#f3f4f6; border:1px solid #e5e7eb; color:#111827;}
        .btn-soft:hover{background:#e5e7eb;}
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <div class="title">HY SMM</div>
            <div class="sub">Admin Panel</div>
        </div>

        <nav class="admin-nav">
            <a class="active" href="{{ url('/') }}">Dashboard</a>
            <a href="{{ route('admin.services.index') }}">Services</a>
            <a href="{{ route('admin.orders.index') }}">Orders</a>
        </nav>

        <div class="mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,.12)">
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-soft w-100" type="submit">Logout</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1>@yield('page-title','Dashboard')</h1>
                <div class="muted">Organized Admin UI</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-soft" href="{{ route('admin.orders.create') }}">+ New Order</a>
            </div>
        </div>

        <div class="admin-content">
            @yield('content')
        </div>

        <div class="mt-4 text-center" style="color:#6b7280;font-size:12px;">
            HY SMM © {{ date('Y') }} — Portfolio admin UI
        </div>
    </main>
</div>
</body>
</html>




