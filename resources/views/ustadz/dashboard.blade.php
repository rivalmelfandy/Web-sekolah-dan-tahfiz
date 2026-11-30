@extends('layouts.ustadz', ['title' => 'Rekap Tahfiz Halaqah'])

@section('breadcrumb', 'Rekap Halaqah')

@section('content')

{{-- ── Alert Notifikasi ─────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 py-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span class="small">{{ session('success') }}</span>
        <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible d-flex align-items-center gap-2 py-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
        <span class="small">{{ session('error') }}</span>
        <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ── Badge & Header Halaqah ────────────────────────────────────────── --}}
<div class="mb-4">
    <h2 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #1E293B; font-size: 1.65rem;">
        <i class="bi bi-grid-1x2-fill" style="color:#0f172a; font-size:1.4rem;"></i>Rekap Tahfiz Siswa Binaan
    </h2>
    <p class="text-muted mb-0 small">
        Pembimbing: <strong>{{ $user->nama_lengkap }}</strong>
        @if($halaqah)
            &bull; Target: <span class="badge bg-light text-dark border">{{ $halaqah->target_juz }}</span>
        @endif
    </p>
</div>

{{-- ── 4 KPI Cards (RPLBO Pattern) ──────────────────────────────────── --}}
<div class="row g-3 mb-4">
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
                <div class="display-6 fw-bold" style="color:#1E293B;">{{ $totalSantri }}</div>
                <div class="fw-semibold small mt-1" style="color:#1E293B;">SISWA BINAAN</div>
                <div class="text-muted" style="font-size:.72rem;">Siswa dalam halaqah</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #3B82F6, #2563EB); box-shadow: 0 4px 10px rgba(59,130,246,.25);">
                        <i class="bi bi-journal-check fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-journal-bookmark fs-3" style="color:#3B82F6; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#1E293B;">{{ $totalSetoran }}</div>
                <div class="fw-semibold small mt-1" style="color:#1E293B;">SETORAN TERCATAT</div>
                <div class="text-muted" style="font-size:.72rem;">Total riwayat setoran</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #F97316, #EA580C); box-shadow: 0 4px 10px rgba(249,115,22,.25);">
                        <i class="bi bi-arrow-repeat fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-activity fs-3" style="color:#F97316; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#1E293B;">{{ $totalMurajaah }}</div>
                <div class="fw-semibold small mt-1" style="color:#1E293B;">TOTAL MURAJAAH</div>
                <div class="text-muted" style="font-size:.72rem;">Sesi pengulangan mutqin</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px; background: linear-gradient(135deg, #EC4899, #DB2777); box-shadow: 0 4px 10px rgba(236,72,153,.25);">
                        <i class="bi bi-patch-check-fill fs-5" style="color:#FFFFFF !important;"></i>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-3" style="color:#EC4899; opacity:.18;"></i>
                </div>
                <div class="display-6 fw-bold" style="color:#117A74;">{{ $persentaseKelancaran }}%</div>
                <div class="fw-semibold small mt-1" style="color:#1E293B;">TINGKAT KELANCARAN</div>
                <div class="text-muted" style="font-size:.72rem;">Setoran berstatus Lancar</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Tabel Daftar Siswa & Rekap Capaian ───────────────────────────── --}}
<div class="card border-0 shadow-sm rounded-4" style="overflow:hidden;">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3" style="border-bottom:1px solid #F1F5F9;">
            <h2 class="fw-bold mb-0 h5" style="color:#1E293B;">
                <i class="bi bi-people-fill me-2" style="color:#117A74;"></i>Daftar Siswa &amp; Rekap Capaian
            </h2>
            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-pill fw-semibold" id="badgeJumlahSiswa"
                      style="background:#E6F4F1; color:#117A74; font-size:12px; padding:6px 14px;">
                    {{ $totalSantri }} Siswa Terdaftar
                </span>
                <div class="position-relative">
                    <i class="bi bi-search position-absolute" style="left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:14px;"></i>
                    <input type="text" id="searchSiswaInput" class="form-control form-control-sm"
                           placeholder="Cari NIS atau nama..."
                           style="padding-left:36px; border-radius:10px; border:1px solid #E2E8F0; min-width:220px; font-size:13px; height:38px;">
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelRekapSiswa">
            <thead style="background:#F8FAFC;">
                <tr style="font-size:12px; color:#64748B; text-transform:uppercase; letter-spacing:0.04em;">
                    <th class="ps-4 py-3 fw-semibold" style="width:50px;">No</th>
                    <th class="py-3 fw-semibold" style="width:110px;">NIS</th>
                    <th class="py-3 fw-semibold">Nama Siswa</th>
                    <th class="py-3 fw-semibold" style="width:240px;">Persentase Kelancaran</th>
                    <th class="py-3 fw-semibold" style="width:190px;">Setoran Terakhir</th>
                    <th class="py-3 pe-4 fw-semibold text-center" style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapSantri as $idx => $s)
                    <tr class="baris-siswa">
                        <td class="ps-4 text-muted small">{{ $idx + 1 }}</td>
                        <td class="small fw-semibold text-secondary nis-cell">{{ $s->nip_nis }}</td>
                        <td>
                            <div class="fw-bold text-dark nama-cell" style="font-size:14px;">{{ $s->nama_lengkap }}</div>
                            <div class="text-muted small" style="font-size:11.5px;">{{ $s->total_setoran }} setoran &bull; {{ $s->total_murajaah }} murajaah</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:7px; border-radius:99px; background:#F1F5F9;">
                                    <div class="progress-bar" role="progressbar"
                                         style="width: {{ $s->capaian }}%; background-color:#117A74;"
                                         aria-valuenow="{{ $s->capaian }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <span class="fw-semibold small" style="width:36px; text-align:right; font-size:12px; color:#1E293B;">{{ $s->capaian }}%</span>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $s->tanggal_terakhir }}</div>
                            <div class="text-muted text-truncate" style="font-size:11.5px; max-width:180px;">{{ $s->surah_terakhir }}</div>
                        </td>
                        <td class="pe-4 text-center">
                            <button type="button" class="btn btn-sm text-white px-3 rounded-pill fw-semibold"
                                    style="background:#117A74; font-size:12px;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalRiwayat{{ $s->id }}">
                                <i class="bi bi-clock-history me-1"></i>Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted small">
                            <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada santri yang terdaftar dalam halaqah ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

{{-- ── Modal Riwayat per Siswa ─────────────────────────────────────── --}}
@foreach($rekapSantri as $s)
    <div class="modal fade" id="modalRiwayat{{ $s->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header text-white rounded-top-4" style="background:#117A74;">
                    <div>
                        <h6 class="modal-title fw-bold mb-0">Riwayat Tahfiz: {{ $s->nama_lengkap }}</h6>
                        <small class="opacity-75">NIS: {{ $s->nip_nis }}</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    {{-- 5 Setoran Terakhir --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 text-dark" style="font-size:13.5px;">
                                <i class="bi bi-journal-check text-success me-1"></i>5 Setoran Hafalan Terbaru
                            </h6>
                            <a href="{{ route('ustadz.hafalan.index', ['siswa_id' => $s->id]) }}"
                               class="text-decoration-none small fw-semibold" style="color:#117A74; font-size:12px;">
                                + Input Setoran Baru
                            </a>
                        </div>
                        @if($s->riwayat_setoran->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size:12.5px;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Surah &amp; Ayat</th>
                                            <th>Kualitas</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($s->riwayat_setoran as $rSetor)
                                            <tr>
                                                <td class="text-nowrap">{{ $rSetor->tanggal_setor?->translatedFormat('d M Y') }}</td>
                                                <td class="fw-semibold">{{ $rSetor->surah }} (Ayat {{ $rSetor->ayat_awal }}–{{ $rSetor->ayat_akhir }})</td>
                                                <td>
                                                    @if($rSetor->kualitas?->value === 'Lancar')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Lancar</span>
                                                    @elseif($rSetor->kualitas?->value === 'Kurang Lancar')
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Kurang Lancar</span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Tidak Lancar</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted">{{ $rSetor->catatan ?: '–' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-light border text-center small text-muted py-3 mb-0">
                                Belum ada riwayat setoran hafalan.
                            </div>
                        @endif
                    </div>

                    {{-- 5 Murajaah Terakhir --}}
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 text-dark" style="font-size:13.5px;">
                                <i class="bi bi-arrow-repeat text-primary me-1"></i>5 Murajaah Terbaru
                            </h6>
                            <a href="{{ route('ustadz.murajaah.index', ['siswa_id' => $s->id]) }}"
                               class="text-decoration-none small fw-semibold" style="color:#117A74; font-size:12px;">
                                + Evaluasi Murajaah
                            </a>
                        </div>
                        @if($s->riwayat_murajaah->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0" style="font-size:12.5px;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Surah &amp; Rentang</th>
                                            <th>Status Mutqin</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($s->riwayat_murajaah as $rMur)
                                            <tr>
                                                <td class="text-nowrap">{{ $rMur->tanggal_murajaah?->translatedFormat('d M Y') }}</td>
                                                <td class="fw-semibold">{{ $rMur->setoran?->surah ?? '–' }} ({{ $rMur->ayat_range ?? '–' }})</td>
                                                <td>
                                                    @php $nm = $rMur->nilai_murajaah ?? 0; @endphp
                                                    @if($nm >= 80)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $nm }} (AB+)</span>
                                                    @elseif($nm >= 60)
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">{{ $nm }} (B/BC)</span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $nm }} (C/D/E)</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted">{{ $rMur->catatan ?: '–' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-light border text-center small text-muted py-3 mb-0">
                                Belum ada riwayat murajaah.
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
<script>
// Filter pencarian santri real-time di tabel rekap
document.getElementById('searchSiswaInput')?.addEventListener('input', function() {
    const keyword = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#tabelRekapSiswa tbody tr.baris-siswa');
    let visibleCount = 0;

    rows.forEach(row => {
        const nis = row.querySelector('.nis-cell')?.textContent.toLowerCase() || '';
        const nama = row.querySelector('.nama-cell')?.textContent.toLowerCase() || '';
        if (nis.includes(keyword) || nama.includes(keyword)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const badge = document.getElementById('badgeJumlahSiswa');
    if (badge) {
        badge.textContent = visibleCount + ' Siswa Ditampilkan';
    }
});

// Safeguard pemicu modal detail riwayat santri
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-target^="#modalRiwayat"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-bs-target');
            const modalEl = document.querySelector(targetId);
            if (modalEl && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });
});
</script>
@endsection
