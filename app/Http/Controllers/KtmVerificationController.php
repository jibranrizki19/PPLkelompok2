<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\SubmitKtmVerificationRequest;
use App\Models\KtmVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class KtmVerificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('verification.student', [
            'verification' => KtmVerification::query()->where('user_id', $request->user()->id)->first(),
            'dashboardRoute' => 'student.dashboard',
            'heading' => 'Verifikasi KTM',
            'roleLabel' => UserRole::Student->label(),
        ]);
    }

    public function store(SubmitKtmVerificationRequest $request): RedirectResponse
    {
        $path = $request->file('foto')->store('ktm-verifications', 'local');
        if ($path === false) {
            throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan.']);
        }

        try {
            $oldPath = DB::transaction(function () use ($request, $path): ?string {
                $student = User::query()->lockForUpdate()->findOrFail($request->user()->id);
                $verification = KtmVerification::query()->where('user_id', $student->id)->first();

                if ($student->nim !== null || ($verification && $verification->status !== 'ditolak')) {
                    throw ValidationException::withMessages(['nim' => 'Pengajuan sudah ada atau akun sudah terverifikasi.']);
                }

                if (User::query()->where('nim', $request->validated('nim'))->exists()) {
                    throw ValidationException::withMessages(['nim' => 'NIM sudah terverifikasi untuk akun lain.']);
                }

                $verification ??= new KtmVerification(['user_id' => $student->id]);
                $oldPath = $verification->foto_path;
                $verification->fill([
                    'nim' => $request->validated('nim'),
                    'foto_path' => $path,
                    'status' => 'menunggu',
                ]);
                $verification->alasan_penolakan = null;
                $verification->diperiksa_oleh = null;
                $verification->diperiksa_pada = null;
                $verification->save();

                return $oldPath;
            }, 3);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('student.verification.index')->with('status', 'Pengajuan berhasil dikirim.');
    }

    public function photo(Request $request, KtmVerification $verification): StreamedResponse
    {
        abort_unless($request->user()->role === UserRole::Admin || $verification->user_id === $request->user()->id, 403);
        abort_unless(Storage::disk('local')->exists($verification->foto_path), 404);

        return Storage::disk('local')->response($verification->foto_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
