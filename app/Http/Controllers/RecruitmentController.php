<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recruitment;

class RecruitmentController extends Controller
{
    /**
     * Public page: recruitment form for students/schools
     */
    public function create()
    {
        return view('recruitments.create');
    }

    /**
     * Public handler: store new application with STRICT file validation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'leader_name' => ['required', 'string', 'max:150'],
            'leader_email' => ['required', 'email', 'max:150'],
            'leader_phone' => ['required', 'string', 'max:20'],
            'leader_address' => ['nullable', 'string'],
            'school_name' => ['required', 'string', 'max:150'],
            'school_address' => ['nullable', 'string'],
            'mentor_name' => ['required', 'string', 'max:150'],
            'mentor_phone' => ['required', 'string', 'max:20'],
            'members' => ['nullable', 'string'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'],
            'cover_letter' => ['required', 'file', 'mimes:pdf', 'max:5120'], // ONLY PDF, max 5MB (Anti-RCE!)
            'proposal' => ['nullable', 'file', 'mimes:pdf', 'max:10240'], // ONLY PDF, max 10MB
        ], [
            'cover_letter.required' => 'Surat pengantar magang dari sekolah wajib diunggah.',
            'cover_letter.mimes' => 'Surat pengantar harus dalam format PDF.',
            'cover_letter.max' => 'Ukuran surat pengantar maksimal 5MB.',
            'proposal.mimes' => 'Proposal magang harus dalam format PDF.',
            'proposal.max' => 'Ukuran berkas proposal maksimal 10MB.',
        ]);

        $coverLetterPath = $request->file('cover_letter')->store('recruitments/cover_letters', 'public');
        $proposalPath = null;
        if ($request->hasFile('proposal')) {
            $proposalPath = $request->file('proposal')->store('recruitments/proposals', 'public');
        }

        Recruitment::create([
            'leader_name' => $validated['leader_name'],
            'leader_email' => $validated['leader_email'],
            'leader_phone' => $validated['leader_phone'],
            'leader_address' => $validated['leader_address'] ?? null,
            'school_name' => $validated['school_name'],
            'school_address' => $validated['school_address'] ?? null,
            'mentor_name' => $validated['mentor_name'],
            'mentor_phone' => $validated['mentor_phone'],
            'members' => $validated['members'] ?? null,
            'duration_months' => $validated['duration_months'],
            'cover_letter_file' => $coverLetterPath,
            'proposal_file' => $proposalPath,
            'status' => 'pending',
        ]);

        return redirect()->route('recruitments.create')
            ->with('success', 'Pendaftaran magang Anda berhasil dikirim! Tim PT Geeko Komputer Indonesia akan meninjau berkas Anda dan menghubungi melalui email/WhatsApp.');
    }

    /**
     * Admin/Mentor: list all recruitment applications
     */
    public function index(Request $request)
    {
        $query = Recruitment::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $recruitments = $query->paginate(15)->withQueryString();

        return view('recruitments.index', compact('recruitments'));
    }

    public function show(Recruitment $recruitment)
    {
        return view('recruitments.show', compact('recruitment'));
    }

    public function updateStatus(Request $request, Recruitment $recruitment)
    {
        $request->validate([
            'status' => ['required', 'in:accepted,rejected,pending'],
            'reply_letter' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $data = ['status' => $request->status];

        if ($request->hasFile('reply_letter')) {
            $data['reply_letter_file'] = $request->file('reply_letter')->store('recruitments/replies', 'public');
        }

        $recruitment->update($data);

        return back()->with('success', 'Status pendaftar berhasil diperbarui menjadi: ' . $recruitment->status_label);
    }
}
