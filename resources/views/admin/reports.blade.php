@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Reports</span>
</div>

<h1>Reports</h1>

@if($errors->any())
<div class="error-box">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="report-filter-card">
    <form method="GET" action="{{ route('reports.index') }}" id="reportForm">
        <div class="report-filter-row">
            <div class="report-filter-group">
                <label>Report Type</label>
                <select name="report_type" id="reportType" class="filter-box">
                    <option value="">Select Report Type</option>
                    <option value="Inventory Report" {{ request('report_type') == 'Inventory Report' ? 'selected' : '' }}>Inventory Report</option>
                    <option value="Purchase Report" {{ request('report_type') == 'Purchase Report' ? 'selected' : '' }}>Purchase Report</option>
                    <option value="Stock In Report" {{ request('report_type') == 'Stock In Report' ? 'selected' : '' }}>Stock In Report</option>
                    <option value="Stock Out Report" {{ request('report_type') == 'Stock Out Report' ? 'selected' : '' }}>Stock Out Report</option>
                    <option value="Damage/Missing Report" {{ request('report_type') == 'Damage/Missing Report' ? 'selected' : '' }}>Damage/Missing Report</option>
                </select>
            </div>

            <div class="report-filter-group">
                <label>Month</label>
                <select name="month" class="report-filter-box">
                    <option value="">Select Month</option>
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$month,1)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-filter-group">
                <label>Year</label>
                <select name="year" class="report-filter-box">
                    <option value="">Select Year</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-filter-group" id="unitFilter" style="display:none;">
                <label>Homestay Unit</label>
                <select name="unit" class="report-filter-box">
                    <option value="">Select Homestay Unit</option>
                    <option value="All" {{ request('unit') == 'All' ? 'selected' : '' }}>
                        All Units
                    </option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->homestay_unit_id }}"
                            {{ request('unit') == $unit->homestay_unit_id ? 'selected' : '' }}>
                            {{ $unit->unit_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="report-action-buttons">
                <button type="submit" class="report-view-btn">View Report</button>
                <button type="submit" formaction="{{ route('reports.export') }}" formmethod="GET" class="report-export-btn">Export PDF</button>
                <a href="{{ route('reports.index') }}" class="reset-btn">Reset</a>
            </div>
        </div>
    </form>
</div>

@if(request('report_type') && request('month') && request('year') && request()->has('unit'))
<div class="report-result-card">
    <div class="report-header">
        <div class="report-top">
            <div class="report-logo">
                <img src="{{ asset('images/logo.jpeg') }}">
            </div>
        </div>

        <div class="report-title">
            <h1>{{ $type }}</h1>
        </div>

        <div class="report-sub-info">
            <p>
                {{ request('month') ? date('F', mktime(0,0,0,request('month'),1)) : 'All Months' }}
                {{ request('year') }}
            </p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    @if($type == 'Inventory Report')
                        <th>Item ID</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Minimum Quantity</th>
                        <th>Description</th>
                    @endif

                    @if($type == 'Purchase Report')
                        <th>Purchase ID</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Cost (RM)</th>
                        <th>Date</th>
                        <th>Supplier</th>
                    @endif

                    @if($type == 'Stock In Report')
                        <th>Stock In ID</th>
                        <th>Item Name</th>
                        <th>Quantity Added</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Recorded By</th>
                    @endif

                    @if($type == 'Stock Out Report')
                        <th>Stock Out ID</th>
                        <th>Item Name</th>
                        <th>Quantity Used</th>
                        <th>Homestay Unit</th>
                        <th>Date</th>
                        <th>Recorded By</th>
                    @endif

                    @if($type == 'Damage/Missing Report')
                        <th>Report ID</th>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Date</th>
                        <th>Reported By</th>
                    @endif

                </tr>
            </thead>

            <tbody>
                @forelse($records as $record)
                <tr>
                    @if($type == 'Inventory Report')
                        <td>{{ $record->item_id }}</td>
                        <td>{{ $record->item_name }}</td>
                        <td>{{ $record->category }}</td>
                        <td>{{ $record->quantity }}</td>
                        <td>{{ $record->minimum_quantity }}</td>
                        <td>{{ $record->item_description }}</td>
                    @endif

                    @if($type == 'Purchase Report')
                        <td>{{ $record->purchase_id }}</td>
                        <td>{{ $record->item_name }}</td>
                        <td>{{ $record->quantity_purchased }}</td>
                        <td>{{ $record->purchase_cost }}</td>
                        <td>{{ $record->purchase_date }}</td>
                        <td>{{ $record->supplier_name }}</td>
                    @endif

                    @if($type == 'Stock In Report')
                        <td>{{ $record->stock_in_id }}</td>
                        <td>{{ $record->inventory->item_name ?? '-' }}</td>
                        <td>{{ $record->quantity_added }}</td>
                        <td>{{ $record->stock_in_date }}</td>
                        <td>{{ $record->supplier->supplier_name ?? '-' }}</td>
                        <td>{{ $record->recorded_by }}</td>
                    @endif

                    @if($type == 'Stock Out Report')
                        <td>{{ $record->stock_out_id }}</td>
                        <td>{{ $record->inventory->item_name ?? '-' }}</td>
                        <td>{{ $record->quantity_used }}</td>
                        <td>{{ $record->homestay->unit_name ?? '-' }}</td>
                        <td>{{ $record->stock_out_date }}</td>
                        <td>{{ $record->recorded_by }}</td>
                    @endif

                    @if($type == 'Damage/Missing Report')
                        <td>{{ $record->damage_report_id }}</td>
                        <td>{{ $record->item_name }}</td>
                        <td>{{ $record->report_type }}</td>
                        <td>{{ $record->quantity }}</td>
                        <td>{{ $record->report_date }}</td>
                        <td>{{ $record->reported_by }}</td>
                    @endif

                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px; color:#888;">
                        No record found for
                        {{ request('month') ? date('F', mktime(0,0,0,request('month'),1)) : 'selected month' }}
                        {{ request('year') }}.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="report-summary-box">
        @include('components.report-view-summary')
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function(){
    const reportType = document.getElementById('reportType');
    const unitFilter = document.getElementById('unitFilter');

    function toggleUnit(){
        if(reportType.value === 'Stock Out Report'){
            unitFilter.style.display = 'flex';
        }else{
            unitFilter.style.display = 'none';
        }
    }

    toggleUnit();
    reportType.addEventListener('change', toggleUnit);

});
</script>
@endsection