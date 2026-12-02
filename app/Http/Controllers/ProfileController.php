<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\School;
use App\Models\InternProfile;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Ensure intern profile exists
        if ($user->isIntern() && !$user->internProfile) {
            $internCode = 'GKM-' . date('Y') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
            InternProfile::create([
                'user_id' => $user->id,
                'intern_code' => $internCode,
                'status' => 'active',
            ]);
            $user->load('internProfile');
        }

        $schools = School::orderBy('name', 'ASC')->get();

        return view('profile.edit', compact('user', 'schools'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:25'],
            'school_id' => ['nullable'],
            'new_school_name' => ['nullable', 'string', 'max:150'],
            'class_name' => ['nullable', 'string', 'max:50'],
            'birth_place' => ['nullable', 'string', 'max:60'],
            'birth_date' => ['nullable', 'date'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'avatar.image' => 'Foto profil harus berupa gambar (JPG, PNG, WebP).',
            'avatar.max' => 'Ukuran foto profil maksimal 2MB.',
        ]);

        // Handle custom school input if selected
        $schoolId = $request->school_id;
        if ($request->filled('new_school_name')) {
            $school = School::firstOrCreate(['name' => trim($request->new_school_name)]);
            $schoolId = $school->id;
        }

        // Handle avatar upload
        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'avatar' => $avatarPath,
            'school_id' => $schoolId,
        ]);

        if ($user->isIntern()) {
            $profile = $user->internProfile ?: new InternProfile(['user_id' => $user->id]);
            if (!$profile->intern_code) {
                $profile->intern_code = 'GKM-' . date('Y') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
            }
            $profile->school_id = $schoolId;
            $profile->class_name = $request->class_name;
            $profile->birth_place = $request->birth_place;
            $profile->birth_date = $request->birth_date;
            $profile->save();
        }

        return back()->with('success', 'Data profil pribadi Anda berhasil disimpan dan diperbarui.');
    }
}
