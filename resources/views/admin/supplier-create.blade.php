@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('suppliers.index') }}">Suppliers</a>
    <span class="separator">></span>
    <span class="active">Add Supplier</span>
</div>

<h1>Add Supplier</h1>


<div class="profile-form">
    <form method="POST" action="{{ route('suppliers.store') }}" novalidate>
        @csrf
        <div class="form-row">
            <input type="hidden" name="supplier_id" value="{{ $supplierId }}">
            
            <div class="form-group">
                <label>Supplier Name
                    @error('supplier_name')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="supplier_name" value="{{ old('supplier_name') }}">
            </div>

            <div class="form-group">
                <label>Phone Number
                    @error('supplier_phone')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="supplier_phone" placeholder="xxx-xxxxxxx" value="{{ old('supplier_phone') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Email
                    @error('supplier_email')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="supplier_email" placeholder="xxx@example.com" value="{{ old('supplier_email') }}">
            </div>

            <div class="form-group">
                <label>Address
                    @error('supplier_address')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="supplier_address" value="{{ old('supplier_address') }}">
            </div>
        </div>

        <div class="form-buttons">
            <a href="{{ route('suppliers.index') }}"class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Supplier</button>
        </div>
    </form>
</div>
@endsection