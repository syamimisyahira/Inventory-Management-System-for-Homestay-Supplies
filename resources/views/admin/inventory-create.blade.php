@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('inventory.index') }}">Inventory List</a>
    <span class="separator">></span>
    <span class="active">Add Item</span>
</div>

<h1>Add Item</h1>

<div class="profile-form">
    <form action="{{ route('inventory.store') }}" method="POST" novalidatex>
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Item Name
                    @error('item_name')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="item_name" value="{{ old('item_name') }}">
            </div>

            <div class="form-group">
                <label>Category
                    @error('category')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <select name="category">
                    <option value="">Select Category</option>
                    <option value="Linen"{{ old('category') == 'Linen' ? 'selected' : '' }}>Linen</option>
                    <option value="Toiletries"{{ old('category') == 'Toiletries' ? 'selected' : '' }}>Toiletries</option>
                    <option value="Kitchen"{{ old('category') == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
                    <option value="Cleaning"{{ old('category') == 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
                    <option value="Food Supplies"{{ old('category') == 'Food Supplies' ? 'selected' : '' }}>Food Supplies</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Quantity
                    @error('quantity')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="number" name="quantity" value="{{ old('quantity') }}">
            </div>

            <div class="form-group">
                <label>Minimum Quantity
                    @error('minimum_quantity')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="number" name="minimum_quantity" value="{{ old('minimum_quantity') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <input type="text" name="item_description" placeholder="Optional..." value="{{ old('item_description') }}">
        </div>

        <div class="form-buttons">
            <a href="{{ route('inventory.index') }}"class="back-btn">Back</a>
            <button type="submit"class="add-btn">Save Item</button>
        </div>
    </form>
</div>

@endsection