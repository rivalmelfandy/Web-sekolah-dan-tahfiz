@extends('layouts.siswa', ['title' => 'Riwayat Hafalan'])

@section('breadcrumb', 'Riwayat Hafalan')

@section('content')

    {{-- ── HEADER ──────────────────────────────────────────────────────── --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1 h4 text-dark">
            <i class="bi bi-journal-bookmark-fill me-2" style="color:#0f172a;"></i>Riwayat Hafalan
        </h2>
        <p class="text-muted mb-0 small">Seluruh catatan setoran hafalan dan sesi murajaah Anda.</p>
    </div>

    {{-- ── 2 KARTU STATISTIK RINGKAS ──────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:42px;height:42px;background:linear-gradient(135deg,#10B981,#0D9488);">
                            <i class="bi bi-journal-check text-white fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $totalSetoran }}</div>
                            <div class="text-muted small mt-1">Total Setoran</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:42px;height:42px;background:linear-gradient(135deg,#F97316,#EA580C);">
                            <i class="bi bi-arrow-repeat text-white fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $totalMurajaah }}</div>
                            <div class="text-muted small mt-1">Total Murajaah</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── FILTER ──────────────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('siswa.riwayat') }}" class="row g-3 align-items-end">
                <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                    <label for="filterBulan" class="form-label small fw-semibold text-dark mb-1">
                        <i class="bi bi-calendar-month me-1" style="color:#117A74;"></i>Bulan
                    </label>
                    <select id="filterBulan" name="bulan" class="form-select form-select-sm"
                        style="border-color:#E2E8F0; border-radius:8px;" onchange="this.form.submit()">
                        <option value="all" {{ $bulanTerpilih === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                        <option value="1" {{ $bulanTerpilih === '1' ? 'selected' : '' }}>Januari</option>
                        <option value="2" {{ $bulanTerpilih === '2' ? 'selected' : '' }}>Februari</option>
                        <option value="3" {{ $bulanTerpilih === '3' ? 'selected' : '' }}>Maret</option>
                        <option value="4" {{ $bulanTerpilih === '4' ? 'selected' : '' }}>April</option>
                        <option value="5" {{ $bulanTerpilih === '5' ? 'selected' : '' }}>Mei</option>
                        <option value="6" {{ $bulanTerpilih === '6' ? 'selected' : '' }}>Juni</option>
                        <option value="7" {{ $bulanTerpilih === '7' ? 'selected' : '' }}>Juli</option>
                        <option value="8" {{ $bulanTerpilih === '8' ? 'selected' : '' }}>Agustus</option>
                        <option value="9" {{ $bulanTerpilih === '9' ? 'selected' : '' }}>September</option>
                        <option value="10" {{ $bulanTerpilih === '10' ? 'selected' : '' }}>Oktober</option>
                        <option value="11" {{ $bulanTerpilih === '11' ? 'selected' : '' }}>November</option>
                        <option value="12" {{ $bulanTerpilih === '12' ? 'selected' : '' }}>Desember</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                    <label for="filterTahun" class="form-label small fw-semibold text-dark mb-1">
                        <i class="bi bi-calendar3 me-1" style="color:#117A74;"></i>Tahun
                    </label>
                    <select id="filterTahun" name="tahun" class="form-select form-select-sm"
                        style="border-color:#E2E8F0; border-radius:8px;" onchange="this.form.submit()">
                        @foreach($daftarTahun as $tahun)
                            <option value="{{ $tahun }}" {{ $tahunTerpilih == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                    <label for="filterKategori" class="form-label small fw-semibold text-dark mb-1">
                        <i class="bi bi-funnel me-1" style="color:#117A74;"></i>Kategori
                    </label>
                    <select id="filterKategori" name="kategori" class="form-select form-select-sm"
                        style="border-color:#E2E8F0; border-radius:8px;" onchange="this.form.submit()">
                        <option value="semua" {{ $filterKategori === 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="Hafalan" {{ $filterKategori === 'Hafalan' ? 'selected' : '' }}>Hafalan</option>
                        <option value="Murajaah" {{ $filterKategori === 'Murajaah' ? 'selected' : '' }}>Murajaah</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2 col-xl-2">
                    <label for="filterSurah" class="form-label small fw-semibold text-dark mb-1">
                        <i class="bi bi-search me-1" style="color:#117A74;"></i>Cari Surah
                    </label>
                    <input id="filterSurah" type="text" name="surah" class="form-control form-control-sm"
                        placeholder="Al-Baqarah" value="{{ $filterSurah }}"
                        style="border-color:#E2E8F0; border-radius:8px;">
                </div>
                <div class="col-12 col-md-2 col-xl-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm fw-semibold px-3 flex-grow-1"
                        style="background:#117A74; color:#fff; border:none; border-radius:8px;">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    @if($filterKategori !== 'semua' || $filterSurah !== '')
                        <a href="{{ route('siswa.riwayat', ['bulan' => $bulanTerpilih, 'tahun' => $tahunTerpilih]) }}"
                            class="btn btn-sm fw-semibold px-3"
                            style="background:#F1F5F9; color:#374151; border:none; border-radius:8px;">
                            <i class="bi bi-x me-1"></i>Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ── LAYOUT PENUH: TABEL AKTIVITAS ──────────────────────────────── --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="card-body p-0">
                    {{-- Header --}}
                    <div class="p-4 pb-3 d-flex align-items-center justify-content-between flex-wrap gap-2 border-bottom">
                        <div>
                            <h3 class="fw-bold mb-0 h5 text-dark">Daftar Aktivitas Hafalan</h3>
                            <p class="text-muted small mb-0 mt-1">
                                {{ $labelFilter }}
                                @if($filterKategori !== 'semua' || $filterSurah !== '')
                                    &middot; {{ $aktivitas->count() }} hasil
                                    @if($filterKategori !== 'semua') &middot; Kategori:
                                    <strong>{{ $filterKategori }}</strong>@endif
                                    @if($filterSurah !== '') &middot; Surah: <strong>"{{ $filterSurah }}"</strong>@endif
                                @else
                                    &middot; {{ $aktivitas->count() }} total catatan
                                @endif
                            </p>
                        </div>
                        @if($aktivitas->isNotEmpty())
                            <span class="badge rounded-pill fw-semibold px-3 py-2"
                                style="background:#E8F5F4; color:#117A74; font-size:.75rem;">
                                <i class="bi bi-list-check me-1"></i>{{ $aktivitas->count() }} Catatan
                            </span>
                        @endif
                    </div>

                    @if($aktivitas->isEmpty())
                        <div class="text-center py-5 px-4">
                            @if($filterKategori !== 'semua' || $filterSurah !== '')
                                <i class="bi bi-search display-5 d-block mb-3 opacity-25"></i>
                                <p class="fw-semibold text-dark mb-1">Tidak ada hasil yang cocok</p>
                                <p class="text-muted small mb-3">
                                    Coba ubah filter atau
                                    <a href="{{ route('siswa.riwayat', ['bulan' => $bulanTerpilih, 'tahun' => $tahunTerpilih]) }}" style="color:#117A74;">tampilkan semua</a>.
                                </p>
                            @else
                                <i class="bi bi-journal-x display-5 d-block mb-3 opacity-25"></i>
                                <p class="fw-semibold text-dark mb-1">Belum ada riwayat hafalan</p>
                                <p class="text-muted small mb-0">
                                    Catatan setoran dan murajaah Anda akan tampil di sini setelah
                                    diinput oleh Ustadz pembimbing.
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 tbl-siswa">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-uppercase">No</th>
                                        <th class="px-3 py-3 text-uppercase">Tanggal</th>
                                        <th class="px-3 py-3 text-uppercase">Kategori</th>
                                        <th class="px-3 py-3 text-uppercase">Surah</th>
                                        <th class="px-3 py-3 text-uppercase">Ayat</th>
                                        <th class="px-3 py-3 text-uppercase text-center">Nilai</th>
                                        <th class="px-3 py-3 text-uppercase">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($aktivitas as $i => $item)
                                        @php
                                            $indeks = $item['kualitas_terkini'] ?? null;
                                            $kVal = $indeks?->value ?? '–';
                                            $kBg = match ($kVal) {
                                                'A', 'AB' => ['bg' => '#D1FAE5', 'color' => '#065F46'],
                                                'B', 'BC' => ['bg' => '#DBEAFE', 'color' => '#1D4ED8'],
                                                'C' => ['bg' => '#FEF9C3', 'color' => '#92400E'],
                                                'D', 'E' => ['bg' => '#FEE2E2', 'color' => '#991B1B'],
                                                default => ['bg' => '#F3F4F6', 'color' => '#374151'],
                                            };
                                            $namaSurah = preg_replace('/\s*\([^)]+\)\s*$/', '', (string) ($item['nama_surah'] ?? '–'));
                                        @endphp
                                        <tr>
                                            <td class="px-4 py-3 text-muted small">{{ $i + 1 }}</td>

                                            <td class="px-3 py-3 text-nowrap">
                                                <div class="small fw-semibold text-dark">
                                                    {{ $item['tanggal']->translatedFormat('d M Y') }}
                                                </div>
                                                <div class="text-muted" style="font-size:.72rem;">
                                                    {{ $item['tanggal']->translatedFormat('l') }}
                                                </div>
                                            </td>

                                            <td class="px-3 py-3">
                                                @if($item['kategori'] === 'Hafalan')
                                                    <span class="badge fw-semibold rounded-pill px-2 py-1"
                                                        style="background:#D1FAE5; color:#065F46; font-size:.7rem;">
                                                        <i class="bi bi-journal-check me-1"></i>Hafalan
                                                    </span>
                                                @else
                                                    <span class="badge fw-semibold rounded-pill px-2 py-1"
                                                        style="background:#DBEAFE; color:#1D4ED8; font-size:.7rem;">
                                                        <i class="bi bi-arrow-repeat me-1"></i>Murajaah
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-3 py-3">
                                                <div class="fw-semibold small text-dark">{{ $namaSurah }}</div>
                                            </td>

                                            <td class="px-3 py-3 small text-muted text-nowrap">
                                                @if($item['ayat_awal'] !== null && $item['ayat_akhir'] !== null)
                                                    @if($item['ayat_awal'] == $item['ayat_akhir'])
                                                        {{ $item['ayat_awal'] }}
                                                    @else
                                                        {{ $item['ayat_awal'] }}–{{ $item['ayat_akhir'] }}
                                                    @endif
                                                @elseif(!empty($item['ayat_range']))
                                                    {{ $item['ayat_range'] }}
                                                @else
                                                    –
                                                @endif
                                            </td>

                                            <td class="px-3 py-3 text-center">
                                                @if($kVal !== '–')
                                                    <span class="badge fw-semibold px-2 py-1 rounded-pill"
                                                        style="background:{{ $kBg['bg'] }}; color:{{ $kBg['color'] }}; font-size:.7rem;">
                                                        {{ $kVal }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-3 py-3 small text-muted">
                                                {{ $item['catatan'] ?? '–' ?: '–' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
    </div>

    {{-- ── BARIS BAWAH: Distribusi Nilai & Panduan Penilaian ───────────── --}}
    <div class="row g-3">

        {{-- Distribusi indeks nilai setoran --}}
        <div class="col-12 col-lg-6">
            @if($distribusiKualitas->isNotEmpty() && ($filterKategori === 'semua' || $filterKategori === 'Hafalan'))
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold h6 text-dark mb-3">
                            <i class="bi bi-bar-chart-fill me-2" style="color:#117A74;"></i>Distribusi Indeks Nilai
                        </h4>
                        <div class="d-flex flex-column gap-2">
                            @foreach([
                                    'A'  => ['bar' => '#10B981', 'bg' => '#D1FAE5', 'color' => '#065F46'],
                                    'AB' => ['bar' => '#10B981', 'bg' => '#D1FAE5', 'color' => '#065F46'],
                                    'B'  => ['bar' => '#3B82F6', 'bg' => '#DBEAFE', 'color' => '#1D4ED8'],
                                    'BC' => ['bar' => '#3B82F6', 'bg' => '#DBEAFE', 'color' => '#1D4ED8'],
                                    'C'  => ['bar' => '#F59E0B', 'bg' => '#FEF9C3', 'color' => '#92400E'],
                                    'D'  => ['bar' => '#EF4444', 'bg' => '#FEE2E2', 'color' => '#991B1B'],
                                    'E'  => ['bar' => '#6B7280', 'bg' => '#F3F4F6', 'color' => '#374151'],
                                ] as $indeksLabel => $indStyle)
                                @php
                                    $jumlah = $distribusiKualitas[$indeksLabel] ?? 0;
                                    $pct = $totalSetoran > 0 ? round($jumlah / $totalSetoran * 100) : 0;
                                @endphp
                                <div class="mb-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge fw-semibold px-2 py-1 rounded-pill"
                                            style="background:{{ $indStyle['bg'] }}; color:{{ $indStyle['color'] }}; font-size:.7rem; width:34px; text-align:center;">
                                            {{ $indeksLabel }}
                                        </span>
                                        <span class="small text-muted">{{ $jumlah }} setoran ({{ $pct }}%)</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height:6px; border-radius:999px; background:#E2E8F0;">
                                        <div class="progress-bar rounded-pill"
                                            style="width:{{ $pct }}%; background:{{ $indStyle['bar'] }};"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Panduan indeks nilai --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100"
                style="background:linear-gradient(135deg,#F0FDF4,#ECFDF5); border-left:4px solid #10B981 !important;">
                <div class="card-body p-4">
                    <span class="badge fw-bold px-3 py-1 rounded-pill mb-3 d-inline-block"
                        style="background:#D1FAE5; color:#065F46; font-size:.7rem; letter-spacing:.05em;">
                        <i class="bi bi-info-circle me-1"></i>PANDUAN PENILAIAN
                    </span>
                    <div class="d-flex flex-column" style="font-size:.8rem;">
                        @foreach([
                                ['A',  '80–100', 'Sangat Baik',   '#D1FAE5', '#065F46'],
                                ['AB', '75–79',  'Baik Sekali',   '#D1FAE5', '#065F46'],
                                ['B',  '65–74',  'Baik',          '#DBEAFE', '#1D4ED8'],
                                ['BC', '60–64',  'Cukup Baik',    '#DBEAFE', '#1D4ED8'],
                                ['C',  '55–59',  'Cukup',         '#FEF9C3', '#92400E'],
                                ['D',  '50–54',  'Kurang',        '#FEE2E2', '#991B1B'],
                                ['E',  '0–49',   'Sangat Kurang', '#F3F4F6', '#374151'],
                            ] as [$label, $range, $desc, $bg, $color])
                            <div class="d-flex align-items-center gap-2 py-1"
                                style="border-bottom:1px solid rgba(0,0,0,.04);">
                                <span class="badge fw-semibold px-1 py-1 rounded-pill flex-shrink-0"
                                    style="background:{{ $bg }}; color:{{ $color }}; font-size:.7rem; width:34px; text-align:center;">
                                    {{ $label }}
                                </span>
                                <span class="text-muted flex-shrink-0" style="width:65px;">{{ $range }}</span>
                                <span class="fw-medium text-dark">{{ $desc }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection