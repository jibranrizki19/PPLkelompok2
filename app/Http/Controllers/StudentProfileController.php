<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\UpdateStudentProfileRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'student' => $request->user(),
            'dashboardRoute' => 'student.dashboard',
            'heading' => 'Edit Profil',
            'roleLabel' => UserRole::Student->label(),
        ]);
    }

    public function update(UpdateStudentProfileRequest $request): RedirectResponse
    {
        $student = $request->user();
        $student->fill($request->safe()->only(['name', 'email']));

        if ($student->isDirty('email')) {
            $student->email_verified_at = null;
        }

        try {
            $student->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Email sudah digunakan.']);
        }

        return redirect()->route('student.profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}
