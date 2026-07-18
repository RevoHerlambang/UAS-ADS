@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@push('styles')
<style>
    .stat-card {
        border-radius: 16px;
        border: none;
        overflow: hidden;
        position: relative;
    }
    .stat-card .card-body {
        padding: 1.5rem;
        position: relative;
        z-index: 2;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin-bottom: 1rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.2;
    }
    .stat-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-decor {
        position: absolute;
        right: -20px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.05;
        z-index: 1;
        transform: rotate(-15deg);
    }
    
    .bg-gradient-primary { background: linear-gradient(135deg, var(--primary), #1565C0); }
    .bg-gradient-success { background: linear-gradient(135deg, var(--accent), #27ae60); }
    .bg-gradient-warning { background: linear-gradient(135deg, #f1c40f, #f39c12); }
    .bg-gradient-info { background: linear-gradient(135deg, var(--secondary), #2980b9); }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
</style>
@endpush

@section('content')
<div class="row g-4 mb-4">
    {{-- Total Pasien --}}
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card card-hover h-100 shadow-sm">
            <div class="card-body">
                <div class="stat-icon bg-gradient-primary shadow-sm">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-label">Total Pasien</div>
                <div class="stat-value">{{ number_format($totalPasien, 0, ',', '.') }}</div>
                <i class="bi bi-people-fill stat-decor text-primary"></i>
            </div>
        </div>
    </div>

    {{-- Kunjungan Hari Ini --}}
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card card-hover h-100 shadow-sm">
            <div class="card-body">
                <div class="stat-icon bg-gradient-success shadow-sm">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div class="stat-label">Kunjungan Hari Ini</div>
                <div class="stat-value">{{ number_format($kunjunganHariIni, 0, ',', '.') }}</div>
                <i class="bi bi-calendar-check-fill stat-decor text-success"></i>
            </div>
        </div>
    </div>

    {{-- Stok Obat Kritis --}}
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card card-hover h-100 shadow-sm">
            <div class="card-body">
                <div class="stat-icon bg-gradient-warning shadow-sm">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="stat-label">Stok Obat Kritis</div>
                <div class="stat-value">{{ $stokKritis }}</div>
                <i class="bi bi-capsule stat-decor text-warning"></i>
            </div>
        </div>
    </div>

    {{-- Total Dokter --}}
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card card-hover h-100 shadow-sm">
            <div class="card-body">
                <div class="stat-icon bg-gradient-info shadow-sm">
                    <i class="bi bi-person-heart"></i>
                </div>
                <div class="stat-label">Total Dokter</div>
                <div class="stat-value">{{ number_format($totalDokter, 0, ',', '.') }}</div>
                <i class="bi bi-person-heart stat-decor text-info"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Chart Kunjungan --}}
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0" style="color: var(--primary);">
                    <i class="bi bi-graph-up-arrow me-2"></i>Statistik Kunjungan (7 Hari Terakhir)
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="kunjunganChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribusi Poli --}}
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0" style="color: var(--primary);">
                    <i class="bi bi-pie-chart-fill me-2"></i>Kunjungan Per Poli (Hari Ini)
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 250px;">
                    <canvas id="poliChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Aktivitas Terbaru (DataTables) --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
        <h6 class="fw-bold mb-0" style="color: var(--primary);">
            <i class="bi bi-clock-history me-2"></i>Pendaftaran Kunjungan Terbaru
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="recentActivityTable" width="100%">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Waktu</th>
                        <th>Nama Pasien</th>
                        <th>Poliklinik</th>
                        <th>Dokter Tujuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftaranTerbaru as $pendaftaran)
                    <tr>
                        <td><span class="badge bg-light text-dark border">{{ $pendaftaran->no_pendaftaran }}</span></td>
                        <td>{{ $pendaftaran->created_at->format('H:i') }}</td>
                        <td class="fw-medium">{{ $pendaftaran->pasien->nama_lengkap }}</td>
                        <td>{{ $pendaftaran->poli->nama_poli }}</td>
                        <td>
                            @if($pendaftaran->dokter)
                                {{ $pendaftaran->dokter->nama_lengkap }}
                            @else
                                <span class="text-muted fst-italic">Belum ditentukan</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeClass = match($pendaftaran->status) {
                                    'Menunggu' => 'bg-warning text-dark',
                                    'Dipanggil' => 'bg-info text-dark',
                                    'Dalam Pemeriksaan' => 'bg-primary',
                                    'Selesai' => 'bg-success',
                                    'Batal' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $pendaftaran->status }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable
        $('#recentActivityTable').DataTable({
            order: [[1, 'desc']],
            pageLength: 5,
            lengthMenu: [5, 10, 25],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
        });

        // Data for Line Chart
        const chartLabels = {!! json_encode($kunjunganMingguan['labels']) !!};
        const chartData = {!! json_encode($kunjunganMingguan['data']) !!};

        // Line Chart Configuration
        const ctxLine = document.getElementById('kunjunganChart').getContext('2d');
        
        // Create gradient for line chart fill
        let gradient = ctxLine.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(15, 76, 129, 0.5)'); // primary color with opacity
        gradient.addColorStop(1, 'rgba(15, 76, 129, 0.0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: chartData,
                    borderColor: '#0F4C81',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#2ECC71',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(26, 35, 50, 0.9)',
                        padding: 12,
                        titleFont: { size: 14, family: 'Inter' },
                        bodyFont: { size: 14, family: 'Inter' },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Pasien';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: 'rgba(0,0,0,0.05)' },
                        ticks: { stepSize: 1, font: { family: 'Inter' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter' } }
                    }
                }
            }
        });

        // Data for Doughnut Chart
        const poliLabels = {!! json_encode($kunjunganPerPoli->keys()) !!};
        const poliData = {!! json_encode($kunjunganPerPoli->values()) !!};

        const ctxPoli = document.getElementById('poliChart').getContext('2d');
        
        if (poliData.length === 0) {
            // Show empty state if no data
            ctxPoli.font = "14px Inter";
            ctxPoli.textAlign = "center";
            ctxPoli.fillStyle = "#6c757d";
            ctxPoli.fillText("Belum ada kunjungan hari ini", 200, 125);
        } else {
            new Chart(ctxPoli, {
                type: 'doughnut',
                data: {
                    labels: poliLabels,
                    datasets: [{
                        data: poliData,
                        backgroundColor: [
                            '#0F4C81', '#42A5F5', '#2ECC71', '#f1c40f', '#e74c3c', '#9b59b6'
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: { family: 'Inter', size: 12 }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
