<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Logbook;
use App\Models\JobCategory;
use App\Models\Jobdesk;
use App\Models\CustomerService;
use App\Models\Technician;
use App\Models\Building;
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
                $query->where('log_date', $request->date);
            }
        }

        $logbooks = $query->paginate(15)->withQueryString();

        return view('logbooks.index', compact('logbooks'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $internProfile = $user->internProfile;
        $studentBranchId = $internProfile?->building_id;

        // If admin/mentor testing or viewing, allow switching branch filter
        if (($user->isAdmin() || $user->isMentor()) && $request->filled('branch_id')) {
            $studentBranchId = $request->branch_id;
        }

        $customerServicesQuery = CustomerService::query();
        $techniciansQuery = Technician::query();

        if ($studentBranchId) {
            $customerServicesQuery->where('branch_id', $studentBranchId);
            $techniciansQuery->where('branch_id', $studentBranchId);
        } elseif ($user->isIntern()) {
            // Intern has not been placed by admin yet
            $customerServicesQuery->whereRaw('1 = 0');
            $techniciansQuery->whereRaw('1 = 0');
        }

        $customerServices = $customerServicesQuery->orderBy('name', 'ASC')->get();
        $technicians = $techniciansQuery->orderBy('name', 'ASC')->get();
        $studentBranch = $studentBranchId ? Building::find($studentBranchId) : null;
        $allBuildings = ($user->isAdmin() || $user->isMentor()) ? Building::orderBy('name', 'ASC')->get() : collect();

        $jobCategories = JobCategory::with(['jobdesks' => function ($query) {
            $query->orderBy('name', 'ASC');
        }])->orderBy('id', 'ASC')->get();

        $jobCategoryMap = $jobCategories->mapWithKeys(function ($cat) {
            return [$cat->id => $cat->jobdesks->map(function ($job) {
                return [
                    'id' => $job->id,
                    'name' => $job->name,
                    'points' => (int) $job->points,
                ];
            })];
        });

        return view('logbooks.create', compact(
            'jobCategories',
            'customerServices',
            'technicians',
            'jobCategoryMap',
            'studentBranch',
            'studentBranchId',
            'allBuildings'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'log_date' => ['required', 'date'],
            'repair_code' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'], // Kerusakan / problem description
            'cs_name' => ['nullable', 'string', 'max:150'],
            'technician_name' => ['nullable', 'string', 'max:150'],
            'jenis_job' => ['required'], // Jenis Job Desk
            'job_id' => ['required'], // Job Desk (Turunan)
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // Max 5MB
            'signature' => ['nullable', 'string'], // TTD 1: base64 canvas signature CS
            'signature_technician' => ['nullable', 'string'], // TTD 2: base64 canvas signature Teknisi
            'notes' => ['nullable', 'string'], // Catatan opsional
        ], [
            'log_date.required' => 'Tanggal logbook wajib diisi.',
            'description.required' => 'Keterangan kerusakan / kendala perangkat wajib diisi.',
            'jenis_job.required' => 'Silakan pilih Jenis Job Desk.',
            'job_id.required' => 'Silakan pilih Job Desk yang dikerjakan.',
            'photo.image' => 'Berkas bukti foto harus berupa format gambar (JPG, PNG, WebP).',
            'photo.max' => 'Ukuran file foto dokumentasi maksimal 5MB.',
        ]);

        // Resolving Job Category & Jobdesk Data
        $category = is_numeric($request->jenis_job) ? JobCategory::find($request->jenis_job) : null;
        $categoryName = $category ? $category->name : (string) $request->jenis_job;

        $jobdesk = is_numeric($request->job_id) ? Jobdesk::find($request->job_id) : null;
        $jobDetailName = $jobdesk ? $jobdesk->name : (string) $request->job_id;
        $jobPoint = $jobdesk ? (int) $jobdesk->points : 0;

        $repairCode = $request->repair_code ?: $request->customer_name;
        $workType = $categoryName . ' - ' . $jobDetailName;

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('logbooks/photos', 'public');
        }

        $signaturePath = null;
        if ($request->filled('signature') && str_starts_with($request->signature, 'data:image')) {
            $signaturePath = $this->saveBase64Signature($request->signature, 'logbooks/signatures');
        }

        $signatureTechPath = null;
        if ($request->filled('signature_technician') && str_starts_with($request->signature_technician, 'data:image')) {
            $signatureTechPath = $this->saveBase64Signature($request->signature_technician, 'logbooks/signatures');
        }

        Logbook::create([
            'user_id' => $user->id,
            'log_date' => $request->log_date,
            'work_type' => $workType,
            'job_category' => $categoryName,
            'job_detail' => $jobDetailName,
            'job_point' => $jobPoint,
            'repair_code' => $repairCode,
            'customer_name' => $repairCode,
            'cs_name' => $request->cs_name,
            'technician_name' => $request->technician_name,
            'description' => $request->description,
            'damage_description' => $request->description,
            'photo' => $photoPath,
            'signature_intern' => $signaturePath,
            'signature_mentor' => $signatureTechPath,
            'mentor_feedback' => $request->notes,
        ]);

        return redirect()->route('logbooks.index')
            ->with('success', 'Catatan logbook berhasil disimpan.');
    }

    public function getJobdesksByCategory($categoryId)
    {
        $jobdesks = Jobdesk::where('job_category_id', $categoryId)
            ->orderBy('name', 'ASC')
            ->get(['id', 'name', 'points']);

        return response()->json($jobdesks);
    }

    public function show(Logbook $logbook)
    {
        $user = Auth::user();

        if ($user->isIntern() && $logbook->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses melihat logbook ini.');
        }

        if ($user->isMentor()) {
            $studentSchoolId = $logbook->user?->internProfile?->school_id;
            if (!$user->school_id || (int) $studentSchoolId !== (int) $user->school_id) {
                abort(403, 'Anda hanya dapat melihat logbook siswa dari instansi asal Anda.');
            }
        }

        return view('logbooks.show', compact('logbook'));
    }

    public function destroy(Logbook $logbook)
    {
        foreach ([$logbook->photo, $logbook->signature_intern, $logbook->signature_mentor] as $filePath) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        $logbook->delete();

        return redirect()->route('logbooks.index')
            ->with('success', 'Data logbook berhasil dihapus.');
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
