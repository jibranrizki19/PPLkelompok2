<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\KtmVerification;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminKtmVerificationController extends Controller
{
    public function index(): View
    {
        return view('verification.admin', [
            'verifications' => KtmVerification::query()->with('student')
                ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
                ->latest('updated_at')->latest('id')->simplePaginate(15),
            'dashboardRoute' => 'admin.dashboard',
            'heading' => 'Verifikasi KTM',
            'roleLabel' => UserRole::Admin->label(),
            'adminModules' => config('bookswapping.admin_modules'),
        ]);
    }

    public function update(Request $request, KtmVerification $verification): RedirectResponse
    {
        $decision = $request->validate([
            'decision' => ['required', 'in:accept,reject'],
            'reason' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($request, $verification, $decision): void {
                $student = User::query()->lockForUpdate()->findOrFail($verification->user_id);
                $verification = KtmVerification::query()->lockForUpdate()->findOrFail($verification->id);

                if ($verification->status !== 'menunggu' || $student->nim !== null) {
                    throw ValidationException::withMessages(['decision' => 'Pengajuan sudah diproses.']);
                }

                if ($decision['decision'] === 'accept') {
                    if (User::query()->where('nim', $verification->nim)->exists()) {
                        throw ValidationException::withMessages(['decision' => 'NIM sudah terverifikasi untuk akun lain.']);
                    }
                    $student->nim = $verification->nim;
                    $student->save();
                    $verification->status = 'disetujui';
                } else {
                    $verification->status = 'ditolak';
                    $verification->alasan_penolakan = $decision['reason'];
                }

                $verification->diperiksa_oleh = $request->user()->id;
                $verification->diperiksa_pada = now();
                $verification->save();
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['decision' => 'NIM sudah terverifikasi untuk akun lain.']);
        }

        return redirect()->route('admin.verification.index')->with('status', 'Keputusan berhasil disimpan.');
    }
}
