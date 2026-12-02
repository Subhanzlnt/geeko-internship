<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\School;
use App\Models\Presence;
use App\Models\Logbook;
use Carbon\Carbon;

class MentorMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // If mentor, filter strictly by mentor's school; if admin, allow filtering by any school
        $selectedSchoolId = null;
        if ($user->isMentor()) {
            $selectedSchoolId = $user->school_id;
        } elseif ($user->isAdmin() && $request->filled('school_id')) {
            $selectedSchoolId = $request->school_id;
        }

        $schools = School::orderBy('name', 'ASC')->get();

        // 1. Query Interns (Siswa Bimbingan)
        $internsQuery = User::where('role', 'intern')
            ->with(['internProfile.school', 'internProfile.building', 'internProfile.shift', 'logbooks']);

        if ($selectedSchoolId) {
            $internsQuery->whereHas('internProfile', function ($q) use ($selectedSchoolId) {
                $q->where('school_id', $selectedSchoolId);
            });
        }

        $interns = $internsQuery->latest()->get();
        $internIds = $interns->pluck('id');

        // 2. Query Today's Presences
        $today = Carbon::today()->format('Y-m-d');
        $presencesToday = Presence::whereDate('presence_date', $today)
            ->whereIn('user_id', $internIds)
            ->with('user')
            ->get()
            ->keyBy('user_id');

        // 3. Query Recent Logbooks
        $recentLogbooks = Logbook::whereIn('user_id', $internIds)
            ->with('user')
            ->latest('log_date')
            ->take(15)
            ->get();

        // 4. Calculate Stats
        $totalStudents = $interns->count();
        $presentTodayCount = $presencesToday->whereIn('status', ['ontime', 'late', 'very_late'])->count();
        $totalLogbooksCount = Logbook::whereIn('user_id', $internIds)->count();
        $totalPointsEarned = Logbook::whereIn('user_id', $internIds)->sum('job_point');

        // Map total points to each student
        foreach ($interns as $intern) {
            $intern->total_points = $intern->logbooks->sum('job_point');
            $intern->total_logs = $intern->logbooks->count();
            $intern->today_presence = $presencesToday->get($intern->id);
        }

        $currentSchool = $selectedSchoolId ? School::find($selectedSchoolId) : null;

        return view('mentor.monitoring', compact(
            'interns',
            'schools',
            'selectedSchoolId',
            'currentSchool',
            'presencesToday',
            'recentLogbooks',
            'totalStudents',
            'presentTodayCount',
            'totalLogbooksCount',
            'totalPointsEarned'
        ));
    }
}
