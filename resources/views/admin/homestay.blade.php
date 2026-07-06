@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Homestay Units</span>
</div>

<h1>Homestay Units</h1>

<div class="inventory-top">
    <a href="{{ route('homestay.create') }}" class="add-btn">+ Add Unit</a>
    
    <form method="GET" action="{{ route('homestay.index') }}" class="inventory-tools">
        <select name="status" class="filter-box" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Occupied" {{ request('status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
            <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Unit..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('homestay.index') }}" class="reset-btn">Reset</a>
    </form>
</div>

@if(session('success'))
<div class="success-box">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="error-box">{{ session('error') }}</div>
@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Unit ID</th>
                <th>Unit Name</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($homestays as $homestay)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $homestay->homestay_unit_id }}</td>
                <td>{{ $homestay->unit_name }}</td>
                <td>{{ $homestay->unit_location }}</td>
                <td><span class="status-badge {{ strtolower($homestay->unit_status) }}">{{ $homestay->unit_status }}</span></td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $homestay->homestay_unit_id }}"
                        data-name="{{ $homestay->unit_name }}"
                        data-location="{{ $homestay->unit_location }}"
                        data-status="{{ $homestay->unit_status }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $homestay->homestay_unit_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;">No homestay unit found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Homestay Unit</h2>

        <form id="editForm" method="POST" action="{{ session('openModalId') ? '/homestay/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Unit ID</label>
                <input type="text" name="homestay_unit_id" id="edit_unit_id"  value="{{ old('homestay_unit_id') }}"readonly>
            </div>

            <div class="form-group">
                <label>Unit Name
                    @error('unit_name')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="unit_name" id="edit_unit_name" value="{{ old('unit_name') }}">
            </div>

            <div class="form-group">
                <label>Location
                    @error('unit_location')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text" name="unit_location" id="edit_location" value="{{ old('unit_location') }}">
            </div>

            <div class="form-group">
                <label>Status
                    @error('unit_status')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>
                <select name="unit_status" id="edit_status">
                    <option value="Available" {{ old('unit_status') == 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Occupied" {{ old('unit_status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="Maintenance" {{ old('unit_status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update Unit</button>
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

        <h2>Delete Homestay Unit?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteUnitId"></strong>?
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
    const closeBtn = document.getElementById('closeModal');
    const editButtons = document.querySelectorAll('.openEditModal');
    const form = document.getElementById('editForm');

    editButtons.forEach(button => {
        button.addEventListener('click', function(){
            let unitId = this.dataset.id;

            document.getElementById('edit_unit_id').value = this.dataset.id;
            document.getElementById('edit_unit_name').value = this.dataset.name;
            document.getElementById('edit_location').value = this.dataset.location;
            document.getElementById('edit_status').value = this.dataset.status;
            form.action = "/homestay/" + unitId;
            modal.style.display = "flex";
        });
    });

    closeBtn.addEventListener('click', function(){
        modal.style.display = "none";
        form.reset();
        document.querySelectorAll('.field-error').forEach(error => {
            error.remove();
        });
    });

    const deleteModal = document.getElementById('deleteModal');
    const deleteButtons = document.querySelectorAll('.openDeleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const closeDeleteModal = document.getElementById('closeDeleteModal');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(){
            let unitId = this.dataset.id;

            document.getElementById('deleteUnitId').textContent = unitId;

            deleteForm.action = "/homestay/" + unitId;
            deleteModal.style.display = "flex";
        });
    });

    closeDeleteModal.addEventListener('click',
        function(){
            deleteModal.style.display = "none";
        }
    );

    window.addEventListener('click',function(e) {
        if(e.target === modal){
            modal.style.display = "none";
            form.reset();
            document.querySelectorAll('.field-error').forEach(error => {
                error.remove();
            });
        }

        if(e.target === deleteModal){
            deleteModal.style.display = "none";
        }
    });
});
</script>

@if(session('openModal'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('editModal').style.display = 'flex';
});
</script>
@endif

@endsection