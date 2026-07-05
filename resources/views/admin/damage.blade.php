@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>Admin</span>
    <span class="separator">></span>
    <span class="active">Damage / Missing</span>
</div>

<h1>Damage / Missing</h1>

<div class="inventory-top">
    <a href="{{ route('damage.create') }}" class="add-btn">+ Record Report</a>
    
    <form method="GET" action="{{ route('damage.index') }}" class="inventory-tools">
        <select name="report_type" class="filter-box" onchange="this.form.submit()">
            <option value="All"> All Types</option>
            <option value="Damaged" {{ request('report_type') == 'Damaged' ? 'selected' : '' }}>Damaged</option>
            <option value="Missing" {{ request('report_type') == 'Missing' ? 'selected' : '' }}>Missing</option>
        </select>

        <select name="sort" class="filter-box" onchange="this.form.submit()">
            <option value="">Sort Name</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
        </select>

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="search-box">
        <button type="submit" class="icon-btn search-icon"><i class="bi bi-search"></i></button>
        <a href="{{ route('damage.index') }}" class="reset-btn">Reset</a>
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
                <th>Report ID</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Attachment</th>
                <th>Notes</th>
                <th>Reported By</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($records as $record)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $record->damage_report_id}}</td>
                <td>{{ $record->item_name }}</td>
                <td>{{ $record->report_type }}</td>
                <td>{{ $record->quantity }}</td>
                <td>{{ $record->report_date }}</td>
                <td>
                    @if($record->attachment_file)
                        <a href="{{ asset('attachments/'.$record->attachment_file) }}" target="_blank" class="view-icon"><i class="bi bi-eye-fill"></i></a>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $record->report_notes }}</td>
                <td>{{ $record->reported_by }}</td>
                <td>
                    <button
                        class="icon-btn edit-icon openEditModal"
                        data-id="{{ $record->damage_report_id }}"
                        data-itemname="{{ $record->item_id }} - {{ $record->item_name }}"
                        data-type="{{ $record->report_type }}"
                        data-quantity="{{ $record->quantity }}"
                        data-notes="{{ $record->report_notes }}"
                        data-date="{{ $record->report_date }}"
                        data-itemid="{{ $record->item_id }}"
                        data-attachment="{{ $record->attachment_file }}">
                        <i class="bi bi-pencil-fill"></i>
                    </button>

                    <button
                        class="icon-btn delete-icon openDeleteModal"
                        data-id="{{ $record->damage_report_id }}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;">No damage / missing record found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Edit Record</h2>

        <form id="editForm" method="POST" enctype="multipart/form-data" action="{{ session('openModalId') ? '/damage/'.session('openModalId') : '' }}" novalidate>
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label>Report ID</label>
                    <input type="text" name="damage_report_id" id="edit_report_id" value="{{ old('damage_report_id') }}" readonly>
                </div>

                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" id="edit_item_name" value="{{ old('item_id') }}"readonly>
                    <input type="hidden" name="item_id" id="edit_item_id" value="{{ old('item_id') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Type
                        @error('report_type')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <select name="report_type" id="edit_type">
                        <option value="Damaged" {{ old('report_type') == 'Damaged' ? 'selected' : '' }}>Damaged</option>
                        <option value="Missing" {{ old('report_type') == 'Missing' ? 'selected' : '' }}>Missing</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Quantity
                        @error('quantity')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="number" name="quantity" min="1" id="edit_quantity" value="{{ old('quantity') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Notes
                        @error('report_notes')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="text" name="report_notes" id="edit_notes" value="{{ old('report_notes') }}">
                </div>

                <div class="form-group">
                    <label>Date
                        @error('report_date')
                            <span class="field-error">* {{ $message }}</span>
                        @enderror
                    </label>
                    <input type="date" name="report_date" id="edit_date" value="{{ old('report_date') }}">
                </div>
            </div>

        
            <div class="form-group">
                <label>Attachment (Optional)
                    @error('attachment_file')
                        <span class="field-error">* {{ $message }}</span>
                    @enderror
                </label>

                <input type="file" name="attachment_file" accept=".pdf,.jpg,.jpeg,.png">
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

        <h2>Delete Record?</h2>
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

            document.getElementById('edit_type').value = this.dataset.type;
            document.getElementById('edit_quantity').value = this.dataset.quantity;
            document.getElementById('edit_notes').value = this.dataset.notes || '';
            document.getElementById('edit_date').value = this.dataset.date;
            document.getElementById('edit_report_id').value = this.dataset.id;
            document.getElementById('edit_item_id').value = this.dataset.itemid;
            document.getElementById('edit_item_name').value = this.dataset.itemname;

            form.action = "/damage/" + id;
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

            deleteForm.action = "/damage/" + id;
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