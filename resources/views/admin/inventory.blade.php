@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Inventory List</span>
</div>

<h1>Inventory List</h1>

<div class="inventory-top">
    <a href="{{ route('inventory.create') }}" class="add-btn">+ Add Item</a>

    <form method="GET" action="{{ route('inventory.index') }}" class="inventory-tools">
        <select name="category" class="filter-box" onchange="this.form.submit()">
            <option value="All">All Categories</option>
            <option value="Linen" {{ request('category') == 'Linen' ? 'selected' : '' }}>Linen</option>
            <option value="Toiletries"{{ request('category') == 'Toiletries' ? 'selected' : '' }}>Toiletries</option>
            <option value="Kitchen" {{ request('category') == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
            <option value="Cleaning" {{ request('category') == 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
            <option value="Food Supplies"{{ request('category') == 'Food Supplies' ? 'selected' : '' }}>Food Supplies</option>
        </select>

        <select name="sort_name" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort_name') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort_name') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <select name="sort_id" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort ID</option>
            <option value="asc" {{ request('sort_id') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort_id') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID, Name, Description..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('inventory.index') }}" class="reset-btn">Reset</a>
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
                <th>Item ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Current Quantity</th>
                <th>Min Quantity</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($inventories as $inventory)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $inventory->item_id }}</td>
                <td>{{ $inventory->item_name }}</td>
                <td>{{ $inventory->category }}</td>
                <td class="{{ $inventory->quantity <= $inventory->minimum_quantity ? 'low-stock' : '' }}">{{ $inventory->quantity }}</td>
                <td class="min-qty">{{ $inventory->minimum_quantity }}</td>
                <td>
                    @if($inventory->item_description)
                        {{ $inventory->item_description }}
                    @else
                        -
                    @endif
                    </td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $inventory->item_id }}"
                        data-name="{{ $inventory->item_name }}"
                        data-category="{{ $inventory->category }}"
                        data-quantity="{{ $inventory->quantity }}"
                        data-minimum="{{ $inventory->minimum_quantity }}"
                        data-description="{{ $inventory->item_description }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    
                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $inventory->item_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @endforeach
            @if($inventories->isEmpty())
            <tr>
                <td colspan="7" style="text-align:center;">No inventory item found.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Inventory Item</h2>
        
        <form id="editForm" method="POST" action="{{ session('openModalId') ? '/inventory/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label>Item ID</label>
                    <input type="text" name="item_id" id="edit_item_id" value="{{ old('item_id') }}" readonly>
                </div>

                <div class="form-group">
                    <label>Item Name
                        @error('item_name')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="item_name" id="edit_item_name" value="{{ old('item_name') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" id="edit_category_name" value="{{ old('category') }}" readonly>
                    <input type="hidden" name="category" id="edit_category" value="{{ old('category') }}">
                </div>

                <div class="form-group">
                    <label>Quantity
                        @error('quantity')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="quantity" id="edit_quantity" value="{{ old('quantity') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Minimum Quantity
                        @error('minimum_quantity')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="minimum_quantity" id="edit_minimum" value="{{ old('minimum_quantity') }}">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="item_description" id="edit_description" value="{{ old('item_description') }}">
                </div>
            </div>

            <div class="form-buttons">
                <button type="button" id="closeModal" class="back-btn">Cancel</button>
                <button type="submit" class="add-btn">Update Item</button>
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

        <h2>Delete Inventory?</h2>
        <p>
            Are you sure you want to delete 
            <strong id="deleteItemId"></strong>?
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
            let itemId = this.dataset.id;
            let category = this.dataset.category;

            document.getElementById('edit_item_id').value = this.dataset.id;
            document.getElementById('edit_item_name').value = this.dataset.name;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_category_name').value = category;
            document.getElementById('edit_quantity').value = this.dataset.quantity;
            document.getElementById('edit_minimum').value = this.dataset.minimum;
            document.getElementById('edit_description').value = this.dataset.description;  

            form.action = "/inventory/" + itemId;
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
            let itemId = this.dataset.id;

            document.getElementById('deleteItemId').textContent = itemId;

            deleteForm.action = "/inventory/" + itemId;
            deleteModal.style.display = "flex";
        });
    });

    closeDeleteModal.addEventListener('click',function(){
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