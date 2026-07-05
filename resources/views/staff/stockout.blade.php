@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Stock Out</span>
</div>

<h1>Stock Out</h1>

<div class="inventory-top">
    <a href="/staff/stockout/create" class="add-btn">+ Record Stock Out</a>
    <form method="GET" action="/staff/stockout" class="inventory-tools">
        <select name="unit_filter" class="filter-box" onchange="this.form.submit()">
            <option value="">All Units</option>
            @foreach($units as $unit)
                <option value="{{ $unit->homestay_unit_id }}"
                    {{ request('unit_filter') == $unit->homestay_unit_id ? 'selected' : '' }}>
                    {{ $unit->unit_name }}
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
        <a href="/staff/stockout" class="reset-btn">Reset</a>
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
                <th>Stock Out ID</th>
                <th>Item Name</th>
                <th>Quantity Used</th>
                <th>Homestay Unit Name</th>
                <th>Date</th>
                <th>Recorded By</th>
            </tr>
        </thead>

        <tbody>
        @forelse($records as $record)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $record->stock_out_id }}</td>
            <td>{{ $record->inventory->item_name ?? '-' }}</td>
            <td>{{ $record->quantity_used }}</td>
            <td>{{ $record->homestay->unit_name ?? '-' }}</td>
            <td>{{ $record->stock_out_date }}</td>
            <td>{{ $record->recorded_by }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center;">No stock out record found.</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection