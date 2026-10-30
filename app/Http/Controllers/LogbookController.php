<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Logbook;
use Carbon\Carbon;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Logbook::with('user')->latest('log_date');

        if ($user->isIntern()) {
            $query->where('user_id', $user->id);
        } else {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('date')) {
                $query->where('log_date', $request->date);
            }
        }

        $logbooks = $query->paginate(15)->withQueryString();

        return view('logbooks.index', compact('logbooks'));
    }

    public function create()
    {
        return view('logbooks.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'log_date' => ['required', 'date'],
            'work_type' => ['required', 'string', 'max:100'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'technician_name' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'], // Max 3MB, image only
            'signature' => ['nullable', 'string'], // base64 canvas signature
        ], [
            'log_date.required' => 'Tanggal logbook wajib diisi.',
            'work_type.required' => 'Jenis pekerjaan wajib diisi.',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
            'photo.image' => 'Berkas harus berupa gambar (JPG, PNG, WebP).',
            'photo.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('logbooks/photos', 'public');
        }

        $signaturePath = null;
        if ($request->filled('signature') && str_starts_with($request->signature, 'data:image')) {
            $signaturePath = $this->saveBase64Signature($request->signature, 'logbooks/signatures');
        }

        Logbook::create([
            'user_id' => $user->id,
            'log_date' => $request->log_date,
            'work_type' => $request->work_type,
            'customer_name' => $request->customer_name,
            'technician_name' => $request->technician_name,
            'description' => $request->description,
            'photo' => $photoPath,
            'signature_intern' => $signaturePath,
            'status' => 'submitted',
        ]);

        return redirect()->route('logbooks.index')
            ->with('success', 'Catatan logbook berhasil dikirim dan menunggu verifikasi pembimbing.');
    }

    public function show(Logbook $logbook)
    {
        $user = Auth::user();

        if ($user->isIntern() && $logbook->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses melihat logbook ini.');
        }

        return view('logbooks.show', compact('logbook'));
    }

    public function review(Request $request, Logbook $logbook)
    {
        $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'mentor_feedback' => ['nullable', 'string'],
        ]);

        $logbook->update([
            'status' => $request->status,
            'mentor_feedback' => $request->mentor_feedback,
        ]);

        $statusText = $request->status === 'approved' ? 'disetujui' : 'ditolak / diminta revisi';

        return back()->with('success', 'Status logbook berhasil diperbarui menjadi ' . $statusText . '.');
    }

    private function saveBase64Signature(string $base64Data, string $folder): string
    {
        $data = substr($base64Data, strpos($base64Data, ',') + 1);
        $decoded = base64_decode($data);
        $filename = $folder . '/' . Str::random(30) . '.png';
        Storage::disk('public')->put($filename, $decoded);

        return $filename;
    }
}
