<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerService;
use App\Models\Building;

class AdminCustomerServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomerService::with('building');

        if ($request->filled('building_id')) {
            $query->where('branch_id', $request->building_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customerServices = $query->orderBy('name', 'ASC')->paginate(15)->withQueryString();
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.customer_services.index', compact('customerServices', 'buildings'));
    }

    public function create()
    {
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.customer_services.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'branch_id' => ['required', 'exists:buildings,id'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama Customer Service wajib diisi.',
            'branch_id.required' => 'Cabang penempatan wajib dipilih.',
        ]);

        CustomerService::create([
            'name' => $request->name,
            'branch_id' => $request->branch_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.customer-services.index')
            ->with('success', 'Customer Service (' . $request->name . ') berhasil ditambahkan.');
    }

    public function edit(CustomerService $customerService)
    {
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.customer_services.edit', compact('customerService', 'buildings'));
    }

    public function update(Request $request, CustomerService $customerService)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'branch_id' => ['required', 'exists:buildings,id'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $customerService->update([
            'name' => $request->name,
            'branch_id' => $request->branch_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.customer-services.index')
            ->with('success', 'Data Customer Service (' . $customerService->name . ') berhasil diperbarui.');
    }

    public function destroy(CustomerService $customerService)
    {
        $name = $customerService->name;
        $customerService->delete();

        return redirect()->route('admin.customer-services.index')
            ->with('success', 'Customer Service (' . $name . ') berhasil dihapus.');
    }
}
