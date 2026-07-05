@extends('layouts.app')
@section('content')

<div class="breadcrumb">
    <span>{{ session('role') == 'admin' ? 'Admin' : 'Staff' }}</span>
    <span class="separator">></span>
    <span class="active">Low Stock Alert</span>
</div>

<h1>Low Stock Alert</h1>

<div class="alert-container">
    @forelse($alerts as $alert)
    <div class="alert-card">
        <div class="alert-icon">
            <i class="bi bi-exclamation-circle"></i>
        </div>

        <div class="alert-details">
            <h3>Restock Required</h3>

            <p>
                <strong>{{ $alert->item_name }}</strong>
                has reached the minimum stock level.
            </p>

            <small>
                <strong>Available:</strong> {{ $alert->quantity }} items
                • <strong>Minimum required:</strong> {{ $alert->minimum_quantity }} items
            </small>
        </div>
    </div>
    @empty

    <div class="empty-alert">
        No low stock notifications.
    </div>
    @endforelse
</div>
@endsection