@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('stockout.index') }}">Stock Out</a>
    <span class="separator">></span>
    <span class="active">Record Stock Out</span>
</div>

<h1>Record Stock Out</h1>

<div class="report-card">
    <form method="POST" action="{{ route('stockout.store') }}">
        @csrf
        <input type="hidden" name="stock_out_id" value="{{ $stockOutId }}">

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
            <label>Quantity Used
                @error('quantity_used')
                    <span class="field-error">* {{ $message }}</span>
                @enderror
            </label>
            <input type="number" name="quantity_used">
        </div>

        <div class="form-group">
            <label>Date
                @error('stock_out_date')
                    <span class="field-error">* {{ $message }}</span>
                @enderror
            </label>
            <input type="date" name="stock_out_date">
        </div>

        <div class="form-group">
            <label>Homestay Unit
                @error('homestay_unit_id')
                    <span class="field-error">* {{ $message }}</span>
                @enderror
            </label>
            <select name="homestay_unit_id">
                <option value="">Select Homestay</option>
                @foreach($units as $unit)
                <option value="{{ $unit->homestay_unit_id }}">
                    {{ $unit->homestay_unit_id }} - {{ $unit->unit_name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-buttons">
            <a href="{{ route('stockout.index') }}" class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Record</button>
        </div>
    </form>
</div>
@endsection