@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Stock Out</span>
</div>

<h1>Stock Out</h1>

<div class="inventory-top">
    <a href="{{ route('stockout.create') }}" class="add-btn">+ Record Stock Out</a>

    <form method="GET" action="{{ route('stockout.index') }}" class="inventory-tools">
        <select name="unit_filter" class="filter-box" onchange="this.form.submit()">
            <option value="">All Units</option>
            @foreach($units as $unit)
                <option value="{{ $unit->homestay_unit_id }}"
                    {{ request('unit_filter') == $unit->homestay_unit_id ? 'selected' : '' }}>
                    {{ $unit->unit_name }}
                </option>
            @endforeach
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('stockout.index') }}" class="reset-btn">Reset</a>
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
                <th>Stock Out ID</th>
                <th>Item Name</th>
                <th>Quantity Used</th>
                <th>Homestay Unit Name</th>
                <th>Date</th>
                <th>Recorded By</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($records as $record)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $record->stock_out_id }}</td>
                <td>{{ $record->inventory->item_name ?? '-' }}</td>
                <td>{{ $record->quantity_used }}</td>
                <td>{{ $record->homestay->unit_name ?? '-' }}</td>
                <td>{{ $record->stock_out_date }}</td>
                <td>{{ $record->recorded_by }}</td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $record->stock_out_id }}"
                        data-itemid="{{ $record->item_id }}"
                        data-itemname="{{ $record->inventory->item_name ?? '' }}"
                        data-unitid="{{ $record->homestay_unit_id }}"
                        data-unitname="{{ $record->homestay->unit_name ?? '' }}"
                        data-quantity="{{ $record->quantity_used }}"
                        data-date="{{ $record->stock_out_date }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>

                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $record->stock_out_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">No stock out record found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Stock Out</h2>
        
        <form id="editForm" method="POST" action="{{ session('openModalId') ? '/stockout/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Stock Out ID</label>
                <input type="text" name="stock_out_id" id="edit_stock_out_id" value="{{ old('stock_out_id') }}" readonly>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Item</label>
                    <input type="text" id="edit_item_name" value="{{ old('item_id') }}" readonly>
                    <input type="hidden" name="item_id" id="edit_item_id" value="{{ old('item_id') }}">
                </div>

                <div class="form-group">
                    <label>Quantity Used
                        @error('quantity_used')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="quantity_used" id="edit_quantity_used" value="{{ old('quantity_used') }}">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Homestay Unit
                        @error('homestay_unit_id')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <select name="homestay_unit_id" id="edit_unit_id" value="{{ old('homestay_unit_id') }}">
                        @foreach($units as $unit)
                            <option value="{{ $unit->homestay_unit_id }}"
                                {{ old('homestay_unit_id') == $unit->homestay_unit_id ? 'selected' : '' }}>
                                {{ $unit->homestay_unit_id }} - {{ $unit->unit_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Date
                        @error('stock_out_date')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="date" name="stock_out_date" id="edit_stock_out_date" value="{{ old('stock_out_date') }}">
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

        <h2>Delete Stock Out Record?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteStockOutId"></strong>?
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
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editModal');
    const editButtons = document.querySelectorAll('.openEditModal');
    const editForm = document.getElementById('editForm');

    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            let id = this.dataset.id;

            document.getElementById('edit_stock_out_id').value = id;
            document.getElementById('edit_quantity_used').value = this.dataset.quantity;
            document.getElementById('edit_stock_out_date').value = this.dataset.date;
            document.getElementById('edit_item_id').value = this.dataset.itemid;
            document.getElementById('edit_item_name').value = this.dataset.itemid + " - " + this.dataset.itemname;
            document.getElementById('edit_unit_id').value = this.dataset.unitid;

            editForm.action = "/stockout/" + id;
            editModal.style.display = "flex";
        });
    });

    document.getElementById('closeModal').addEventListener('click', function () {
        editModal.style.display = "none";
        editForm.reset();
        document.querySelectorAll('.field-error').forEach(error => {
            error.remove();
        });
    });

    const deleteModal = document.getElementById('deleteModal');
    const deleteButtons = document.querySelectorAll('.openDeleteModal');
    const deleteForm = document.getElementById('deleteForm');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            let id = this.dataset.id;

            document.getElementById('deleteStockOutId').textContent = id;

            deleteForm.action = "/stockout/" + id;
            deleteModal.style.display = "flex";
        });
    });

    document.getElementById('closeDeleteModal').addEventListener('click', function () {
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