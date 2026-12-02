<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;
use App\Models\InternProfile;
use App\Models\User;

class AdminSchoolController extends Controller
{
    public function index(Request $request)
    {
        $query = School::withCount(['internProfiles', 'mentors']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $schools = $query->orderBy('name', 'ASC')->paginate(15)->withQueryString();

        return view('admin.schools.index', compact('schools'));
    }

    public function create()
    {
        return view('admin.schools.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama sekolah / universitas wajib diisi.',
            'email.email' => 'Format email instansi tidak valid.',
        ]);

        $data = $request->only(['name', 'type', 'address', 'phone', 'email']);

        // Auto-detect type if not provided
        if (empty($data['type'])) {
            $lower = strtolower($data['name']);
            if (str_contains($lower, 'smk') || str_contains($lower, 'kejuruan')) {
                $data['type'] = 'SMK';
            } elseif (str_contains($lower, 'univ') || str_contains($lower, 'institut') || str_contains($lower, 'politeknik') || str_contains($lower, 'akademi')) {
                $data['type'] = 'Universitas';
            } elseif (str_contains($lower, 'sma') || str_contains($lower, 'ma ')) {
                $data['type'] = 'SMA / MA';
            } else {
                $data['type'] = 'Lainnya';
            }
        }

        School::create($data);

        return redirect()->route('admin.schools.index')
            ->with('success', 'Data instansi (' . $request->name . ') berhasil ditambahkan.');
    }

    public function show($school)
    {
        $school = $school instanceof School ? $school : School::findOrFail($school);
        return redirect()->route('admin.schools.edit', $school->id);
    }

    public function edit($school)
    {
        $school = $school instanceof School ? $school : School::findOrFail($school);
        $school->loadCount(['internProfiles', 'mentors']);

        return view('admin.schools.edit', compact('school'));
    }

    public function update(Request $request, $school)
    {
        $school = $school instanceof School ? $school : School::findOrFail($school);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
        ], [
            'name.required' => 'Nama sekolah / universitas wajib diisi.',
            'email.email' => 'Format email instansi tidak valid.',
        ]);

        $data = $request->only(['name', 'type', 'address', 'phone', 'email']);
        $school->update($data);

        return redirect()->route('admin.schools.index')
            ->with('success', 'Data instansi (' . $school->name . ') berhasil diperbarui.');
    }

    public function destroy($school)
    {
        $school = $school instanceof School ? $school : School::findOrFail($school);
        $name = $school->name;

        // Disassociate related records before deletion to prevent orphan or constraint issues
        InternProfile::where('school_id', $school->id)->update(['school_id' => null]);
        User::where('school_id', $school->id)->update(['school_id' => null]);

        $school->delete();

        return redirect()->route('admin.schools.index')
            ->with('success', 'Data instansi (' . $name . ') berhasil dihapus.');
    }
}
