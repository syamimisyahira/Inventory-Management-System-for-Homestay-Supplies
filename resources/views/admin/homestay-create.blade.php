@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('homestay.index') }}">Homestay Units</a>
    <span class="separator">></span>
    <span class="active">Add Homestay Units</span>
</div>

<h1>Add Homestay Units</h1>

<div class="profile-form">
    <form method="POST" action="{{ route('homestay.store') }}" novalidate>
        @csrf
        <input type="hidden" name="homestay_unit_id" value="{{ $unitId }}">

        <div class="form-group">
            <label>Unit Name
                @error('unit_name')
                    <span class="field-error">* {{ $message }}</span>
                @enderror
            </label>
            <input type="text" name="unit_name" value="{{ old('unit_name') }}">
        </div>

        <div class="form-group">
            <label>Location
                @error('unit_location')
                    <span class="field-error">* {{ $message }}</span>
                @enderror
            </label>
            <input type="text" name="unit_location" value="{{ old('unit_location') }}">
        </div>

        <input type="hidden" name="unit_status" value="Available">

        <div class="form-buttons">
            <a href="{{ route('homestay.index') }}" class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Unit</button>
        </div>
    </form>
</div>
@endsection