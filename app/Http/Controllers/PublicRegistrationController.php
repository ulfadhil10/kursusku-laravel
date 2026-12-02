<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->whereDate('start_date', '>=', today())
            ->get();

        return view('public-registration.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:15'],
            'course_id' => ['required', 'exists:courses,id'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Pastikan kursus masih dibuka
        $course = Course::where('status', 'open')
            ->whereDate('start_date', '>=', today())
            ->findOrFail($validated['course_id']);

        // Cari peserta berdasarkan email
        $participant = Participant::where(
            'email',
            $validated['email']
        )->first();

        // Foto wajib untuk peserta yang belum terdaftar
        if (!$participant && !$request->hasFile('photo')) {
            return back()
                ->withErrors(['photo' => 'Foto wajib diunggah untuk peserta baru.'])
                ->withInput();
        }

        DB::transaction(function () use (
            $validated,
            $request,
            $participant
        ) {
            // Jika email sudah ada, gunakan data peserta lama
            if (!$participant) {
                $photoPath = $request->file('photo')
                    ->store('participants', 'public');

                $participant = Participant::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'photo' => $photoPath,
                ]);
            }

            // Buat pendaftaran kursus
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $validated['course_id'],
                'status' => 'registered',
            ]);
        });

        return redirect()
            ->route('public-registration.create')
            ->with('success', 'Pendaftaran berhasil! Data peserta berhasil digunakan.');
    }
}
