@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Stock In</span>
</div>

<h1>Stock In</h1>

<div class="inventory-top">
    <a href="{{ route('stockin.create') }}" class="add-btn">+ Add Stock In</a>
    
    <form method="GET" action="{{ route('stockin.index') }}" class="inventory-tools">
        <select name="date_filter" class="filter-box" onchange="this.form.submit()">
            <option value="">All Time</option>
            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
            <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
            <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('stockin.index') }}" class="reset-btn">Reset</a>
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
                <th>Stock In ID</th>
                <th>Item Name</th>
                <th>Quantity Added</th>
                <th>Date</th>
                <th>Supplier Name</th>
                <th>Recorded By</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($records as $record)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $record->stock_in_id }}</td>
                <td>{{ $record->inventory->item_name ?? '-' }}</td>
                <td>{{ $record->quantity_added }}</td>
                <td>{{ $record->stock_in_date }}</td>
                <td>{{ $record->supplier->supplier_name ?? '-' }}</td>
                <td>{{ $record->recorded_by }}</td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $record->stock_in_id }}"
                        data-itemid="{{ $record->item_id }}"
                        data-itemname="{{ $record->inventory->item_name ?? '' }}"
                        data-quantity="{{ $record->quantity_added }}"
                        data-date="{{ $record->stock_in_date }}"
                        data-supplier="{{ $record->supplier_id }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>

                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $record->stock_in_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;">No stock in record found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Stock In</h2>

        <form id="editForm" method="POST" action="{{ session('openModalId') ? '/stockin/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Stock In ID</label>
                <input type="text" name="stock_in_id" id="edit_stock_in_id" value="{{ old('stock_in_id') }}" readonly>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Item</label>
                    <input type="text" name="item_name" id="edit_item_display" value="{{ old('item_name') }}" readonly>
                </div>

                <div class="form-group">
                    <label>Quantity Added
                        @error('quantity_added')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="quantity_added" id="edit_quantity" value="{{ old('quantity_added') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Date
                        @error('stock_in_date')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="date" name="stock_in_date" id="edit_date" value="{{ old('stock_in_date') }}">
                </div>

                <div class="form-group">
                    <label>Supplier
                        @error('supplier_id')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <select name="supplier_id" id="edit_supplier_id" value="{{ old('supplier_id') }}">
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_id }}" 
                                {{ old('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                                {{ $supplier->supplier_id }} - {{ $supplier->supplier_name }} 
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update Record</button>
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

        <h2>Delete Stock In Record?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteRecordId"></strong>?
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
            let id = this.dataset.id;
            let itemDisplay = this.dataset.itemid + " - " + this.dataset.itemname;

            document.getElementById('edit_stock_in_id').value = this.dataset.id;
            document.getElementById('edit_item_display').value = itemDisplay;
            document.getElementById('edit_quantity').value = this.dataset.quantity;
            document.getElementById('edit_date').value = this.dataset.date;
            document.getElementById('edit_supplier_id').value = this.dataset.supplier;

            form.action = "/stockin/" + id;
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
            let id = this.dataset.id;

            document.getElementById('deleteRecordId').textContent = id;

            deleteForm.action = "/stockin/" + id;
            deleteModal.style.display = "flex";
        });

    });

    document.getElementById('closeDeleteModal').addEventListener('click', function(){
        deleteModal.style.display = "none";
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