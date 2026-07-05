@extends('layouts.app')

@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Profile</span>
</div>

<h1>Profile</h1>

@if(session('success'))
<div class="success-box">{{ session('success') }}</div>
@endif

<div class="profile-header">
    <div class="profile-user">
        <div class="profile-avatar">
            @php
                $nameParts = explode(' ', $user->full_name);
                $initials = '';

                foreach($nameParts as $part){
                    $initials .= strtoupper(substr($part, 0, 1));
                }
            @endphp

            {{ $initials }}
        </div>

        <span><strong>{{ $user->full_name }}</strong></span>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="back-btn"><i class="bi bi-box-arrow-right"></i> Log Out</button>
    </form>
</div>

<div class="profile-form">
    <div class="{{ session('role') == 'staff' ? 'form-row-profile' : 'form-row-admin' }}">
        <div class="form-group">
            <label>ID</label>
            <input type="text" value="{{ session('user_id') }}" readonly>
        </div>

        <div class="form-group">
            <label>Role</label>
            <input type="text" value="{{ strtoupper(session('role')) }}" readonly>
        </div>

        @if(session('role') == 'staff')
        <div class="form-group">
            <label>Status</label>
            <input type="text" value="{{ $user->account_status }}" readonly>
        </div>
        @endif
    </div>

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" value="{{ $user->full_name }}" readonly>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Email</label>
            <input type="text" value="{{ $user->email }}" readonly>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" value="{{ $user->phone_number }}" readonly>
        </div>
    </div>

    <button type="button" id="openProfileModal" class="add-btn profile-btn">Edit Profile</button>
</div>


<div id="profileModal" class="modal">
    <div class="modal-content">
        <h2>Edit Profile</h2>
        
        <form method="POST" action="{{ route('profile.update') }}" novalidate autocomplete="off">
            @csrf
            @method('PUT')
            <div class="{{ session('role') == 'staff' ? 'form-row-profile' : 'form-row-admin' }}">
                <div class="form-group">
                    <label>ID</label>
                    <input type="text" value="{{ session('user_id') }}" readonly>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <input type="text" value="{{ strtoupper(session('role')) }}" readonly>
                </div>

                @if(session('role') == 'staff')
                <div class="form-group">
                    <label>Status</label>
                    <input type="text" value="{{ $user->account_status }}" readonly>
                </div>
                @endif
            </div>

            <div class="form-group">
                <label>Full Name
                    @error('full_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="full_name" value="{{ $user->full_name }}">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="email" name="email" value="{{ $user->email }}" >
                </div>

                <div class="form-group">
                    <label>Phone Number
                        @error('phone_number')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="phone_number" value="{{ $user->phone_number }}" >
                </div>
            </div>

            <div class="form-group password-toggle-group">
                <label for="togglePassword">Change Password?</label>
                <label class="switch">
                    <input type="checkbox" id="togglePassword">
                    <span class="slider"></span>
                </label>
            </div>

            <div id="passwordSection" style="display:none;">
                <div class="form-row">
                    <div class="form-group">
                        <label>Old Password
                            @error('old_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </label>
                        <input type="password" name="old_password" autocomplete="current-password">
                    </div>

                    <div class="form-group">
                        <label>New Password
                            @error('new_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </label>
                        <input type="password" name="new_password" placeholder="At least 6 characters..." autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirm Password
                        @error('confirm_password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </label>
                    <input type="password" name="confirm_password" placeholder="Confirm your password..." autocomplete="new-password">
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeProfileModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('profileModal');

    document.getElementById('openProfileModal').addEventListener('click', function(){
        modal.style.display = 'flex';

        // reset password section
        document.getElementById('togglePassword').checked = false;
        document.getElementById('passwordSection').style.display = 'none';

        // clear all password fields
        document.querySelector('[name="old_password"]').value = '';
        document.querySelector('[name="new_password"]').value = '';
        document.querySelector('[name="confirm_password"]').value = '';
    });

    document.getElementById('closeProfileModal').addEventListener('click', function(){
        modal.style.display = 'none';
    });

    const togglePassword = document.getElementById('togglePassword');
    const passwordSection = document.getElementById('passwordSection');

    togglePassword.addEventListener('change', function(){
        if(this.checked){
            passwordSection.style.display = 'block';
        } else {
            passwordSection.style.display = 'none';

            document.querySelector('[name="old_password"]').value = '';
            document.querySelector('[name="new_password"]').value = '';
            document.querySelector('[name="confirm_password"]').value = '';
        }
    });
});
</script>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function(){
        document.getElementById('profileModal').style.display = 'flex';
        if(
            "{{ old('old_password') }}" !== "" ||
            "{{ old('new_password') }}" !== "" ||
            "{{ old('confirm_password') }}" !== ""
        ){
            document.getElementById('togglePassword').checked = true;
            document.getElementById('passwordSection').style.display = 'block';
        }
    });
</script>
@endif
@endsection