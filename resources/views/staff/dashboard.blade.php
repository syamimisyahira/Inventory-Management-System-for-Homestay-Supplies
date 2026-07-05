@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Dashboard</span>
</div>

<h1>Dashboard</h1>

<div class="dashboard-grid">

    <div class="dashboard-alert-card">
        <h3><i class="bi bi-box-seam"></i>  Total Inventory</h3>
        <div class="dashboard-number">{{ $totalInventory }}</div>
    </div>

    <div class="dashboard-alert-card">
        <h3><i class="bi bi-arrow-down-circle"></i>  Stock In</h3>
        <div class="dashboard-number">{{ $totalStockIn }}</div>
        <small>This week</small>
    </div>

    <div class="dashboard-alert-card">
        <h3><i class="bi bi-arrow-up-circle"></i>  Stock Out</h3>
        <div class="dashboard-number">{{ $totalStockOut }}</div>
        <small>This week</small>
    </div>

    <div class="dashboard-alert-card">
        <h3 class="low-title"><i class="bi bi-bell"></i>  Low Stock Alert</h3>
        <div class="dashboard-alert-number">{{ $lowStockCount }}</div>
    </div>

</div>

<div class="dashboard-bottom">
    
    <div class="activity-card">
        <h3>Recent Activities</h3>
        @php
            $activities = [];

            foreach($stockIns as $stock){
                $activities[] = [
                    'title' => $stock->inventory->item_name . ' (' . $stock->quantity_added . ') added into stock',
                    'by' => $stock->added_by,
                    'date' => $stock->created_at
                ];
            }

            foreach($stockOuts as $stock){
                $activities[] = [
                    'title' => $stock->inventory->item_name . ' (' . $stock->quantity_used . ') for homestay ' . $stock->homestay->unit_name,
                    'by' => $stock->used_by,
                    'date' => $stock->created_at
                ];
            }

            foreach($damages as $damage){
                $activities[] = [
                    'title' => $damage->item_name . ' reported as ' . strtolower($damage->report_type),
                    'by' => $damage->reported_by,
                    'date' => $damage->created_at
                ];
            }
        @endphp

        <div class="activity-list">
            @foreach(array_slice($activities,0,4) as $activity)
                <div class="activity-item">
                    <strong>{{ $activity['title'] }}</strong>
                    <small class="activity-date">
                        {{ \Carbon\Carbon::parse($activity['date'])->format('d M Y') }}
                    </small>
                </div>
            @endforeach
        </div>

        @if(count($activities) > 4)
        <div id="moreActivities" class="hidden-activities">
            <div class="activity-list">
                @foreach(array_slice($activities,4) as $activity)
                    <div class="activity-item">
                        <strong>{{ $activity['title'] }}</strong>
                        <small class="activity-date">
                            {{ \Carbon\Carbon::parse($activity['date'])->format('d M Y') }}
                        </small>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="javascript:void(0)" class="view-more-btn" onclick="toggleActivities()" id="viewBtn">View More</a>
        @endif

    </div>

</div>

<script>
function toggleActivities() {
    let more = document.getElementById('moreActivities');
    let btn = document.getElementById('viewBtn');

    if (more.style.display === "none" || more.style.display === "") {
        more.style.display = "grid";
        btn.innerText = "View Less";
    } else {
        more.style.display = "none";
        btn.innerText = "View More";
    }
}
</script>

<script>
setInterval(function () {
    fetch('/dashboard-data')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalInventory').innerText = data.totalInventory;
            document.getElementById('totalStockIn').innerText = data.totalStockIn;
            document.getElementById('totalStockOut').innerText = data.totalStockOut;
            document.getElementById('lowStockCount').innerText = data.lowStockCount;
        });
}, 5000);
</script>
@endsection

