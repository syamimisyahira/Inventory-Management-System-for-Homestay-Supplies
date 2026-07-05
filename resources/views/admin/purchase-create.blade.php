@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>Admin</span>
    <span class="separator">></span>
    <a href="{{ route('purchase.index') }}">Purchase Record</a>
    <span class="separator">></span>
    <span class="active">Add Purchase</span>
</div>

<h1>Add Purchase</h1>

<div class="profile-form">
    <form action="{{ route('purchase.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        <input type="hidden" name="purchase_id" value="{{ $purchaseId }}">
        
        <div class="form-row">
            <div class="form-group">
                <label>Item
                    @error('item_id')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <select name="item_id">
                    <option value="">Select Item</option>
                    @foreach($inventories as $inventory)
                        <option
                            value="{{ $inventory->item_id }}"
                            {{ old('item_id') == $inventory->item_id ? 'selected' : '' }}>
                            {{ $inventory->item_id }} - {{ $inventory->item_name }}
                        </option>
                    @endforeach
                </select>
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
                        <option
                            value="{{ $supplier->supplier_id }}"
                            {{ old('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                            {{ $supplier->supplier_id }} - {{ $supplier->supplier_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Quantity Purchased
                    @error('quantity_purchased')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="number" min="1" name="quantity_purchased" value="{{ old('quantity_purchased') }}">
            </div>

            <div class="form-group">
                <label>Purchase Cost (RM)
                    @error('purchase_cost')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="number" step="0.01" min="0" name="purchase_cost" value="{{ old('purchase_cost') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Image (optional)
                    @error('receipt_file')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="file" name="receipt_file" accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <div class="form-group">
                <label>Purchase Date
                    @error('purchase_date')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="date" name="purchase_date" value="{{ old('purchase_date') }}">
            </div>
        </div>

        <div class="form-buttons">
            <a href="{{ route('purchase.index') }}" class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Purchase</button>
        </div>
    </form>
</div>
@endsection