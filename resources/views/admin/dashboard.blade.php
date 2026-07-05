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

<div class="analytics-grid">
    <div class="chart-card">
        <h3>Stock In</h3>
        <canvas id="inventoryChart"></canvas>
        <small>{{ \Carbon\Carbon::now()->format('F Y') }}</small>
    </div>

    <div class="chart-card">
        <h3>Stock Out</h3>
        <canvas id="stockOutChart"></canvas>
        <small>{{ \Carbon\Carbon::now()->format('F Y') }}</small>
    </div>

    <div class="chart-card">
        <h3>Damage / Missing</h3>
        <canvas id="damageChart"></canvas>
        <small>{{ \Carbon\Carbon::now()->format('F Y') }}</small>
    </div>
</div>

<div class="dashboard-bottom">
    <div class="activity-card">
        <h3>Recent Activities <small>(This week)</small></h3>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('inventoryChart'), {
    type: 'doughnut',
    data: {
        labels: {!! $inventoryChart->pluck('supplier_name')->toJson() !!},
        datasets: [{
            data: {!! $inventoryChart->pluck('total')->toJson() !!},
            backgroundColor: ['#4F46E5', '#06B6D4', '#F59E0B', '#10B981', '#EF4444'],
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 12
        }]
    },

    options: {
        cutout: '60%',
        radius: '85%',
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    boxWidth: 12,
                    boxHeight: 12,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: '600'
                    }
                }
            }
        }
    }
});

new Chart(document.getElementById('stockOutChart'), {
    type: 'doughnut',
    data: {
        labels: {!! $stockOutChart->pluck('unit_name')->toJson() !!},
        datasets: [{
            data: {!! $stockOutChart->pluck('total')->toJson() !!},
            backgroundColor: ['#EF4444','#F59E0B','#10B981','#3B82F6','#8B5CF6'],
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 12
        }]
    },
    options: {
        cutout: '60%',
        radius: '85%',
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    boxWidth: 12,
                    boxHeight: 12,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: '600'
                    }
                }
            }
        }
    }

});

new Chart(document.getElementById('damageChart'), {
    type: 'doughnut',
    data: {
        labels: {!! $damageChart->pluck('report_type')->toJson() !!},
        datasets: [{
            data: {!! $damageChart->pluck('total')->toJson() !!},
            backgroundColor: ['#DC2626','#2563EB'],
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 12
        }]
    },
    options: {
        cutout: '60%',
        radius: '85%',
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    boxWidth: 12,
                    boxHeight: 12,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: '600'
                    }
                }
            }
        }
    }

});
</script>
@endsection