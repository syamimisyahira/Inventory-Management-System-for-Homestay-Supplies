@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Stock In</span>
</div>

<h1>Stock In</h1>

<div class="inventory-top">
    <a href="/staff/stockin/create" class="add-btn">+ Add Stock In</a>
    <form method="GET" action="/staff/stockin" class="inventory-tools">
        <select name="date_filter" class="filter-box" onchange="this.form.submit()">
            <option value="">All Time</option>
            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
            <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
            <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>
        
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="/staff/stockin" class="reset-btn">Reset</a>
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
                <th>Stock In ID</th>
                <th>Item Name</th>
                <th>Quantity Added</th>
                <th>Date</th>
                <th>Supplier Name</th>
                <th>Recorded By</th>
            </tr>
        </thead>

        <tbody>
        @forelse($records as $record)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $record->stock_in_id }}</td>
            <td>{{ $record->inventory->item_name ?? '-' }}</td>
            <td>{{ $record->quantity_added }}</td>
            <td>{{ $record->stock_in_date }}</td>
            <td>{{ $record->supplier->supplier_name ?? '-' }}</td>
            <td>{{ $record->recorded_by }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align:center;">No stock in record found.</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection