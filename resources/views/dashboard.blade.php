@extends('layouts.app')

@section('title', 'Dashboard - DO2-CRMS')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2>Dashboard</h2>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Customers</h5>
                <p class="card-text display-4">{{ $totalCustomers }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Clients</h5>
                <p class="card-text display-4">{{ $clientsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title">Leads</h5>
                <p class="card-text display-4">{{ $leadsCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h5 class="card-title">Business / Individual</h5>
                <p class="card-text fs-3">{{ $businessCount }} / {{ $individualCount }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Recent Additions</h5>
    </div>
    <div class="card-body">
        @if($recentCustomers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Business</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Added</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentCustomers as $customer)
                        <tr>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->business_name ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($customer->category) }}</span></td>
                            <td>
                                <span class="badge {{ $customer->type === 'client' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($customer->type) }}
                                </span>
                            </td>
                            <td>{{ $customer->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">No customers added yet. <a href="{{ route('customers.create') }}">Add your first customer</a></p>
        @endif
    </div>
</div>
@endsection
