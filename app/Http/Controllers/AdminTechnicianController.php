<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technician;
use App\Models\Building;

class AdminTechnicianController extends Controller
{
    public function index(Request $request)
    {
        $query = Technician::with('building');

        if ($request->filled('building_id')) {
            $query->where('branch_id', $request->building_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('division', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $technicians = $query->orderBy('name', 'ASC')->paginate(15)->withQueryString();
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.technicians.index', compact('technicians', 'buildings'));
    }

    public function create()
    {
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.technicians.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'division' => ['nullable', 'string', 'max:100'],
            'branch_id' => ['required', 'exists:buildings,id'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama teknisi wajib diisi.',
            'branch_id.required' => 'Cabang penempatan wajib dipilih.',
        ]);

        Technician::create([
            'name' => $request->name,
            'division' => $request->division,
            'branch_id' => $request->branch_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Data teknisi (' . $request->name . ') berhasil ditambahkan.');
    }

    public function edit(Technician $technician)
    {
        $buildings = Building::orderBy('name', 'ASC')->get();

        return view('admin.technicians.edit', compact('technician', 'buildings'));
    }

    public function update(Request $request, Technician $technician)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'division' => ['nullable', 'string', 'max:100'],
            'branch_id' => ['required', 'exists:buildings,id'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $technician->update([
            'name' => $request->name,
            'division' => $request->division,
            'branch_id' => $request->branch_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Data teknisi (' . $technician->name . ') berhasil diperbarui.');
    }

    public function destroy(Technician $technician)
    {
        $name = $technician->name;
        $technician->delete();

        return redirect()->route('admin.technicians.index')
            ->with('success', 'Data teknisi (' . $name . ') berhasil dihapus.');
    }
}
