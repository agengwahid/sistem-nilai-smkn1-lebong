@extends($layout)

@section('content')
<h4>Ganti Password</h4>

<div class="card col-md-6">
    <div class="card-body">

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <div class="mb-3">
                <label>Password Lama</label>
                <input type="password" name="password_lama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password_baru" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_baru_confirmation" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="/profil" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
}).then(() => {
    window.location.href = '/profil';
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}'
});
</script>
@endif
@endsection
