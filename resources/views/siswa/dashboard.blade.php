@extends('layouts.siswa', ['title' => 'Progres Hafalan'])

@section('breadcrumb', 'Progres Hafalan')

@section('content')

    {{-- ── HERO BANNER ─────────────────────────────────────────────────── --}}
    <div class="rounded-4 p-4 p-md-5 text-white shadow-sm mb-4"
        style="background: linear-gradient(135deg, #0D6B65 0%, #117A74 60%, #138C85 100%);">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1 class="fw-bold mb-1 h3">Assalamu'alaikum, {{ $user->nama_lengkap }}!</h1>
                <p class="mb-0 opacity-75 small">
                    @if($namaHalaqah)
                        Halaqah {{ $namaHalaqah }}
                        @if($namaUstadzTarget)
                            &bull; Pembimbing: {{ $namaUstadzTarget }}
                        @endif
                    @else
                        Pantau progres hafalan dan aktivitas tahfiz Anda di SMA IT Al-Fadhilah Pekanbaru.
                    @endif
                </p>
            </div>
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill small fw-semibold">
                <i class="bi bi-person-badge me-1"></i>NIS: {{ $user->nip_nis }}
            </span>
        </div>
    </div>

    {{-- ── 4 KARTU KPI ──────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">

        {{-- Total Setoran --}}
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 kpi-siswa-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:linear-gradient(135deg,#10B981,#0D9488);box-shadow:0 4px 10px rgba(16,185,129,.25);">
                            <i class="bi bi-journal-check fs-5 text-white"></i>
                        </div>
                        <i class="bi bi-book fs-3" style="color:#10B981;opacity:.18;"></i>
                    </div>
                    <div class="display-6 fw-bold text-dark">{{ $totalSetoran }}</div>
                    <div class="fw-semibold small mt-1 text-dark">TOTAL SETORAN</div>
                    <div class="text-muted" style="font-size:.72rem;">
                        {{ $totalSetoran > 0 ? 'Catatan setoran hafalan' : 'Belum ada data setoran' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Setoran Lancar --}}
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 kpi-siswa-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:linear-gradient(135deg,#3B82F6,#2563EB);box-shadow:0 4px 10px rgba(59,130,246,.25);">
                            <i class="bi bi-patch-check-fill fs-5 text-white"></i>
                        </div>
                        <i class="bi bi-graph-up fs-3" style="color:#3B82F6;opacity:.18;"></i>
                    </div>
                    <div class="display-6 fw-bold text-dark">{{ $setoranLancar }}</div>
                    <div class="fw-semibold small mt-1 text-dark">NILAI BAIK (≥80)</div>
                    <div class="text-muted" style="font-size:.72rem;">
                        @if($totalSetoran > 0)
                            {{ $setoranLancar }} dari {{ $totalSetoran }} setoran
                        @else
                            Belum ada data setoran
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Murajaah --}}
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 kpi-siswa-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:linear-gradient(135deg,#F97316,#EA580C);box-shadow:0 4px 10px rgba(249,115,22,.25);">
                            <i class="bi bi-arrow-repeat fs-5 text-white"></i>
                        </div>
                        <i class="bi bi-clock-history fs-3" style="color:#F97316;opacity:.18;"></i>
                    </div>
                    <div class="display-6 fw-bold text-dark">{{ $totalMurajaah }}</div>
                    <div class="fw-semibold small mt-1 text-dark">TOTAL MURAJAAH</div>
                    <div class="text-muted" style="font-size:.72rem;">
                        {{ $totalMurajaah > 0 ? 'Sesi pengulangan hafalan' : 'Belum ada data murajaah' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Target --}}
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 kpi-siswa-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:linear-gradient(135deg,#14B8A6,#0D9488);box-shadow:0 4px 10px rgba(20,184,166,.25);">
                            <i class="bi bi-bullseye fs-5 text-white"></i>
                        </div>
                        <i class="bi bi-flag fs-3" style="color:#14B8A6;opacity:.18;"></i>
                    </div>
                    <div class="fw-bold text-dark {{ $targetAktifRaw ? 'h4 mb-1' : 'display-6' }}"
                        style="line-height:1.25;">
                        {{ $targetAktifRaw ? 'Aktif' : '–' }}
                    </div>
                    <div class="fw-semibold small mt-1 text-dark">TARGET HAFALAN</div>
                    <div class="text-muted text-truncate" style="font-size:.72rem;"
                        title="{{ $targetAktifRaw ? $targetAktifRaw->surah_awal . ' – ' . $targetAktifRaw->surah_akhir : 'Belum ada target aktif' }}">
                        {{ $targetAktifRaw
                            ? $targetAktifRaw->surah_awal . ' – ' . $targetAktifRaw->surah_akhir
                            : 'Belum ada target aktif' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── PANEL PROGRES HAFALAN ────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="fw-bold mb-0 h5 text-dark">
                        <i class="bi bi-graph-up-arrow me-2" style="color:#0f172a;"></i>Ringkasan Progres Hafalan
                    </h2>
                    <p class="text-muted small mb-0 mt-1">Capaian berdasarkan rata-rata nilai hafalan yang dicatat Ustadz.</p>
                </div>
                @if($totalSetoran > 0)
                    @php
                        $pctLancar = $totalSetoran > 0
                            ? round($setoranLancar / $totalSetoran * 100)
                            : 0;
                    @endphp
                    <span class="badge px-3 py-2 rounded-pill fw-semibold"
                        style="background:#D1FAE5; color:#065F46; font-size:.8rem;">
                        {{ $pctLancar }}% Nilai Baik (≥80)
                    </span>
                @endif
            </div>

            <div class="row g-4">
                {{-- Bar distribusi kualitas + hafalan terakhir --}}
                <div class="col-12 col-md-7">

                    @if($totalSetoran > 0)
                        @php
                            $pctLancar  = round($setoranLancar / $totalSetoran * 100);
                            $setoranBaik    = $setoranLancar; // nilai >= 80
                            $setoranSedang  = \App\Models\SetoranHafalan::where('siswa_id', $user->id)
                                ->whereBetween('nilai_hafalan', [60, 79])->count();
                            $setoranKurang  = \App\Models\SetoranHafalan::where('siswa_id', $user->id)
                                ->where('nilai_hafalan', '<', 60)->count();
                            $pctSedang  = round($setoranSedang / $totalSetoran * 100);
                            $pctKurang  = round($setoranKurang / $totalSetoran * 100);
                        @endphp

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-semibold text-dark">Baik (≥80)</span>
                                <span class="small text-muted">{{ $setoranBaik }} setoran ({{ $pctLancar }}%)</span>
                            </div>
                            <div class="progress rounded-pill mb-3" style="height:12px; background:#E2E8F0;">
                                <div class="progress-bar rounded-pill" style="width:{{ $pctLancar }}%; background:#10B981;"></div>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-semibold text-dark">Sedang (60–79)</span>
                                <span class="small text-muted">{{ $setoranSedang }} setoran ({{ $pctSedang }}%)</span>
                            </div>
                            <div class="progress rounded-pill mb-3" style="height:12px; background:#E2E8F0;">
                                <div class="progress-bar rounded-pill" style="width:{{ $pctSedang }}%; background:#F59E0B;"></div>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-semibold text-dark">Perlu Perbaikan (&lt;60)</span>
                                <span class="small text-muted">{{ $setoranKurang }} setoran ({{ $pctKurang }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height:12px; background:#E2E8F0;">
                                <div class="progress-bar rounded-pill" style="width:{{ $pctKurang }}%; background:#EF4444;"></div>
                            </div>
                        </div>
                    @else
                        <div class="p-3 rounded-3 text-center text-muted" style="background:#F8FAFC; border:1px dashed #CBD5E1;">
                            <i class="bi bi-journal-x d-block mb-1 opacity-25 fs-4"></i>
                            <span class="small">Belum ada data setoran hafalan.</span>
                        </div>
                    @endif

                    {{-- Hafalan terakhir --}}
                    @if($setoranTerakhir)
                        @php
                            $indeksTerakhir = $setoranTerakhir->indeks;
                            $indeksLabel = $indeksTerakhir->value;
                            $indeksBg = match($indeksTerakhir->value) {
                                'A', 'AB' => '#D1FAE5',
                                'B', 'BC' => '#DBEAFE',
                                'C'       => '#FEF9C3',
                                default   => '#FEE2E2',
                            };
                            $indeksColor = match($indeksTerakhir->value) {
                                'A', 'AB' => '#065F46',
                                'B', 'BC' => '#1D4ED8',
                                'C'       => '#92400E',
                                default   => '#991B1B',
                            };
                        @endphp
                        <div class="mt-4 p-3 rounded-3" style="background:#F0FDF4; border:1px solid #A7F3D0;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-bookmark-check-fill" style="color:#059669;"></i>
                                <span class="fw-semibold small text-dark">Hafalan Terakhir</span>
                                <span class="ms-auto text-muted" style="font-size:.72rem;">
                                    {{ $setoranTerakhir->tanggal_setor->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div class="fw-bold text-dark">{{ $setoranTerakhir->surah }}</div>
                            <div class="d-flex flex-wrap gap-3 mt-2 small">
                                <span class="text-muted">
                                    Ayat <strong class="text-dark">{{ $setoranTerakhir->ayat_awal }}–{{ $setoranTerakhir->ayat_akhir }}</strong>
                                </span>
                                <span class="text-muted">
                                    Nilai <strong class="text-dark">{{ $setoranTerakhir->nilai }}</strong>
                                    <span class="badge fw-semibold ms-1 px-2 py-1 rounded-pill"
                                        style="background:{{ $indeksBg }}; color:{{ $indeksColor }}; font-size:.7rem;">
                                        {{ $indeksLabel }}
                                    </span>
                                </span>
                                <span class="text-muted">
                                    Ustadz <strong class="text-dark">{{ $setoranTerakhir->nama_ustadz }}</strong>
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Panel evaluasi target --}}
                <div class="col-12 col-md-5">
                    @if($targetAktifRaw)
                        <div class="h-100 p-3 rounded-3"
                            style="background:linear-gradient(135deg,#FFFBEB,#FEF9C3); border:1px solid #FDE68A;">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                    style="width:34px;height:34px;background:linear-gradient(135deg,#F59E0B,#D97706);">
                                    <i class="bi bi-bullseye text-white" style="font-size:.9rem;"></i>
                                </div>
                                <span class="fw-bold small text-dark">Evaluasi Target Aktif</span>
                                <span class="badge ms-auto px-2 py-1 rounded-pill"
                                    style="background:#D1FAE5; color:#065F46; font-size:.68rem;">Aktif</span>
                            </div>

                            <div class="p-2 rounded-2 mb-3" style="background:rgba(255,255,255,.65);">
                                <div class="text-muted" style="font-size:.7rem;">Rentang Surah Target</div>
                                <div class="fw-bold text-dark mt-1" style="font-size:.9rem;">
                                    {{ $targetAktifRaw->surah_awal }} &ndash; {{ $targetAktifRaw->surah_akhir }}
                                </div>
                            </div>

                            <div class="d-flex flex-column gap-2" style="font-size:.78rem;">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Mulai</span>
                                    <span class="fw-semibold text-dark">
                                        {{ \Carbon\Carbon::parse($targetAktifRaw->tanggal_mulai)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Berakhir</span>
                                    <span class="fw-semibold text-dark">
                                        {{ \Carbon\Carbon::parse($targetAktifRaw->tanggal_akhir)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Pembimbing</span>
                                    <span class="fw-semibold text-dark">{{ $namaUstadzTarget ?? '–' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-1 mt-1"
                                    style="border-top:1px dashed #FDE68A;">
                                    <span class="text-muted">Sisa Waktu</span>
                                    @if($hariSisaTarget !== null)
                                        @if($hariSisaTarget < 0)
                                            <span class="fw-bold" style="color:#DC2626;">Telah berakhir</span>
                                        @elseif($hariSisaTarget === 0)
                                            <span class="fw-bold" style="color:#D97706;">Hari ini</span>
                                        @elseif($hariSisaTarget <= 7)
                                            <span class="fw-bold" style="color:#D97706;">{{ $hariSisaTarget }} hari lagi</span>
                                        @else
                                            <span class="fw-bold" style="color:#065F46;">{{ $hariSisaTarget }} hari lagi</span>
                                        @endif
                                    @else
                                        <span class="text-muted">–</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center p-4 rounded-3"
                            style="background:#F8FAFC; border:1px dashed #CBD5E1; min-height:160px;">
                            <i class="bi bi-flag display-6 mb-2 opacity-25"></i>
                            <p class="fw-semibold text-dark small mb-1">Belum ada target aktif</p>
                            <p class="text-muted mb-0" style="font-size:.78rem;">
                                Target hafalan akan ditetapkan oleh Ustadz pembimbing.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── DAFTAR SURAH LENGKAP & FILTER JUZ ────────────────────────────── --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">

            {{-- Header & Bar Kontrol Atas --}}
            <div class="p-4 border-bottom" style="background: #FFFFFF;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="fw-bold mb-0 h5 text-dark">
                            <i class="bi bi-book-half me-2" style="color:#117A74;"></i>Daftar Surah &amp; Progres Hafalan
                        </h2>
                        <p class="text-muted small mb-0 mt-1">
                            Pantau status setoran hafalan Anda per surah dan per Juz secara real-time.
                        </p>
                    </div>

                    {{-- Dropdown Filter Juz --}}
                    <div class="d-flex align-items-center gap-2">
                        <label for="filterJuzSurah" class="small text-muted fw-semibold mb-0 text-nowrap">
                            <i class="bi bi-funnel me-1"></i>Pilih Juz:
                        </label>
                        <select id="filterJuzSurah" class="form-select form-select-sm fw-semibold rounded-3"
                            style="min-width: 175px; border-color: #CBD5E1; color: #0F172A; cursor: pointer;">
                            <option value="all">Semua Juz (45 Entri)</option>
                            <option value="1">Juz 1 (2 Surah)</option>
                            <option value="2">Juz 2 (1 Surah)</option>
                            <option value="3">Juz 3 (2 Surah)</option>
                            <option value="4">Juz 4 (2 Surah)</option>
                            <option value="5">Juz 5 (1 Surah)</option>
                            <option value="30" selected>Juz 30 (37 Surah)</option>
                        </select>
                    </div>
                </div>

                {{-- Filter Status (Tab Pill dengan badge angka) + Pencarian --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2" id="statusFilterTabs" role="tablist">
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold surah-tab-btn active"
                            data-status="all">
                            Semua Surah
                            <span class="badge rounded-pill ms-1 surah-tab-badge" id="badgeCountAll">0</span>
                        </button>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold surah-tab-btn"
                            data-status="selesai">
                            Selesai
                            <span class="badge rounded-pill ms-1 surah-tab-badge" id="badgeCountSelesai">0</span>
                        </button>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold surah-tab-btn"
                            data-status="berjalan">
                            Sedang Berjalan
                            <span class="badge rounded-pill ms-1 surah-tab-badge" id="badgeCountBerjalan">0</span>
                        </button>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-2 fw-semibold surah-tab-btn"
                            data-status="belum">
                            Belum Setoran
                            <span class="badge rounded-pill ms-1 surah-tab-badge" id="badgeCountBelum">0</span>
                        </button>
                    </div>

                    <div class="position-relative" style="min-width: 260px; flex: 1 1 260px; max-width: 360px;">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted"
                            style="left: 14px; font-size: .85rem;"></i>
                        <input type="text" id="searchSurahInput"
                            class="form-control form-control-sm rounded-pill ps-5 pe-3 py-2"
                            placeholder="Cari surah berdasarkan nama surah..."
                            style="border-color: #CBD5E1; background: #F8FAFC;">
                    </div>
                </div>
            </div>

            {{-- Tabel Daftar Surah --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 tbl-siswa" id="tabelTrackingSurah">
                    <thead style="background: #F8FAFC;">
                        <tr>
                            <th class="px-4 py-3 text-muted small fw-bold text-uppercase" style="width: 68px;">No</th>
                            <th class="px-3 py-3 text-muted small fw-bold text-uppercase">Nama Surah</th>
                            <th class="px-3 py-3 text-muted small fw-bold text-uppercase text-center" style="width: 190px;">Status</th>
                            <th class="px-4 py-3 text-muted small fw-bold text-uppercase" style="width: 240px;">Ustadz yang Mengesahkan</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyTrackingSurah">
                        {{-- Diisi secara dinamis oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- State Kosong saat pencarian/filter tidak menemukan hasil --}}
            <div id="emptyTrackingSurah" class="text-center py-5 px-4 text-muted d-none">
                <i class="bi bi-search display-6 d-block mb-2 opacity-25"></i>
                <p class="fw-semibold text-dark small mb-1">Tidak ada surah yang sesuai</p>
                <p class="mb-0 small">Coba ubah filter status, pilihan Juz, atau kata kunci pencarian Anda.</p>
            </div>

        </div>
    </div>

@endsection

@section('styles')
<style>
    .surah-tab-btn {
        background: #F1F5F9;
        color: #475569;
        border: 1px solid #E2E8F0;
        font-size: .8rem;
        transition: all .18s ease;
    }
    .surah-tab-btn:hover {
        background: #E8F5F4;
        color: #117A74;
        border-color: #99F6E4;
    }
    .surah-tab-btn .surah-tab-badge {
        background: #E2E8F0;
        color: #334155;
        font-size: .72rem;
    }
    .surah-tab-btn.active {
        background: linear-gradient(135deg, #117A74 0%, #0D6B65 100%);
        color: #FFFFFF;
        border-color: #0D6B65;
        box-shadow: 0 3px 10px rgba(17, 122, 116, .22);
    }
    .surah-tab-btn.active .surah-tab-badge {
        background: rgba(255, 255, 255, .22);
        color: #FFFFFF;
    }
    #tabelTrackingSurah tbody tr {
        transition: background-color .15s ease;
    }
    #tabelTrackingSurah tbody tr:hover {
        background-color: #F0FDF9;
    }
</style>
@endsection

@section('scripts')
<script>
(function () {
    const SURAH_BY_JUZ = @json($surahTrackingPerJuz);
    const JUZ_ORDER = ['1', '2', '3', '4', '5', '30'];

    const selectJuz = document.getElementById('filterJuzSurah');
    const searchInput = document.getElementById('searchSurahInput');
    const tabButtons = document.querySelectorAll('#statusFilterTabs .surah-tab-btn');
    const tbody = document.getElementById('tbodyTrackingSurah');
    const emptyBox = document.getElementById('emptyTrackingSurah');

    const badgeAll = document.getElementById('badgeCountAll');
    const badgeSelesai = document.getElementById('badgeCountSelesai');
    const badgeBerjalan = document.getElementById('badgeCountBerjalan');
    const badgeBelum = document.getElementById('badgeCountBelum');

    let activeStatus = 'all';

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function normSearch(str) {
        return String(str ?? '').toLowerCase().replace(/[^a-z0-9\u0600-\u06FF]/g, '');
    }

    function getSurahListForJuz(juzVal) {
        if (juzVal === 'all') {
            return JUZ_ORDER.flatMap(k => SURAH_BY_JUZ[k] || []);
        }
        return SURAH_BY_JUZ[juzVal] || [];
    }

    function updateStatusBadges(items) {
        let selesai = 0;
        let berjalan = 0;
        let belum = 0;

        items.forEach(item => {
            if (item.status === 'selesai') selesai++;
            else if (item.status === 'berjalan') berjalan++;
            else belum++;
        });

        if (badgeAll) badgeAll.textContent = items.length;
        if (badgeSelesai) badgeSelesai.textContent = selesai;
        if (badgeBerjalan) badgeBerjalan.textContent = berjalan;
        if (badgeBelum) badgeBelum.textContent = belum;
    }

    function renderStatusBadge(status) {
        if (status === 'selesai') {
            return `<span class="badge rounded-pill fw-semibold px-3 py-2" style="background:#D1FAE5; color:#065F46; font-size:.75rem;">
                        <i class="bi bi-check-circle-fill me-1"></i>Selesai
                    </span>`;
        }
        if (status === 'berjalan') {
            return `<span class="badge rounded-pill fw-semibold px-3 py-2" style="background:#FEF3C7; color:#B45309; font-size:.75rem;">
                        <i class="bi bi-clock-history me-1"></i>Sedang Berjalan
                    </span>`;
        }
        return `<span class="badge rounded-pill fw-semibold px-3 py-2" style="background:#F1F5F9; color:#64748B; font-size:.75rem;">
                    <i class="bi bi-dash-circle me-1"></i>Belum Setoran
                </span>`;
    }

    function renderTable() {
        const juzVal = selectJuz ? selectJuz.value : '30';
        const queryRaw = (searchInput ? searchInput.value : '').trim();
        const queryLower = queryRaw.toLowerCase();
        const queryNorm = normSearch(queryRaw);

        const juzItems = getSurahListForJuz(juzVal);
        updateStatusBadges(juzItems);

        const filtered = juzItems.filter(item => {
            if (activeStatus !== 'all' && item.status !== activeStatus) {
                return false;
            }
            if (queryRaw !== '') {
                const namaMatch = item.nama.toLowerCase().includes(queryLower)
                    || normSearch(item.nama).includes(queryNorm);
                const arabMatch = (item.arab || '').includes(queryRaw);
                return namaMatch || arabMatch;
            }
            return true;
        });

        if (filtered.length === 0) {
            tbody.innerHTML = '';
            emptyBox.classList.remove('d-none');
            return;
        }

        emptyBox.classList.add('d-none');

        const showJuzBadge = juzVal === 'all';
        tbody.innerHTML = filtered.map((item, idx) => {
            const detailAyat = item.status === 'belum'
                ? `<span class="text-muted" style="font-size:.76rem;">Target: ${escHtml(item.target_ayat_label)}</span>`
                : `<span class="fw-medium" style="font-size:.76rem; color:${item.status === 'selesai' ? '#059669' : '#B45309'};">
                       ${escHtml(item.keterangan_ayat)}
                   </span>`;

            const juzPill = showJuzBadge
                ? `<span class="badge rounded-pill ms-2 fw-semibold" style="background:#E8F5F4; color:#117A74; font-size:.68rem;">Juz ${escHtml(item.juz)}</span>`
                : '';

            const ustadzCell = item.status === 'belum'
                ? '<span class="text-muted">-</span>'
                : `<span class="fw-medium text-dark">${escHtml(item.ustadz)}</span>`;

            return `
                <tr>
                    <td class="px-4 py-3 text-muted small fw-semibold">${idx + 1}.</td>
                    <td class="px-3 py-3">
                        <div class="d-flex align-items-center flex-wrap gap-1">
                            <span class="fw-bold text-dark">${escHtml(item.nama)} - ${escHtml(item.arab)}</span>
                            ${juzPill}
                        </div>
                        <div class="mt-1">${detailAyat}</div>
                    </td>
                    <td class="px-3 py-3 text-center">${renderStatusBadge(item.status)}</td>
                    <td class="px-4 py-3 small">${ustadzCell}</td>
                </tr>
            `;
        }).join('');
    }

    if (selectJuz) {
        selectJuz.addEventListener('change', renderTable);
    }

    if (searchInput) {
        searchInput.addEventListener('input', renderTable);
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeStatus = this.getAttribute('data-status') || 'all';
            renderTable();
        });
    });

    renderTable();
})();
</script>
@endsection
