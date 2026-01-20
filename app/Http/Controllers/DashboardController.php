<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::query()->count();
        $clientsCount = Customer::query()->where('type', 'client')->count();
        $leadsCount = Customer::query()->where('type', 'lead')->count();
        $businessCount = Customer::query()->where('category', 'business')->count();
        $individualCount = Customer::query()->where('category', 'individual')->count();

        $recentCustomers = Customer::query()
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', [
            'totalCustomers' => $totalCustomers,
            'clientsCount' => $clientsCount,
            'leadsCount' => $leadsCount,
            'businessCount' => $businessCount,
            'individualCount' => $individualCount,
            'recentCustomers' => $recentCustomers,
        ]);
    }
}
