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
        $authUser = auth()->user();
        $query = User::where('role', 'intern')->with(['internProfile.school', 'internProfile.building', 'internProfile.shift']);

        // Mentor hanya menampilkan peserta magang sesuai asal sekolah / universitasnya
        if ($authUser->isMentor()) {
            if ($authUser->school_id) {
                $query->whereHas('internProfile', function ($q) use ($authUser) {
                    $q->where('school_id', $authUser->school_id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $interns = $query->latest()->paginate(15)->withQueryString();
        $mentorSchool = $authUser->isMentor() ? $authUser->school : null;

        return view('interns.index', compact('interns', 'mentorSchool'));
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
        if (!$intern->isIntern()) {
            abort(404);
        }

        $authUser = auth()->user();
        if ($authUser->isMentor()) {
            $internSchoolId = $intern->internProfile?->school_id;
            if (!$authUser->school_id || (int) $internSchoolId !== (int) $authUser->school_id) {
                abort(403, 'Anda hanya dapat memantau siswa dari instansi asal Anda.');
            }
        }

        $intern->load(['internProfile.school', 'internProfile.building', 'internProfile.shift']);
        $intern->setRelation('presences', $intern->presences()->latest('presence_date')->take(30)->get());
        $intern->setRelation('logbooks', $intern->logbooks()->latest('log_date')->take(10)->get());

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
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:6'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'class_name' => ['nullable', 'string', 'max:50'],
            'birth_place' => ['nullable', 'string', 'max:60'],
            'birth_date' => ['nullable', 'date'],
            'building_id' => ['nullable', 'exists:buildings,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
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

        $profile = $intern->internProfile ?: new InternProfile(['user_id' => $intern->id]);
        if (!$profile->intern_code) {
            $profile->intern_code = 'GKO-' . date('Y') . '-' . str_pad($intern->id, 4, '0', STR_PAD_LEFT);
        }
        $profile->school_id = $request->school_id;
        $profile->class_name = $request->class_name;
        $profile->birth_place = $request->birth_place;
        $profile->birth_date = $request->birth_date;
        $profile->building_id = $request->building_id;
        $profile->shift_id = $request->shift_id;
        $profile->status = $request->status;
        $profile->save();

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
