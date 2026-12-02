<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Presence;
use App\Models\Logbook;
use App\Models\Recruitment;
use App\Models\Building;
use App\Models\Shift;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        if ($user->isMentor()) {
            return redirect()->route('mentor.monitoring');
        }

        if ($user->isAdmin()) {
            $totalInterns = User::where('role', 'intern')->count();
            $presencesToday = Presence::where('presence_date', $today)->count();
            $lateToday = Presence::where('presence_date', $today)->whereIn('status', ['late', 'very_late'])->count();
            $totalLogbooks = Logbook::count();
            $pendingRecruitments = Recruitment::where('status', 'pending')->count();

            $recentPresences = Presence::with(['user.internProfile.school'])
                ->where('presence_date', $today)
                ->latest()
                ->take(10)
                ->get();

            return view('dashboard.admin', compact(
                'totalInterns',
                'presencesToday',
                'lateToday',
                'totalLogbooks',
                'pendingRecruitments',
                'recentPresences'
            ));
        }

        // Intern Dashboard
        $user->load(['internProfile.school', 'internProfile.building', 'internProfile.shift']);
        $presenceToday = Presence::where('user_id', $user->id)
            ->where('presence_date', $today)
            ->first();

        $recentPresences = Presence::where('user_id', $user->id)
            ->latest('presence_date')
            ->take(7)
            ->get();

        $recentLogbooks = Logbook::where('user_id', $user->id)
            ->latest('log_date')
            ->take(5)
            ->get();

        $totalPoints = (int) Logbook::where('user_id', $user->id)->sum('job_point');

        return view('dashboard.intern', compact(
            'presenceToday',
            'recentPresences',
            'recentLogbooks',
            'totalPoints'
        ));
    }
}
