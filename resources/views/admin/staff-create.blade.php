@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <a href="{{ route('staffs.index') }}">Staff Accounts</a>
    <span class="separator">></span>
    <span class="active">Add Staff</span>
</div>

<h1>Add Staff</h1>

<div class="profile-form">
    <form action="{{ route('staffs.store') }}" method="POST" novalidate>
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Full Name
                    @error('full_name')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="full_name" value="{{ old('full_name') }}">
            </div>

            <div class="form-group">
                <label>Email
                    @error('email')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="email" placeholder="xxx@example.com" value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone Number
                    @error('phone_number')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="phone_number" placeholder="xxx-xxxxxxx " value="{{ old('phone_number') }}">
            </div>

            <div class="form-group">
                <label>Password
                    @error('password')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="password" name="password" placeholder="At least 6 characters...">
            </div>
        </div>

        <div class="form-buttons">
            <a href="{{ route('staffs.index') }}" class="back-btn">Back</a>
            <button type="submit" class="add-btn">Save Staff</button>
        </div>
    </form>
</div>

@endsection