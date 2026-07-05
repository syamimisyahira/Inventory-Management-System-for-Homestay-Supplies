@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('stockin.index') }}">Stock In</a>
    <span class="separator">></span>
    <span class="active">Record Stock In</span>
</div>

<h1>Record Stock In</h1>

<div class="report-card">
    <form action="{{ route('stockin.store') }}" method="POST">
    @csrf
    <input type="hidden" name="stock_in_id" value="{{ $stockInId }}">

    <div class="form-group">
        <label>Item
            @error('item_id')
                <span class="field-error">* {{ $message }}</span>
            @enderror
        </label>
        <select name="item_id">
            <option value="">Select Item</option>
            @foreach($items as $item)
            <option value="{{ $item->item_id }}">
                {{ $item->item_id }} - {{ $item->item_name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Quantity Added
            @error('quantity_added')
                <span class="field-error">* {{ $message }}</span>
            @enderror
        </label>
        <input type="number" name="quantity_added">
    </div>

    <div class="form-group">
        <label>Stock In Date
            @error('stock_in_date')
                <span class="field-error">* {{ $message }}</span>
            @enderror
        </label>
        <input type="date" name="stock_in_date">
    </div>

    <div class="form-group">
        <label>Supplier
            @error('supplier_id')
                <span class="field-error">* {{ $message }}</span>
            @enderror
        </label>
        <select name="supplier_id">
            <option value="">Select Supplier</option>
            @foreach($suppliers as $supplier)
            <option value="{{ $supplier->supplier_id }}">
                {{ $supplier->supplier_id }} - {{ $supplier->supplier_name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-buttons">
        <a href="{{ route('stockin.index') }}" class="back-btn">Back</a>
        <button type="submit" class="add-btn">Save Record</button>
    </div>
    </form>
</div>

@endsection