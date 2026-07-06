@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Suppliers</span>
</div>

<h1>Suppliers</h1>

<div class="inventory-top">
    <a href="{{ route('suppliers.create') }}" class="add-btn">+ Add Supplier</a>
    
    <form method="GET" action="{{ route('suppliers.index') }}" class="inventory-tools">
        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Supplier..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('suppliers.index') }}" class="reset-btn">Reset</a>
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
                <th>Supplier ID</th>
                <th>Supplier Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $supplier->supplier_id }}</td>
                <td>{{ $supplier->supplier_name }}</td>
                <td>{{ $supplier->supplier_phone }}</td>
                <td>{{ $supplier->supplier_email }}</td>
                <td>{{ $supplier->supplier_address }}</td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $supplier->supplier_id }}"
                        data-name="{{ $supplier->supplier_name }}"
                        data-phone="{{ $supplier->supplier_phone }}"
                        data-email="{{ $supplier->supplier_email }}"
                        data-address="{{ $supplier->supplier_address }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $supplier->supplier_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">No supplier found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Supplier</h2>

        <form id="editForm" method="POST" action="{{ session('openModalId') ? '/suppliers/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Supplier ID</label>
                <input type="text" name="supplier_id" id="edit_supplier_id" value="{{ old('supplier_id') }}" readonly>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Supplier Name
                        @error('supplier_name')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="supplier_name" id="edit_supplier_name" value="{{ old('supplier_name') }}">
                </div>

                <div class="form-group">
                    <label>Phone Number
                        @error('supplier_phone')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="supplier_phone" id="edit_supplier_phone" value="{{ old('supplier_phone') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email
                        @error('supplier_email')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="supplier_email" id="edit_supplier_email" value="{{ old('supplier_email') }}">
                </div>

                <div class="form-group">
                    <label>Address
                        @error('supplier_address')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="supplier_address" id="edit_supplier_address" value="{{ old('supplier_address') }}">
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal"class="back-btn">Cancel</button>
                <button type="submit"class="add-btn">Update Supplier</button>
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

        <h2>Delete Supplier?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteSupplierId"></strong>?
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
            let supplierId = this.dataset.id;

            document.getElementById('edit_supplier_id').value = supplierId;
            document.getElementById('edit_supplier_name').value = this.dataset.name;
            document.getElementById('edit_supplier_phone').value = this.dataset.phone;
            document.getElementById('edit_supplier_email').value = this.dataset.email;
            document.getElementById('edit_supplier_address').value = this.dataset.address;

            form.action = "/suppliers/" + supplierId;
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
            let supplierId = this.dataset.id;

            document.getElementById('deleteSupplierId').textContent = supplierId;

            deleteForm.action = "/suppliers/" + supplierId;
            deleteModal.style.display = "flex";
        });

    });

    closeDeleteModal.addEventListener('click', function(){
        deleteModal.style.display = "none";
    });

    window.addEventListener('click', function(e){
        if(e.target === modal){
            modal.style.display = "none";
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