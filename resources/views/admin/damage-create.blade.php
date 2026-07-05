@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('damage.index') }}">Damage / Missing</a>
    <span class="separator">></span>
    <span class="active">Record Damage / Missing</span>
</div>

<h1>Record Damage / Missing</h1>

<div class="profile-form">
    <form action="{{ route('damage.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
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
                    <option value="{{ $inventory->item_id }}">
                        {{ $inventory->item_id }} - {{ $inventory->item_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Report Date
                    @error('report_date')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="date" name="report_date" value="{{ old('report_date') }}" >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Type
                    @error('report_type')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <select name="report_type" >
                    <option value="">Select Type</option>
                    <option value="Damaged" >Damaged</option>
                    <option value="Missing" >Missing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Attachment (Optional)</label>
                <input type="file" name="attachment_file" accept=".jpg,.jpeg,.png,.pdf">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Quantity
                    @error('quantity')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="number" min="1" name="quantity" value="{{ old('quantity') }}" >
            </div>

            <div class="form-group">
                <label>Notes
                    @error('report_notes')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="report_notes" value="{{ old('report_notes') }}" placeholder="Optional...">
            </div>
        </div>

        <div class="form-buttons">
            <a href="{{ route('damage.index') }}" class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Record</button>
        </div>
    </form>
</div>
@endsection