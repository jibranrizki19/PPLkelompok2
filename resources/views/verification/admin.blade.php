@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="card">
        <div class="card-header"><h2 class="card-title">Pengajuan mahasiswa</h2></div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Foto KTM</th><th>Status</th><th>Keputusan</th></tr></thead>
                <tbody>
                    @forelse ($verifications as $verification)
                        <tr>
                            <td>{{ $verification->student->name }}<div class="text-secondary">{{ $verification->student->email }}</div></td>
                            <td>{{ $verification->nim }}</td>
                            <td><a href="{{ route('verification.photo', $verification) }}" target="_blank" rel="noopener">Lihat foto</a></td>
                            <td>{{ ucfirst($verification->status) }} @if ($verification->alasan_penolakan)<div class="text-secondary">{{ $verification->alasan_penolakan }}</div>@endif</td>
                            <td>
                                @if ($verification->status === 'menunggu')
                                    <form method="post" action="{{ route('admin.verification.update', $verification) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="form-label" for="reason-{{ $verification->id }}">Alasan (jika ditolak)</label>
                                        <input id="reason-{{ $verification->id }}" name="reason" class="form-control mb-2" maxlength="500">
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary btn-sm" name="decision" value="accept">Setujui</button>
                                            <button class="btn btn-outline-danger btn-sm" name="decision" value="reject">Tolak</button>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($verifications->hasPages())
            <div class="card-footer">{{ $verifications->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </div>
@endsection
