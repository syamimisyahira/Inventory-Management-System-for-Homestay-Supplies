@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Homestay Units</span>
</div>

<h1>Homestay Units</h1>

<div class="inventory-top">
    <form method="GET" action="/staff/homestay" class="inventory-tools">
        <select name="status" class="filter-box" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Occupied" {{ request('status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
            <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>
        
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Unit..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="/staff/homestay" class="reset-btn">Reset</a>
    </form>
</div>

@if(session('success'))
<div class="success-box">{{ session('success') }}</div>
@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Unit ID</th>
                <th>Unit Name</th>
                <th>Location</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        @forelse($homestays as $homestay)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $homestay->homestay_unit_id }}</td>
                <td>{{ $homestay->unit_name }}</td>
                <td>{{ $homestay->unit_location }}</td>
                <td><span class="status-badge {{ strtolower($homestay->unit_status) }}">{{ $homestay->unit_status }}</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center;">No homestay unit found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection