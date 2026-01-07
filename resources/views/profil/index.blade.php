@extends($layout)

@section('content')
<h4>Profil Pengguna</h4>

<div class="card p-4" style="max-width: 500px">
    <div class="mb-3">
        <label class="form-label fw-bold">Nama</label>
        <div class="form-control bg-light">
            {{ $user->nama ?? '-' }}
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Username</label>
        <div class="form-control bg-light">
            {{ $user->username }}
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Role</label>
        <div class="form-control bg-light">
            {{ ucfirst($user->role) }}
        </div>
    </div>

<a href="{{ route('password.edit') }}" class="btn btn-warning">
    Ganti Password
</a>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    });
</script>
@endif
@endsection
