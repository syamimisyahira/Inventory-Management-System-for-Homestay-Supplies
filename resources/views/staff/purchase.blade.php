@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Purchase Record</span>
</div>

<h1>Purchase Record</h1>

<div class="inventory-top">
    <form method="GET" action="/staff/purchase" class="inventory-tools">
        <select name="supplier_id" class="filter-box" onchange="this.form.submit()">
            <option value="All">All Suppliers</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->supplier_id }}"
                    {{ request('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                    {{ $supplier->supplier_name }}
                </option>
            @endforeach
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>
        
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="/staff/purchase" class="reset-btn">Reset</a>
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
                <th>Purchase ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Cost (RM)</th>
                <th>Date</th>
                <th>Supplier</th>
                <th>Image</th>
            </tr>
        </thead>

        <tbody>
            @forelse($purchases as $purchase)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $purchase->purchase_id }}</td>
                <td>{{ $purchase->item_name }}</td>
                <td>{{ $purchase->quantity_purchased }}</td>
                <td>{{ $purchase->purchase_cost }}</td>
                <td>{{ $purchase->purchase_date }}</td>
                <td>{{ $purchase->supplier_name }}</td>
                <td>
                @if($purchase->receipt_file)
                <a href="{{ asset('storage/'.$purchase->receipt_file) }}" target="_blank" class="view-icon"><i class="bi bi-eye-fill"></i></a>
                @else
                No File
                @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;">No purchase record found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection