<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Building;

class AdminBuildingController extends Controller
{
    public function index(Request $request)
    {
        $query = Building::withCount(['internProfiles', 'customerServices', 'technicians']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $buildings = $query->orderBy('name', 'ASC')->paginate(15)->withQueryString();

        return view('admin.buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('admin.buildings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'Nama cabang / tempat magang wajib diisi.',
            'latitude.required' => 'Titik koordinat latitude wajib diisi.',
            'longitude.required' => 'Titik koordinat longitude wajib diisi.',
            'radius_meters.required' => 'Radius absensi wajib diisi.',
        ]);

        Building::create($request->all());

        return redirect()->route('admin.buildings.index')
            ->with('success', 'Tempat magang / cabang (' . $request->name . ') berhasil ditambahkan.');
    }

    public function show($building)
    {
        $building = $building instanceof Building ? $building : Building::findOrFail($building);
        return redirect()->route('admin.buildings.edit', $building->id);
    }

    public function edit($building)
    {
        $building = $building instanceof Building ? $building : Building::findOrFail($building);
        return view('admin.buildings.edit', compact('building'));
    }

    public function update(Request $request, $building)
    {
        $building = $building instanceof Building ? $building : Building::findOrFail($building);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
        ]);

        $building->update($request->all());

        return redirect()->route('admin.buildings.index')
            ->with('success', 'Data tempat magang / cabang (' . $building->name . ') berhasil diperbarui.');
    }

    public function destroy($building)
    {
        $building = $building instanceof Building ? $building : Building::findOrFail($building);
        $name = $building->name;

        // Putuskan relasi data anak sebelum menghapus agar tidak terjadi data yatim atau constraint error
        \App\Models\InternProfile::where('building_id', $building->id)->update(['building_id' => null]);
        \App\Models\CustomerService::where('branch_id', $building->id)->update(['branch_id' => null]);
        \App\Models\Technician::where('branch_id', $building->id)->update(['branch_id' => null]);

        $building->delete();

        return redirect()->route('admin.buildings.index')
            ->with('success', 'Tempat magang / cabang (' . $name . ') berhasil dihapus.');
    }
}
