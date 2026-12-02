<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\School;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'mentor')->with('school');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $mentors = $query->latest()->paginate(15)->withQueryString();

        return view('admin.mentors.index', compact('mentors'));
    }

    public function create()
    {
        $schools = School::orderBy('name', 'ASC')->get();

        return view('admin.mentors.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'school_id' => ['required', 'exists:schools,id'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama guru / pembimbing wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'school_id.required' => 'Asal sekolah / instansi wajib dipilih.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'school_id' => $request->school_id,
            'role' => 'mentor',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.mentors.index')
            ->with('success', 'Akun Guru / Pembimbing (' . $request->name . ') berhasil dibuat.');
    }

    public function edit(User $mentor)
    {
        if (!$mentor->isMentor()) {
            abort(404);
        }

        $schools = School::orderBy('name', 'ASC')->get();

        return view('admin.mentors.edit', compact('mentor', 'schools'));
    }

    public function update(Request $request, User $mentor)
    {
        if (!$mentor->isMentor()) {
            abort(404);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email,' . $mentor->id],
            'phone' => ['required', 'string', 'max:25'],
            'school_id' => ['required', 'exists:schools,id'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'school_id' => $request->school_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $mentor->update($data);

        return redirect()->route('admin.mentors.index')
            ->with('success', 'Data akun Guru / Pembimbing (' . $mentor->name . ') berhasil diperbarui.');
    }

    public function destroy(User $mentor)
    {
        if (!$mentor->isMentor()) {
            abort(404);
        }

        $name = $mentor->name;
        $mentor->delete();

        return redirect()->route('admin.mentors.index')
            ->with('success', 'Akun Guru / Pembimbing (' . $name . ') berhasil dihapus.');
    }
}
