<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\StorePainPointRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Address;
use App\Models\Customer;
use App\Models\PainPoint;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $sortBy = $request->input('sort');

        if ($sortBy === 'name') {
            $query->orderBy('name');
        } else {
            $query->latest();
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::query()->create($request->validated());

        if ($request->filled('initial_address')) {
            $customer->addresses()->create([
                'address' => $request->input('initial_address'),
            ]);
        }

        if ($request->filled('initial_pain_point') && $request->filled('interaction_date')) {
            $customer->painPoints()->create([
                'pain_point' => $request->input('initial_pain_point'),
                'interaction_date' => $request->input('interaction_date'),
            ]);
        }

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer created successfully');
    }

    public function show(Customer $customer)
    {
        $customer->load(['addresses', 'painPoints']);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer deleted successfully');
    }

    public function storeAddress(StoreAddressRequest $request, Customer $customer)
    {
        $customer->addresses()->create($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Address added successfully');
    }

    public function deleteAddress(Customer $customer, Address $address)
    {
        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        $address->delete();

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Address deleted successfully');
    }

    public function updateAddress(UpdateAddressRequest $request, Customer $customer, Address $address)
    {
        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        $address->update($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Address updated successfully');
    }

    public function storePainPoint(StorePainPointRequest $request, Customer $customer)
    {
        $customer->painPoints()->create($request->validated());

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Pain point added successfully');
    }

    public function deletePainPoint(Customer $customer, PainPoint $painPoint)
    {
        if ($painPoint->customer_id !== $customer->id) {
            abort(403);
        }

        $painPoint->delete();

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Pain point deleted successfully');
    }
}
