@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Damage / Missing</span>
</div>

<h1>Damage / Missing</h1>

<div class="inventory-top">
    <a href="{{ route('staff.damage.create') }}" class="add-btn">+ Record Report</a>
    <form method="GET" action="{{ route('staff.damage') }}" class="inventory-tools">
        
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
        <a href="{{ route('staff.damage') }}" class="reset-btn">Reset</a>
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
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align:center;">No damage / missing record found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection