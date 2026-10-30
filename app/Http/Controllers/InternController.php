<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\InternProfile;
use App\Models\School;
use App\Models\Building;
use App\Models\Shift;

class InternController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'intern')->with(['internProfile.school', 'internProfile.building', 'internProfile.shift']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $interns = $query->latest()->paginate(15)->withQueryString();

        return view('interns.index', compact('interns'));
    }

    public function create()
    {
        $schools = School::orderBy('name')->get();
        $buildings = Building::orderBy('name')->get();
        $shifts = Shift::orderBy('name')->get();

        return view('interns.create', compact('schools', 'buildings', 'shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
            'school_id' => ['required', 'exists:schools,id'],
            'class_name' => ['required', 'string', 'max:50'],
            'birth_place' => ['required', 'string', 'max:60'],
            'birth_date' => ['required', 'date'],
            'building_id' => ['required', 'exists:buildings,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'intern',
            'password' => Hash::make($request->password),
        ]);

        $internCode = 'GKO-' . date('Y') . '-' . str_pad($user->id, 3, '0', STR_PAD_LEFT);

        InternProfile::create([
            'user_id' => $user->id,
            'intern_code' => $internCode,
            'school_id' => $request->school_id,
            'class_name' => $request->class_name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'building_id' => $request->building_id,
            'shift_id' => $request->shift_id,
            'status' => 'active',
        ]);

        return redirect()->route('interns.index')
            ->with('success', 'Data siswa magang (' . $user->name . ') berhasil didaftarkan dengan Kode: ' . $internCode);
    }

    public function show(User $intern)
    {
        $intern->load(['internProfile.school', 'internProfile.building', 'internProfile.shift', 'presences' => function ($q) {
            $q->latest('presence_date')->take(30);
        }, 'logbooks' => function ($q) {
            $q->latest('log_date')->take(10);
        }]);

        return view('interns.show', compact('intern'));
    }

    public function edit(User $intern)
    {
        $intern->load('internProfile');
        $schools = School::orderBy('name')->get();
        $buildings = Building::orderBy('name')->get();
        $shifts = Shift::orderBy('name')->get();

        return view('interns.edit', compact('intern', 'schools', 'buildings', 'shifts'));
    }

    public function update(Request $request, User $intern)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email,' . $intern->id],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
            'school_id' => ['required', 'exists:schools,id'],
            'class_name' => ['required', 'string', 'max:50'],
            'birth_place' => ['required', 'string', 'max:60'],
            'birth_date' => ['required', 'date'],
            'building_id' => ['required', 'exists:buildings,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'status' => ['required', 'in:active,alumni,inactive'],
        ]);

        $internData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $internData['password'] = Hash::make($request->password);
        }

        $intern->update($internData);

        $intern->internProfile()->update([
            'school_id' => $request->school_id,
            'class_name' => $request->class_name,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'building_id' => $request->building_id,
            'shift_id' => $request->shift_id,
            'status' => $request->status,
        ]);

        return redirect()->route('interns.index')
            ->with('success', 'Data siswa magang (' . $intern->name . ') berhasil diperbarui.');
    }

    public function destroy(User $intern)
    {
        $name = $intern->name;
        $intern->delete();

        return redirect()->route('interns.index')
            ->with('success', 'Data siswa magang (' . $name . ') berhasil dihapus.');
    }
}
