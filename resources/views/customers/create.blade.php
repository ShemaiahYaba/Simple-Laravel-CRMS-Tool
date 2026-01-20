@extends('layouts.app')

@section('title', 'Add Customer - DO2-CRMS')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2>Add New Customer</h2>
    </div>
</div>

<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Basic Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="business_name" class="form-label">Business Name</label>
                    <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name') }}">
                    @error('business_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                        <option value="">Select category...</option>
                        <option value="business" {{ old('category') === 'business' ? 'selected' : '' }}>Business</option>
                        <option value="individual" {{ old('category') === 'individual' ? 'selected' : '' }}>Individual</option>
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="">Select type...</option>
                        <option value="client" {{ old('type') === 'client' ? 'selected' : '' }}>Client</option>
                        <option value="lead" {{ old('type') === 'lead' ? 'selected' : '' }}>Lead</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Initial Address (Optional)</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="initial_address" class="form-label">Address</label>
                <textarea class="form-control @error('initial_address') is-invalid @enderror" id="initial_address" name="initial_address" rows="3">{{ old('initial_address') }}</textarea>
                @error('initial_address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">You can add more addresses later from the customer details page.</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Initial Pain Point (Optional)</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label for="initial_pain_point" class="form-label">Pain Point</label>
                    <textarea class="form-control @error('initial_pain_point') is-invalid @enderror" id="initial_pain_point" name="initial_pain_point" rows="3">{{ old('initial_pain_point') }}</textarea>
                    @error('initial_pain_point')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="interaction_date" class="form-label">Interaction Date</label>
                    <input type="date" class="form-control @error('interaction_date') is-invalid @enderror" id="interaction_date" name="interaction_date" value="{{ old('interaction_date', date('Y-m-d')) }}">
                    @error('interaction_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-text">You can add more pain points later from the customer details page.</div>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>Save Customer
        </button>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
