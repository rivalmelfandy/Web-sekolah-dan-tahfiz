@extends('layouts.admin', ['title' => 'Dashboard Rekap'])

@section('breadcrumb', 'Dashboard Rekap')

@section('content')

{{-- ── HERO ───────────────────────────────────────────────────────── --}}
<div class="rounded-4 p-4 p-md-5 text-white shadow-sm mb-4"
     style="background: linear-gradient(135deg, #0D6B65 0%, #117A74 60%, #138C85 100%);">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="fw-bold mb-1 h3">Assalamu'alaikum, {{ $user->nama_lengkap }}!</h1>
            <p class="mb-0 opacity-75 small">Pantau perkembangan hafalan dan aktivitas halaqah binaan SMA IT Al-Fadhilah.</p>
        </div>
        <div class="d-flex flex-column gap-2 align-items-end">
            @if(isset($periodeList) && $periodeList->isNotEmpty())
                <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2">
                    <label for="periode_id_filter" class="text-white small mb-0 fw-semibold opacity-90">Periode:</label>
                    <select name="periode_id" id="periode_id_filter" class="form-select form-select-sm"
                            style="min-width:200px; max-width:280px; border-radius:8px; font-size:.85rem;"
                            onchange="this.form.submit()">
                        <option value="">— Semua Periode —</option>
                        @foreach($periodeList as $p)
                            <option value="{{ $p->id }}"
                                {{ (isset($periodeSelected) && $periodeSelected && $periodeSelected->id === $p->id) ? 'selected' : '' }}>
                                {{ $p->label }}
                                @if($p->is_active) ✓ Aktif @endif
                            </option>
                        @endforeach
                    </select>
                </form>
            @else
                <span class="badge bg-white bg-opacity-20 text-white px-3 py-2 rounded-pill small">
                    <i class="bi bi-calendar3 me-1"></i>Periode: {{ $periodeLabel }}
                </span>
            @endif
        </div>
    </div>
</div>

@include('admin._alert')

{{-- ── 4 KARTU RINGKASAN ───────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    {{-- Total Siswa dalam Halaqah --}}
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #10B981, #0D9488); box-shadow: 0 4px 10px rgba(16,185,129,.25);">
                        <i class="bi bi-mortarboard-fill fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-people fs-3" style="color:#10B981; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#000000;">{{ $totalSiswaDalamHalaqah }}</div>
                <div class="fw-semibold small mt-1" style="color:#000000;">TOTAL SISWA</div>
                <div class="text-muted" style="font-size:.72rem;">Aktif dalam Halaqah</div>
            </div>
        </div>
    </div>

    {{-- Ustadz Pengampu --}}
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #3B82F6, #2563EB); box-shadow: 0 4px 10px rgba(59,130,246,.25);">
                        <i class="bi bi-person-check-fill fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-person-workspace fs-3" style="color:#3B82F6; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#000000;">{{ $totalUstadz }}</div>
                <div class="fw-semibold small mt-1" style="color:#000000;">USTADZ PENGAMPU</div>
                <div class="text-muted" style="font-size:.72rem;">Semua Aktif Membimbing</div>
            </div>
        </div>
    </div>

    {{-- Rata-Rata Capaian --}}
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #F97316, #EA580C); box-shadow: 0 4px 10px rgba(249,115,22,.25);">
                        <i class="bi bi-graph-up-arrow fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-activity fs-3" style="color:#F97316; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#000000;">
                    {{ $rataCapaianKeseluruhan }}<span class="fs-4 fw-normal text-muted">%</span>
                </div>
                <div class="fw-semibold small mt-1" style="color:#000000;">RATA-RATA CAPAIAN</div>
                <div class="text-muted" style="font-size:.72rem;">
                    @if($rataCapaianKeseluruhan > 0)
                        +{{ $rataCapaianKeseluruhan }}% dari target bulanan
                    @else
                        Belum ada data setoran
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Halaqah Aktif --}}
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #EC4899, #DB2777); box-shadow: 0 4px 10px rgba(236,72,153,.25);">
                        <i class="bi bi-collection-fill fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-diagram-3 fs-3" style="color:#EC4899; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#000000;">{{ $totalHalaqah }}</div>
                <div class="fw-semibold small mt-1" style="color:#000000;">HALAQAH AKTIF</div>
                <div class="text-muted" style="font-size:.72rem;">Kelompok Tahfiz</div>
            </div>
        </div>
    </div>

</div>

{{-- ── KARTU INFORMASI MUTABAAH ────────────────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4 mb-4"
     style="background: linear-gradient(135deg, #FFFBEB 0%, #FEF9C3 100%); border-left: 4px solid #F59E0B !important;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-4">

            {{-- Teks kiri --}}
            <div class="flex-grow-1" style="min-width: 220px;">
                <span class="badge fw-bold px-3 py-1 rounded-pill mb-3 d-inline-block"
                      style="background:#FEF9C3; color:#B45309; font-size:.7rem; letter-spacing:.05em;">
                    <i class="bi bi-lightbulb-fill me-1"></i>INFORMASI MUTABAAH
                </span>
                <h3 class="fw-bold h6 mb-2" style="color:#1F4172;">Evaluasi Berkala Siswa</h3>
                <p class="text-muted small mb-0" style="line-height:1.65; max-width:480px;">
                    Seluruh data capaian siswa disinkronkan langsung dari catatan harian
                    para asatidz pembina halaqah. Buka menu laporan untuk mencetak rekap semester.
                </p>
                @if(Route::has('admin.laporan'))
                <a href="{{ route('admin.laporan') }}"
                   class="btn btn-sm fw-semibold mt-3 rounded-pill"
                   style="background:#F59E0B; border:none; color:#fff; padding-left:18px; padding-right:18px;">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Buka Laporan Evaluasi
                </a>
                @endif
            </div>

            {{-- 3 Badge ringkasan di kanan --}}
            <div class="d-flex flex-wrap gap-3 align-items-start" style="min-width: 240px;">
                <div class="d-flex align-items-center gap-3 py-2 px-3 rounded-3 flex-grow-1"
                     style="background:rgba(17,122,116,.07); min-width:120px;">
                    <i class="bi bi-person-check-fill fs-4" style="color:#117A74;"></i>
                    <div>
                        <div class="fw-bold" style="color:#117A74; font-size:1.1rem; line-height:1;">{{ $totalUstadz ?? 0 }}</div>
                        <div class="text-muted" style="font-size:.72rem;">Ustadz</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 py-2 px-3 rounded-3 flex-grow-1"
                     style="background:rgba(17,122,116,.07); min-width:120px;">
                    <i class="bi bi-mortarboard-fill fs-4" style="color:#117A74;"></i>
                    <div>
                        <div class="fw-bold" style="color:#117A74; font-size:1.1rem; line-height:1;">{{ $totalSiswaDalamHalaqah ?? 0 }}</div>
                        <div class="text-muted" style="font-size:.72rem;">Siswa</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 py-2 px-3 rounded-3 flex-grow-1"
                     style="background:rgba(17,122,116,.07); min-width:120px;">
                    <i class="bi bi-collection-fill fs-4" style="color:#117A74;"></i>
                    <div>
                        <div class="fw-bold" style="color:#117A74; font-size:1.1rem; line-height:1;">{{ $totalHalaqah ?? 0 }}</div>
                        <div class="text-muted" style="font-size:.72rem;">Halaqah</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ── GRAFIK BATANG (LEBAR PENUH) ─────────────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <h2 class="fw-bold mb-0 h5" style="color:#000000;">
                <i class="bi bi-bar-chart-fill me-2" style="color:#0f172a;"></i>Aktivitas Mingguan Halaqah
            </h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="text-muted small">Minggu Ini</span>
                @if($grafikMingguan->isNotEmpty())
                <select id="pilihanHalaqah" class="form-select form-select-sm"
                        style="width:auto; min-width:160px; border-color:#E2E8F0; border-radius:8px; font-size:.8rem;">
                    @foreach($grafikMingguan as $gh)
                        <option value="{{ $loop->index }}">{{ $gh['nama_halaqah'] }}</option>
                    @endforeach
                </select>
                @endif
            </div>
        </div>
        <div class="text-muted small mb-3" style="font-size:.72rem;">
            <i class="bi bi-calendar3 me-1"></i>{{ $labelMinggu }}
        </div>

        @if($grafikMingguan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bar-chart display-5 d-block mb-2 opacity-25"></i>
                @if(isset($periodeSelected) && $periodeSelected && !$periodeSelected->is_active)
                    <p class="mb-0 small">Belum ada data tahfiz pada periode ini.</p>
                @else
                    <p class="mb-0 small">Belum ada halaqah. <a href="{{ route('admin.halaqah.create') }}" style="color:#117A74;">Tambah halaqah</a> untuk melihat grafik.</p>
                @endif
            </div>
        @else
            <div id="grafik-kosong" class="text-center py-5 text-muted" style="display:none;">
                <i class="bi bi-people display-5 d-block mb-2 opacity-25"></i>
                <p class="mb-0 small">Belum ada siswa di halaqah ini.</p>
            </div>
            <div id="grafik-wrapper" style="position: relative; height: 260px; width: 100%;">
                <canvas id="grafikHalaqahChart"></canvas>
            </div>
        @endif
    </div>
</div>

{{-- ── TABEL RINGKASAN KELOMPOK HALAQAH ───────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="fw-bold mb-0 h5" style="color:#000000;">
            <i class="bi bi-table me-2" style="color:#0f172a;"></i>Ringkasan Kelompok Halaqah
        </h2>
        <a href="{{ route('admin.halaqah.index') }}"
           class="btn btn-sm fw-semibold rounded-pill px-3"
           style="background:#E8F5F4; color:#117A74; border:none;">
            Kelola Semua Halaqah <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        @if($ringkasanHalaqah->isEmpty())
            <div class="text-center py-5 text-muted px-4">
                <i class="bi bi-collection display-5 d-block mb-2 opacity-25"></i>
                @if(isset($periodeSelected) && $periodeSelected && !$periodeSelected->is_active)
                    <p class="mb-0 small">Belum ada data tahfiz pada periode ini.</p>
                @else
                    <p class="mb-0 small">Belum ada halaqah. <a href="{{ route('admin.halaqah.create') }}" style="color:#117A74;">Tambahkan halaqah</a> untuk melihat ringkasan.</p>
                @endif
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#F0F9F8;">
                    <tr>
                        <th class="px-4 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">Nama Halaqah</th>
                        <th class="px-3 py-3 small fw-semibold text-uppercase" style="color:#000000; letter-spacing:.04em;">Ustadz Pembimbing</th>
                        <th class="px-3 py-3 small fw-semibold text-uppercase text-center" style="color:#000000; letter-spacing:.04em;">Rata-Rata Capaian</th>
                        <th class="px-4 py-3 small fw-semibold text-uppercase text-center" style="color:#000000; letter-spacing:.04em;">Jumlah Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ringkasanHalaqah as $row)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="fw-semibold small" style="color:#000000;">{{ $row['nama_halaqah'] }}</div>
                        </td>
                        <td class="px-3 py-3 text-muted small">{{ $row['ustadz'] }}</td>
                        <td class="px-3 py-3 text-center">
                            @php $pct = $row['capaian']; @endphp
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <div class="progress flex-grow-1" style="height:8px; max-width:90px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width:{{ $pct }}%; background:{{ $pct >= 75 ? '#117A74' : ($pct >= 50 ? '#D97706' : '#DC2626') }};"
                                         aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <span class="fw-bold small" style="min-width:38px; color:#000000;">{{ $pct }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center fw-semibold small" style="color:#000000;">
                            {{ $row['jumlah_siswa'] }}/{{ $row['kapasitas'] ?? 30 }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<style>
    .hover-lift { transition: transform .2s ease, box-shadow .2s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.08) !important; }
</style>

{{-- ── CHART.JS – Capaian per Kelompok Halaqah ──────────────────────── --}}
@if($grafikMingguan->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"
        crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const allData = @json($grafikMingguan);

    /** @type {Chart|null} */
    let chartInstance = null;

    function renderChart(index) {
        const halaqah = allData[index] ?? null;

        const wrapper = document.getElementById('grafik-wrapper');
        const kosong  = document.getElementById('grafik-kosong');

        if (!halaqah || !halaqah.labels || halaqah.labels.length === 0) {
            if (wrapper) { wrapper.style.display = 'none'; }
            if (kosong)  { kosong.style.display = ''; }
            if (chartInstance) { chartInstance.destroy(); chartInstance = null; }
            return;
        }

        if (wrapper) { wrapper.style.display = ''; }
        if (kosong)  { kosong.style.display = 'none'; }

        const ctx = document.getElementById('grafikHalaqahChart');
        if (!ctx) return;

        if (chartInstance) { chartInstance.destroy(); chartInstance = null; }

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: halaqah.labels,
                datasets: [{
                    label: 'Hari Setoran',
                    data: halaqah.data,
                    backgroundColor: '#0f766e',
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 48,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (item) {
                                return ' ' + item.parsed.y + ' dari 7 hari';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        min: 0,
                        max: 7,
                        ticks: {
                            stepSize: 1,
                            callback: function (v) { return v + ' hari'; },
                            font: { size: 11 },
                            color: '#64748B'
                        },
                        title: {
                            display: true,
                            text: 'Hari Setoran',
                            font: { size: 11 },
                            color: '#64748B'
                        },
                        grid: { color: 'rgba(0,0,0,.05)' }
                    },
                    x: {
                        ticks: { font: { size: 11 }, color: '#64748B' },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Render halaqah sesuai pilihan awal <select>
    const selector = document.getElementById('pilihanHalaqah');
    if (selector) {
        renderChart(parseInt(selector.value, 10) || 0);
        selector.addEventListener('change', function () {
            renderChart(parseInt(this.value, 10) || 0);
        });
    }
});
</script>
@endif

@endsection
