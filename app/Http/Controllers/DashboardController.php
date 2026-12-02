<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = [
            'totalCourses' => Course::count(),
            'totalParticipants' => Participant::count(),
            'totalEnrollments' => Enrollment::count(),
            'totalStaff' => $user && $user->role === 'admin'
                ? User::whereIn('role', ['admin', 'operator'])->count()
                : null,
        ];

        return view('dashboard.index', compact('user', 'data'));
    }
}
