@extends('wali.layout')

@section('content')
<div class="container-fluid">

    {{-- HERO (TIDAK TERLALU LEBAR) --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(135deg, #2563eb, #1e40af); color:white;">
        <div class="card-body py-4 px-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h4 class="fw-semibold mb-1">Selamat Datang 👋</h4>
                    <h2 class="fw-bold mb-1">
                        {{ auth()->user()->nama ?? 'Wali Siswa' }}
                    </h2>
                    <small class="opacity-75">
                        Sistem Pengolahan Nilai Akademik SMKN 1 Lebong
                    </small>
                </div>

                <div class="text-end mt-3 mt-md-0">
                    <div class="fw-semibold">
                        Tahun Ajar {{ $tahunAjar->tahun }}
                    </div>
                    <small class="opacity-75">
                        Semester {{ ucfirst($semester) }}
                    </small>
                </div>
            </div>

        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="row g-4">

        {{-- PROFIL SISWA (RINGKAS & TEGAS) --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h6 class="fw-semibold mb-3">Profil Siswa</h6>

                    <div class="mb-3">
                        <small class="text-muted">Nama</small>
                        <div class="fw-semibold">{{ $siswa->nama }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">NIS</small>
                        <div class="fw-semibold">{{ $siswa->nis }}</div>
                    </div>

                    <div>
                        <small class="text-muted">Kelas</small>
                        <div class="fw-semibold">
                            {{ $siswa->kelas->nama_kelas ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- GRAFIK NILAI --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h6 class="fw-semibold mb-3">Grafik Perkembangan Nilai</h6>

                    {{-- WRAPPER WAJIB --}}
                    <div style="height:320px;">
                        <canvas id="grafikNilai"></canvas>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikNilai');
    if (!canvas) return;

    const labels = {!! json_encode($grafik->keys()->values()) !!};
    const values = {!! json_encode($grafik->values()->values()) !!};

    // Jika tidak ada data
    if (labels.length === 0) {
        canvas.parentElement.innerHTML = `
            <div class="text-muted text-center py-5">
                Belum ada data nilai untuk ditampilkan
            </div>
        `;
        return;
    }

    // HAPUS chart lama (jika ada)
    if (window.nilaiChart) {
        window.nilaiChart.destroy();
    }

    window.nilaiChart = new Chart(canvas.getContext('2d'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Rata-rata Nilai',
                data: values,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.15)',
                borderWidth: 3,
                tension: 0.35,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // AMAN karena wrapper punya height

            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ` Nilai: ${ctx.parsed.y}`;
                        }
                    }
                }
            },

            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Periode (Tahun Ajar - Semester)',
                        font: { weight: '600' }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Nilai',
                        font: { weight: '600' }
                    },
                    ticks: {
                        stepSize: 10
                    }
                }
            }
        }
    });
});
</script>
@endpush
