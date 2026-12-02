<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Presence;
use App\Models\Building;
use Carbon\Carbon;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Presence::with(['user.internProfile.school'])->latest('presence_date');

        if ($user->isIntern()) {
            $query->where('user_id', $user->id);
        } else {
            if ($user->isMentor()) {
                if ($user->school_id) {
                    $query->whereHas('user.internProfile', function ($q) use ($user) {
                        $q->where('school_id', $user->school_id);
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
            if ($request->filled('date')) {
                $query->where('presence_date', $request->date);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
        }

        $presences = $query->paginate(15)->withQueryString();

        return view('presences.index', compact('presences'));
    }

    public function create()
    {
        $user = Auth::user();
        $user->load(['internProfile.building', 'internProfile.shift']);

        $today = Carbon::today()->toDateString();
        $presenceToday = Presence::where('user_id', $user->id)
            ->where('presence_date', $today)
            ->first();

        $building = $user->internProfile?->building ?? Building::first();
        $shift = $user->internProfile?->shift;

        return view('presences.create', compact('presenceToday', 'building', 'shift'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $user->load(['internProfile.building', 'internProfile.shift']);

        $request->validate([
            'image' => ['required', 'string'], // base64 photo data URL
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ], [
            'image.required' => 'Foto selfie absensi wajib diambil.',
            'latitude.required' => 'Koordinat lokasi GPS tidak terdeteksi.',
            'longitude.required' => 'Koordinat lokasi GPS tidak terdeteksi.',
        ]);

        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        $currentTime = $now->toTimeString();

        // Cek apakah sudah absen masuk hari ini
        $existing = Presence::where('user_id', $user->id)
            ->where('presence_date', $today)
            ->first();

        if ($existing && $existing->time_in) {
            return back()->with('error', 'Anda sudah melakukan absensi masuk hari ini.');
        }

        $building = $user->internProfile?->building ?? Building::first();
        if ($building) {
            $distance = $building->getDistanceTo((float)$request->latitude, (float)$request->longitude);
            if ($distance > $building->radius_meters) {
                return back()->with('error', 'Gagal: Anda berada di luar radius kantor (' . round($distance) . ' meter dari lokasi). Jarak maksimal yang diperbolehkan adalah ' . $building->radius_meters . ' meter.');
            }
        }

        // Tentukan Status (Tepat Waktu / Terlambat)
        $status = 'ontime';
        $shift = $user->internProfile?->shift;
        if ($shift) {
            $shiftTimeIn = Carbon::parse($shift->time_in);
            $actualTimeIn = Carbon::parse($currentTime);

            if ($actualTimeIn->gt($shiftTimeIn->copy()->addMinutes(30))) {
                $status = 'very_late';
            } elseif ($actualTimeIn->gt($shiftTimeIn)) {
                $status = 'late';
            }
        }

        // Simpan foto selfie
        $imagePath = $this->saveBase64Image($request->image, 'presences');

        Presence::create([
            'user_id' => $user->id,
            'presence_date' => $today,
            'time_in' => $currentTime,
            'picture_in' => $imagePath,
            'latitude_in' => $request->latitude,
            'longitude_in' => $request->longitude,
            'status' => $status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Absensi masuk berhasil dicatat. Status: ' . ($status === 'ontime' ? 'Tepat Waktu' : 'Terlambat') . ' (' . $currentTime . ').');
    }

    public function storeOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();

        $presence = Presence::where('user_id', $user->id)
            ->where('presence_date', $today)
            ->firstOrFail();

        if ($presence->time_out) {
            return back()->with('error', 'Anda sudah melakukan absensi pulang hari ini.');
        }

        $request->validate([
            'image' => ['required', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $imagePath = $this->saveBase64Image($request->image, 'presences');

        $presence->update([
            'time_out' => $now->toTimeString(),
            'picture_out' => $imagePath,
            'latitude_out' => $request->latitude,
            'longitude_out' => $request->longitude,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Absensi pulang berhasil dicatat pada jam ' . $now->toTimeString() . '. Selamat beristirahat!');
    }

    /**
     * Decode base64 image data and store safely in storage/app/public
     */
    private function saveBase64Image(string $base64Data, string $folder): string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
            $data = substr($base64Data, strpos($base64Data, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, jpeg

            if (!in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                $type = 'jpg';
            }

            $data = base64_decode($data);
            if ($data === false) {
                throw new \Exception('Gagal memproses data gambar selfie.');
            }
        } else {
            throw new \Exception('Format gambar tidak valid.');
        }

        $filename = $folder . '/' . Str::random(30) . '.' . $type;
        Storage::disk('public')->put($filename, $data);

        return $filename;
    }
}
