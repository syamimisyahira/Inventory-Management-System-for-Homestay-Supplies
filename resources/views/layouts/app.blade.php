<!DOCTYPE html>
<html>
<head>
    <title>HosuTrack</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
@php
    use App\Models\Inventory;
    
    $nameParts = explode(' ', session('user_name'));
    $initials = '';

    foreach($nameParts as $part){
        $initials .= strtoupper(substr($part, 0, 1));
    }

    $lowStockCount = Inventory::whereColumn('quantity', '<=', 'minimum_quantity')->count();
@endphp

<div class="sidebar">

    <div class="logo-area">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
    </div>

    <ul>
        {{-- Dashboard --}}
        @if(session('role') == 'admin')
            <li><a href="/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="{{ route('staff.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        @endif

        {{-- Inventory --}}
        @if(session('role') == 'admin')
            <li><a href="/inventory"><i class="bi bi-box-seam"></i> Inventory List</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/inventory"><i class="bi bi-box-seam"></i> Inventory List</a></li>
        @endif

        {{-- Stock In --}}
        @if(session('role') == 'admin')
            <li><a href="/stockin"><i class="bi bi-arrow-down-circle"></i> Stock In</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/stockin"><i class="bi bi-arrow-down-circle"></i> Stock In</a></li>
        @endif

        {{-- Stock Out --}}
        @if(session('role') == 'admin')
            <li><a href="/stockout"><i class="bi bi-arrow-up-circle"></i> Stock Out</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/stockout"><i class="bi bi-arrow-up-circle"></i> Stock Out</a></li>
        @endif

        {{-- Purchase --}}
        @if(session('role') == 'admin')
            <li><a href="/purchase"><i class="bi bi-cart"></i> Purchase Record</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/purchase"><i class="bi bi-cart"></i> Purchase Record</a></li>
        @endif

        {{-- Shared Alerts --}}    
        <hr>
        <li><a href="/alerts"><i class="bi bi-bell"></i> Alerts</a></li>
        
        {{-- Damage / Missing --}}
        @if(session('role') == 'admin')
            <li><a href="/damage"><i class="bi bi-exclamation-triangle"></i> Damage / Missing</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/damage"><i class="bi bi-exclamation-triangle"></i> Damage / Missing</a></li>
        @endif

        {{-- Reports --}}
        @if(session('role') == 'admin')
            <li><a href="/reports"><i class="bi bi-file-earmark-text"></i> Reports</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="{{ route('staff.reports') }}"><i class="bi bi-file-earmark-text"></i> Reports</a></li>
        @endif        
        <hr>
        {{-- Homestay Unit --}}
        @if(session('role') == 'admin')
            <li><a href="/homestay"><i class="bi bi-house-door"></i> Homestay Units</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/homestay"><i class="bi bi-house-door"></i> Homestay Units</a></li>
        @endif

        {{-- Suppliers --}}
        @if(session('role') == 'admin')
            <li><a href="/suppliers"><i class="bi bi-truck"></i> Suppliers</a></li>
        @endif

        @if(session('role') == 'staff')
            <li><a href="/staff/suppliers"><i class="bi bi-truck"></i> Suppliers</a></li>
        @endif

        {{-- Staff Accounts (Admin Only) --}}
        @if(session('role') == 'admin')
            <li><a href="/staffs"><i class="bi bi-people"></i> Staff Accounts</a></li>
        @endif

        <hr>
        {{-- Profile --}}
        <li><a href="/profile"><i class="bi bi-person-circle"></i> Profile</a></li>

        {{-- Logout --}}
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-link"><i class="bi bi-box-arrow-right"></i> Log Out</button>
            </form>
        </li>
    </ul>

</div>

<div class="main-content">

    <div class="topbar">
        <div class="topbar-right">
            <a href="/alerts" class="notification-bell">
                <i class="bi bi-bell-fill"></i>

                @if($lowStockCount > 0)
                    <span class="notification-badge">{{ $lowStockCount }}</span>
                @endif
            </a>

            <a href="/profile" class="user-info">
                <div class="avatar">
                    {{ $initials }}
                </div>
                <span>{{ session('user_name') }}</span>
            </a>
        </div>
    </div>

    <div class="page-content">
        @yield('content')
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>