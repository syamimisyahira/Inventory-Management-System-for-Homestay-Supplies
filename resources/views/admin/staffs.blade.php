@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Staff Accounts</span>
</div>

<h1>Staff Accounts</h1>

<div class="inventory-top">
    <a href="{{ route('staffs.create') }}" class="add-btn">+ Create Account</a>

    <form method="GET" action="{{ route('staffs.index') }}" class="inventory-tools">
        <select name="account_status" class="filter-box" onchange="this.form.submit()">
            <option value="All">All Status</option>
            <option value="Active" {{ request('account_status') == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Deactivated" {{ request('account_status') == 'Deactivated' ? 'selected' : '' }}>Deactivated</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Staff..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('staffs.index') }}" class="reset-btn">Reset</a>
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
                <th>Staff ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($staffs as $staff)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $staff->staff_id }}</td>
                <td>{{ $staff->full_name }}</td>
                <td>{{ $staff->email }}</td>
                <td>{{ $staff->phone_number }}</td>
                <td><span class="status-badge {{ strtolower($staff->account_status) }}">{{ $staff->account_status }}</span></td>
                <td>{{ $staff->created_date }}</td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $staff->staff_id }}"
                        data-name="{{ $staff->full_name }}"
                        data-email="{{ $staff->email }}"
                        data-phone="{{ $staff->phone_number }}"
                        data-status="{{ $staff->account_status }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>

                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $staff->staff_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;">No staff account found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Staff</h2>
        
        <form id="editForm" method="POST" action="/staffs" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Staff ID</label>
                <input type="text" name="staff_id" id="edit_staff_id" value="{{ old('staff_id') }}" readonly>
            </div>

            <div class="form-group">
                <label>Full Name
                    @error('full_name')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="full_name" id="edit_name" value="{{ old('full_name') }}">
            </div>

            <div class="form-group">
                <label>Email
                    @error('email')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="email" id="edit_email" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label>Phone Number
                    @error('phone_number')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="phone_number" id="edit_phone" value="{{ old('phone_number') }}">
            </div>

            <div class="form-group">
                <label>Status
                        @error('account_status')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                </label>
                <select name="account_status" id="edit_status">
                    <option value="Active" {{ old('account_status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Deactivated" {{ old('Deactivated') == 'Deactivated' ? 'selected' : '' }}>Deactivated</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update Staff</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE MODAL --}}
<div id="deleteModal" class="modal">
    <div class="delete-modal-box">
        <div class="delete-icon-wrap">
            <i class="bi bi-exclamation-lg"></i>
        </div>

        <h2>Delete Staff?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteStaffId"></strong>?
        </p>

        <p class="delete-warning">
            This action cannot be undone.
        </p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="delete-modal-actions">
                <button type="button" id="closeDeleteModal" class="cancel-delete-btn">Cancel</button>
                <button type="submit" class="confirm-delete-btn">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');

    document.querySelectorAll('.openEditModal').forEach(button => {
        button.addEventListener('click', function(){
            let staffId = this.dataset.id;

            document.getElementById('edit_staff_id').value = staffId;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_phone').value = this.dataset.phone;
            document.getElementById('edit_status').value = this.dataset.status;

            form.action = "/staffs/" + staffId;
            modal.style.display = "flex";
        });
    });

    document.getElementById('closeModal').addEventListener('click', function(){
        modal.style.display = "none";
        form.reset();
        document.querySelectorAll('.field-error').forEach(error => {
            error.remove();
        });
    });

    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    document.querySelectorAll('.openDeleteModal').forEach(button => {
        button.addEventListener('click', function(){
            let staffId = this.dataset.id;

            document.getElementById('deleteStaffId').textContent = staffId;

            deleteForm.action = "/staffs/" + staffId;
            deleteModal.style.display = "flex";
        });
    });

    window.addEventListener('click', function(e){
        if(e.target === modal){
            modal.style.display = "none";
        }

        if(e.target === deleteModal){
            deleteModal.style.display = "none";
        }
    });

    document.getElementById('closeDeleteModal').addEventListener('click', function(){
        deleteModal.style.display = "none";
    });
});
</script>

@if(session('openModal'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');

    modal.style.display = 'flex';
    form.action = "/staffs/{{ session('openModalId') }}";

    document.getElementById('edit_staff_id').value = "{{ old('staff_id') }}";
    document.getElementById('edit_name').value = "{{ old('full_name') }}";
    document.getElementById('edit_email').value = "{{ old('email') }}";
    document.getElementById('edit_phone').value = "{{ old('phone_number') }}";
    document.getElementById('edit_status').value = "{{ old('account_status') }}";
});
</script>
@endif

@endsection