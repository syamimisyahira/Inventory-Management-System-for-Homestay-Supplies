@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Suppliers</span>
</div>

<h1>Suppliers</h1>

<div class="inventory-top">
    <form method="GET" action="/staff/suppliers" class="inventory-tools">
        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
        </select>
        
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Supplier..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="/staff/suppliers" class="reset-btn">Reset</a>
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
                <th>Supplier ID</th>
                <th>Supplier Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Address</th>
            </tr>
        </thead>

        <tbody>
        @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $supplier->supplier_id }}</td>
                <td>{{ $supplier->supplier_name }}</td>
                <td>{{ $supplier->supplier_phone }}</td>
                <td>{{ $supplier->supplier_email }}</td>
                <td>{{ $supplier->supplier_address }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;">No supplier found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection