@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>Admin</span>
    <span class="separator">></span>
    <span class="active">Purchase Record</span>
</div>

<h1>Purchase Record</h1>

<div class="inventory-top">
    <a href="{{ route('purchase.create') }}" class="add-btn">+ Add Purchase</a>

    <form method="GET" action="{{ route('purchase.index') }}" class="inventory-tools" onchange="this.form.submit()">
        <select name="supplier_id" class="filter-box" onchange="this.form.submit()">
            <option value="All">All Suppliers</option>
            @foreach($suppliers as $supplier)
                <option 
                    value="{{ $supplier->supplier_id }}"
                    {{ request('supplier_id') == $supplier->supplier_id ? 'selected' : '' }}>
                    {{ $supplier->supplier_name }}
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
        <a href="{{ route('purchase.index') }}" class="reset-btn">Reset</a>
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
                <th>Purchase ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Cost (RM)</th>
                <th>Date</th>
                <th>Supplier</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($purchases as $purchase)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $purchase->purchase_id }}</td>
                <td>{{ $purchase->item_name }}</td>
                <td>{{ $purchase->quantity_purchased }}</td>
                <td>{{ $purchase->purchase_cost }}</td>
                <td>{{ $purchase->purchase_date }}</td>
                <td>{{ $purchase->supplier_name }}</td>
                <td>
                    @if($purchase->receipt_file)
                    <a href="{{ asset('storage/'.$purchase->receipt_file) }}" target="_blank" class="view-icon"><i class="bi bi-eye-fill"></i></a>
                    @else
                    No File
                    @endif
                </td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $purchase->purchase_id }}"
                        data-item-id="{{ $purchase->item_id }}"
                        data-item-name="{{ $purchase->inventory->item_id }} - {{ $purchase->inventory->item_name }}"
                        data-supplier-id="{{ $purchase->supplier_id }}"
                        data-supplier-name="{{ $purchase->supplier->supplier_id }} - {{ $purchase->supplier->supplier_name }}"
                        data-quantity="{{ $purchase->quantity_purchased }}"
                        data-cost="{{ $purchase->purchase_cost }}"
                        data-date="{{ $purchase->purchase_date }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $purchase->purchase_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;">No purchase record found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Purchase</h2>
        
        <form id="editForm" method="POST" enctype="multipart/form-data" action="{{ session('openModalId') ? '/purchase/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Purchase ID</label>
                <input type="text" name="purchase_id" id="edit_purchase_id" value="{{ old('purchase_id') }}"readonly>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Item</label>
                    <input type="text" id="edit_item_name" value="{{ old('item_id') }}" readonly>
                    <input type="hidden" name="item_id" id="edit_item_id" value="{{ old('item_id') }}">
                </div>

                <div class="form-group">
                    <label>Supplier</label>
                    <select name="supplier_id" id="edit_supplier_id">
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_id }}">
                                {{ $supplier->supplier_id }} - {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Quantity
                        @error('quantity_purchased')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="quantity_purchased" id="edit_quantity" value="{{ old('quantity_purchased') }}">
                </div>

                <div class="form-group">
                    <label>Cost
                        @error('purchase_cost')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" step="0.01" name="purchase_cost" id="edit_cost" value="{{ old('purchase_cost') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Date
                        @error('purchase_date')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="date" name="purchase_date" id="edit_date" value="{{ old('purchase_date') }}">
                </div>

                <div class="form-group">
                    <label>Image(Optional)
                        @error('receipt_file')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="file" name="receipt_file" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update Purchase</button>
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

        <h2>Delete Purchase?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deletePurchaseId"></strong>?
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
            let purchaseId = this.dataset.id;

            document.getElementById('edit_purchase_id').value = purchaseId;
            document.getElementById('edit_item_id').value = button.dataset.itemId;
            document.getElementById('edit_item_name').value = button.dataset.itemName;
            document.getElementById('edit_supplier_id').value = button.dataset.supplierId;
            document.getElementById('edit_quantity').value = this.dataset.quantity;
            document.getElementById('edit_cost').value = this.dataset.cost;
            document.getElementById('edit_date').value = this.dataset.date;

            form.action = "/purchase/" + purchaseId;
            modal.style.display = "flex";
        });
    });

    document.getElementById('closeModal').addEventListener('click',function(){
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
            let purchaseId = this.dataset.id;

            document.getElementById('deletePurchaseId').textContent = purchaseId;

            deleteForm.action = "/purchase/" + purchaseId;
            deleteModal.style.display = "flex";
        });
    });

    document.getElementById('closeDeleteModal').addEventListener('click',function(){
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