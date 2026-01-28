@extends('layouts.app')

@section('title', $customer->name . ' - DO2-CRMS')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2>{{ $customer->name }}</h2>
        @if($customer->business_name)
            <p class="text-muted mb-0">{{ $customer->business_name }}</p>
        @endif
    </div>
    <div class="col-auto">
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Name</dt>
                    <dd class="col-sm-8">{{ $customer->name }}</dd>

                    <dt class="col-sm-4">Business</dt>
                    <dd class="col-sm-8">{{ $customer->business_name ?? '-' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $customer->email ?? '-' }}</dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $customer->phone ?? '-' }}</dd>

                    <dt class="col-sm-4">Category</dt>
                    <dd class="col-sm-8"><span class="badge bg-secondary">{{ ucfirst($customer->category) }}</span></dd>

                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $customer->type === 'client' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($customer->type) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Added</dt>
                    <dd class="col-sm-8">{{ $customer->created_at->format('M d, Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Addresses</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="card-body">
                @if($customer->addresses->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($customer->addresses as $address)
                            <div class="list-group-item px-0">
                                @if($address->label)
                                    <strong>{{ $address->label }}</strong><br>
                                @endif
                                {{ $address->address }}
                                <div class="btn-group btn-group-sm float-end" role="group">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editAddressModal-{{ $address->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('customers.addresses.destroy', [$customer, $address]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this address?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="modal fade" id="editAddressModal-{{ $address->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('customers.addresses.update', [$customer, $address]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Address</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="address-{{ $address->id }}" class="form-label">Address <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="address-{{ $address->id }}" name="address" rows="3" required>{{ old('address', $address->address) }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="label-{{ $address->id }}" class="form-label">Label (Optional)</label>
                                                    <input type="text" class="form-control" id="label-{{ $address->id }}" name="label" value="{{ old('label', $address->label) }}" placeholder="e.g., Headquarters, Branch Office">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No addresses added yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pain Points</h5>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPainPointModal">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="card-body">
                @if($customer->painPoints->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pain Point</th>
                                    <th>Interaction Date</th>
                                    <th>Notes</th>
                                    <th width="80">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->painPoints as $painPoint)
                                <tr>
                                    <td>{{ $painPoint->pain_point }}</td>
                                    <td>{{ $painPoint->interaction_date->format('M d, Y') }}</td>
                                    <td>{{ $painPoint->notes ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('customers.pain-points.destroy', [$customer, $painPoint]) }}" method="POST" onsubmit="return confirm('Delete this pain point?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">No pain points documented yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.addresses.store', $customer) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="label" class="form-label">Label (Optional)</label>
                        <input type="text" class="form-control" id="label" name="label" placeholder="e.g., Headquarters, Branch Office">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Pain Point Modal -->
<div class="modal fade" id="addPainPointModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('customers.pain-points.store', $customer) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Pain Point</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="pain_point" class="form-label">Pain Point <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="pain_point" name="pain_point" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="interaction_date" class="form-label">Interaction Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="interaction_date" name="interaction_date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Pain Point</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
