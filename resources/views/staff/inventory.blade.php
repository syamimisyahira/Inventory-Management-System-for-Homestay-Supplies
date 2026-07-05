@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Inventory List</span>
</div>

<h1>Inventory List</h1>

<div class="inventory-top">
    <form method="GET" action="/staff/inventory" class="inventory-tools">
        <select name="category" class="filter-box" onchange="this.form.submit()">
            <option value="All">All Categories</option>
            <option value="Linen" {{ request('category') == 'Linen' ? 'selected' : '' }}>Linen</option>
            <option value="Toiletries" {{ request('category') == 'Toiletries' ? 'selected' : '' }}>Toiletries</option>
            <option value="Kitchen" {{ request('category') == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
            <option value="Cleaning" {{ request('category') == 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
            <option value="Food Supplies"{{ request('category') == 'Food Supplies' ? 'selected' : '' }}>Food Supplies</option>
        </select>

        <select name="sort_name" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort_name') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort_name') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <select name="sort_id" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort ID</option>
            <option value="asc" {{ request('sort_id') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort_id') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>
        
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID, Name, Description..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="/staff/inventory" class="reset-btn">Reset</a>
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
                <th>Item ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Current Quantity</th>
                <th>Min Quantity</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            @foreach($inventories as $inventory)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $inventory->item_id }}</td>
                <td>{{ $inventory->item_name }}</td>
                <td>{{ $inventory->category }}</td>
                <td class="{{ $inventory->quantity <= $inventory->minimum_quantity ? 'low-stock' : '' }}">{{ $inventory->quantity }}</td>
                <td class="min-qty">{{ $inventory->minimum_quantity }}</td>
                <td>{{ $inventory->item_description }}</td>
            </tr>
            @endforeach

            @if($inventories->isEmpty())
            <tr>
                <td colspan="7" style="text-align:center;">No inventory item found.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

@endsection