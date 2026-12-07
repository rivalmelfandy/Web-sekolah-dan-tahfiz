@extends('layouts.admin', ['title' => 'Rekap Tahfidz'])

@section('breadcrumb', 'Rekap Tahfidz')

@section('styles')
    <style>
        /* ── Header tabel hijau mint ─────────────────────────────────── */
        .tbl-rekap thead {
            background: #D1FAE5;
        }

        .tbl-rekap thead th {
            color: #065F46;
            letter-spacing: .045em;
            font-size: .72rem;
            font-weight: 700;
        }

        .tbl-rekap tbody tr:hover td {
            background: #F0FDF4;
        }

        /* ── Badge capaian ────────���──────────────────────────────────── */
        .badge-capaian {
            font-size: .72rem;
            font-weight: 700;
            border-radius: 99px;
            padding: .22em .75em;
            display: inline-block;
        }

        .badge-capaian.bg-a {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #6EE7B7;
        }

        .badge-capaian.bg-b {
            background: #DBEAFE;
            color: #1D4ED8;
            border: 1px solid #93C5FD;
        }

        .badge-capaian.bg-c {
            background: #FEF9C3;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .badge-capaian.bg-d {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FCA5A5;
        }

        /* ── Filter bar ──────────────────────────────────────────────── */
        .filter-bar {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
        }

        .filter-bar .form-select {
            background-color: #ffffff;
            border-color: #cbd5e1;
            border-radius: 8px;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, .12);
        }

        /* ── Progress capaian ────────────────────────────────────────── */
        .prog-capaian {
            height: 7px;
            border-radius: 99px;
            background: #E5E7EB;
        }

        .prog-capaian-fill {
            height: 100%;
            border-radius: 99px;
            transition: width .3s;
        }

        /* ── Kartu stat ──────────────────────────────────────────────── */
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')

    {{-- ── Header ──────────────────────────────────────────────────────── --}}
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1 h4" style="color:#000000;">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>Rekap Tahfidz
            </h2>
            <p class="text-muted mb-0 small">
                Pantau aktivitas setoran dan capaian hafalan siswa per kelompok halaqah.
            </p>
        </div>
    </div>

    @include('admin._alert')

    {{-- ── 4 KARTU STAT ─────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, #10B981, #0D9488); box-shadow: 0 4px 10px rgba(16,185,129,.25);">
                        <i class="bi bi-mortarboard-fill" style="color:#FFFFFF !important; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color:#065F46;">{{ $statTotal['siswa'] }}</div>
                        <div class="text-muted small mt-1">Total Siswa</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, #EC4899, #DB2777); box-shadow: 0 4px 10px rgba(236,72,153,.25);">
                        <i class="bi bi-collection-fill" style="color:#FFFFFF !important; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color:#065F46;">{{ $statTotal['halaqah'] }}</div>
                        <div class="text-muted small mt-1">Kelompok Halaqah</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, #3B82F6, #2563EB); box-shadow: 0 4px 10px rgba(59,130,246,.25);">
                        <i class="bi bi-journal-bookmark-fill" style="color:#FFFFFF !important; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color:#065F46;">{{ $statTotal['setoran'] }}</div>
                        <div class="text-muted small mt-1">Total Setoran</div>
                        <div style="font-size:.68rem; color:#6B7280; margin-top:.15rem;">{{ $labelPeriode }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon"
                        style="background: linear-gradient(135deg, #F97316, #EA580C); box-shadow: 0 4px 10px rgba(249,115,22,.25);">
                        <i class="bi bi-graph-up-arrow" style="color:#FFFFFF !important; font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4 lh-1" style="color:#065F46;">
                            {{ $statTotal['rata_nilai'] }}<span class="fs-6 fw-normal text-muted">% Rata Nilai</span>
                        </div>
                        <div class="text-muted small mt-1">Rata-Rata Nilai Hafalan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── FILTER DROPDOWN PERIODE & HALAQAH ───────────────────────────── --}}
    <div class="filter-bar mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-funnel-fill" style="color:#0f766e;"></i>
                <span class="fw-semibold small" style="color:#1e293b; white-space:nowrap;">Filter:</span>
            </div>
            {{-- Tombol Kelola Periode --}}
            <button type="button" class="btn btn-sm fw-semibold"
                    style="background:#117A74; color:#fff; border-radius:8px; font-size:.78rem;"
                    onclick="bukaModalPeriode()">
                <i class="bi bi-calendar2-plus me-1"></i>Kelola Periode
            </button>
        </div>

        <form method="GET" action="{{ route('admin.rekap-tahfidz') }}"
              class="d-flex align-items-center gap-3 flex-wrap mb-0" id="formFilter">

            {{-- Dropdown Periode dari DB --}}
            <div class="d-flex align-items-center gap-2">
                <label for="periode_id" class="small fw-semibold mb-0" style="color:#334155; white-space:nowrap;">Periode:</label>
                <select name="periode_id" id="periode_id" class="form-select form-select-sm"
                        style="min-width:230px; max-width:300px;" onchange="this.form.submit()">
                    <option value="">— Semua Periode —</option>
                    @foreach($semuaPeriode as $p)
                        <option value="{{ $p->id }}"
                            {{ ($periodeFilter && $periodeFilter->id === $p->id) ? 'selected' : '' }}>
                            {{ $p->label }}
                            @if($p->is_active) ✓ Aktif @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Dropdown Halaqah --}}
            <div class="d-flex align-items-center gap-2">
                <label for="halaqah_id" class="small fw-semibold mb-0" style="color:#334155; white-space:nowrap;">Halaqah:</label>
                <select name="halaqah_id" id="halaqah_id" class="form-select form-select-sm"
                        style="min-width:200px; max-width:280px;" onchange="this.form.submit()">
                    <option value="">— Semua Halaqah —</option>
                    @foreach($halaqahOptions as $h)
                        <option value="{{ $h->id }}" {{ $halaqahIdFilter == $h->id ? 'selected' : '' }}>
                            [{{ $h->kode_halaqah }}] {{ $h->nama_halaqah }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        {{-- Badge & Reset --}}
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <span class="badge rounded-pill fw-semibold px-3 py-1 small"
                  style="background:#DBEAFE; color:#1E40AF; border:1px solid #93C5FD;">
                <i class="bi bi-calendar3 me-1"></i>{{ $labelPeriode }}
            </span>

            @if($halaqahIdFilter)
                @php $aktif = $halaqahOptions->firstWhere('id', $halaqahIdFilter); @endphp
                <span class="badge rounded-pill fw-semibold px-3 py-1 small"
                      style="background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7;">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ $aktif?->nama_halaqah ?? 'Halaqah #' . $halaqahIdFilter }}
                </span>
            @endif

            @if($halaqahIdFilter)
                <a href="{{ route('admin.rekap-tahfidz', array_filter(['periode_id' => $periodeFilter?->id])) }}"
                   class="btn btn-sm fw-semibold"
                   style="background:transparent; border:1px solid #DC2626; color:#DC2626; border-radius:8px; font-size:.78rem;">
                    <i class="bi bi-x-circle me-1"></i>Reset Halaqah
                </a>
            @endif
        </div>
    </div>

    {{-- ── TABEL SISWA ──────────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div
            class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h3 class="fw-bold mb-0 h5" style="color:#000000;">
                <i class="bi bi-people-fill me-2" style="color:#000000;"></i>Rekap Capaian Siswa
            </h3>
            <span class="text-muted small">{{ $siswaList->count() }} siswa</span>
        </div>
        <div class="card-body p-0">
            @if($siswaList->isEmpty())
                <div class="text-center py-5 text-muted px-4">
                    <i class="bi bi-people display-5 d-block mb-2 opacity-25"></i>
                    <p class="mb-0 small">
                        @if($periodeFilter && !$periodeFilter->is_active)
                            Belum ada data tahfiz pada periode ini.
                        @elseif($halaqahIdFilter)
                            Belum ada siswa yang dimasukkan dalam halaqah ini.
                        @else
                            Belum ada siswa yang dimasukkan dalam halaqah.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tbl-rekap">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-uppercase" style="color:#000000;">No</th>
                                <th class="px-3 py-3 text-uppercase" style="color:#000000;">Nama Siswa</th>
                                <th class="px-3 py-3 text-uppercase" style="color:#000000;">Kode Halaqah</th>
                                <th class="px-3 py-3 text-uppercase" style="color:#000000;">Nama Halaqah</th>
                                <th class="px-3 py-3 text-uppercase" style="color:#000000;">Hafalan Terakhir</th>
                                <th class="px-4 py-3 text-uppercase" style="color:#000000; min-width:190px;">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswaList as $i => $s)
                                <tr>
                                    {{-- No --}}
                                    <td class="px-4 py-3 text-muted small">{{ $i + 1 }}</td>

                                    {{-- Nama Siswa --}}
                                    <td class="px-3 py-3">
                                        <div class="fw-semibold small" style="color:#000000;">{{ $s['nama_lengkap'] }}</div>
                                    </td>

                                    {{-- Kode Halaqah --}}
                                    <td class="px-3 py-3 text-nowrap">
                                        <span class="badge font-monospace fw-semibold"
                                              style="background:#F1F5F9; color:#0F172A; border:1px solid #CBD5E1; font-size:.75rem;">
                                            {{ $s['kode_halaqah'] ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Nama Halaqah --}}
                                    <td class="px-3 py-3 small text-dark">
                                        {{ $s['nama_halaqah'] ?? '-' }}
                                    </td>

                                    {{-- Hafalan Terakhir --}}
                                    <td class="px-3 py-3 small">
                                        @if($s['hafalan_terakhir'])
                                            <div class="fw-semibold" style="color:#1F4172; font-size:.82rem;">
                                                {{ $s['hafalan_terakhir']['surah'] }}
                                                <span class="text-muted fw-normal">
                                                    ({{ $s['hafalan_terakhir']['ayat_awal'] }}–{{ $s['hafalan_terakhir']['ayat_akhir'] }})
                                                </span>
                                            </div>
                                            @if(!empty($s['hafalan_terakhir']['tanggal']))
                                                <div class="text-muted" style="font-size:.7rem;">
                                                    {{ $s['hafalan_terakhir']['tanggal'] }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-muted small">Belum ada setoran</span>
                                        @endif
                                    </td>

                                    {{-- Progress --}}
                                    <td class="px-4 py-3">
                                        @php
                                            $pct = $s['persen_progress'];
                                            $barColor = $pct >= 75 ? '#047857' : '#2563EB';
                                        @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="prog-capaian flex-grow-1" style="min-width:90px;">
                                                <div class="prog-capaian-fill"
                                                    style="width:{{ $pct }}%; background:{{ $barColor }};"></div>
                                            </div>
                                            <span class="fw-bold small text-nowrap" style="color:#000000; min-width:36px;">
                                                {{ $pct }}%
                                            </span>
                                        </div>
                                        @if($s['total_ayat_target'] > 0)
                                            <div class="text-muted mt-1" style="font-size:.7rem;">
                                                {{ $s['total_ayat_disetor'] }} / {{ $s['total_ayat_target'] }} ayat
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- ══ MODAL KELOLA PERIODE (Vanilla JS) ══════════════════════════════ --}}
    <div id="modalKelolaPeriode" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 p-4"
         style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; display: none; align-items: center; justify-content: center; background-color: rgba(0, 0, 0, 0.5); padding: 1rem;"
         onclick="if(event.target === this) tutupModalPeriode()">
        <div class="bg-white rounded-4 shadow-lg" 
             style="width: 100%; max-width: 900px; max-height: 90vh; overflow-y: auto; border-radius: 16px; background: #fff;"
             onclick="event.stopPropagation()">
            {{-- Header --}}
            <div class="border-0 px-4 pt-4 pb-3 d-flex align-items-center justify-content-between"
                 style="background: linear-gradient(135deg, #064E3B, #0F766E); border-radius: 16px 16px 0 0;">
                <h5 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-calendar2-plus"></i>
                    <span>Kelola Periode Tahun Ajaran</span>
                </h5>
                <button type="button" 
                        class="btn-close btn-close-white" 
                        onclick="tutupModalPeriode()"
                        style="filter: brightness(0) invert(1);"></button>
            </div>

            {{-- Body --}}
            <div class="px-4 py-4">
                {{-- Info periode aktif saat ini --}}
                @if($periodeAktif)
                    <div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2"
                         style="background:#D1FAE5; color:#065F46;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <span class="fw-semibold">Periode Aktif Saat Ini:</span>
                            {{ $periodeAktif->label }}
                        </div>
                    </div>
                @else
                    <div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2"
                         style="background:#FEF9C3; color:#92400E;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>Belum ada periode aktif. Tambahkan dan aktifkan periode baru.</div>
                    </div>
                @endif

                {{-- Form tambah periode baru --}}
                <div class="card border rounded-3 mb-4" style="border-color:#E2E8F0 !important;">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3" style="color:#1E293B;">
                            <i class="bi bi-plus-circle me-1" style="color:#117A74;"></i>Tambah Periode Baru
                        </h6>
                        <form method="POST" action="{{ route('admin.periodes.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">Tahun Ajaran</label>
                                    <input type="text" name="tahun_ajaran"
                                           class="form-control form-control-sm @error('tahun_ajaran') is-invalid @enderror"
                                           placeholder="contoh: 2026/2027"
                                           value="{{ old('tahun_ajaran') }}" maxlength="9"
                                           pattern="\d{4}/\d{4}">
                                    <small class="text-muted">Format: YYYY/YYYY</small>
                                    @error('tahun_ajaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Semester</label>
                                    <select name="semester" class="form-select form-select-sm @error('semester') is-invalid @enderror">
                                        <option value="">— Pilih —</option>
                                        <option value="Ganjil" {{ old('semester') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                        <option value="Genap"  {{ old('semester') === 'Genap'  ? 'selected' : '' }}>Genap</option>
                                    </select>
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-sm w-100 fw-semibold"
                                            style="background:#117A74; color:#fff; border-radius:8px;">
                                        <i class="bi bi-plus-lg me-1"></i>Tambah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Daftar semua periode --}}
                @if($semuaPeriode->isEmpty())
                    <p class="text-muted small text-center py-3">Belum ada periode terdaftar.</p>
                @else
                    <h6 class="fw-bold mb-3" style="color:#1E293B;">
                        <i class="bi bi-list-ul me-1" style="color:#117A74;"></i>Daftar Periode
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 rounded-3 overflow-hidden">
                            <thead style="background:#F1F5F9;">
                                <tr>
                                    <th class="px-3 py-2 small fw-bold text-uppercase" style="color:#475569;">Tahun Ajaran</th>
                                    <th class="px-3 py-2 small fw-bold text-uppercase" style="color:#475569;">Semester</th>
                                    <th class="px-3 py-2 small fw-bold text-uppercase" style="color:#475569;">Status</th>
                                    <th class="px-3 py-2 small fw-bold text-uppercase text-center" style="color:#475569;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($semuaPeriode as $p)
                                    <tr>
                                        <td class="px-3 py-2 fw-semibold small">{{ $p->tahun_ajaran }}</td>
                                        <td class="px-3 py-2 small">{{ $p->semester }}</td>
                                        <td class="px-3 py-2">
                                            @if($p->is_active)
                                                <span class="badge fw-semibold rounded-pill px-3 py-1"
                                                      style="background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7; font-size:.72rem;">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Aktif
                                                </span>
                                            @else
                                                <span class="badge fw-semibold rounded-pill px-3 py-1"
                                                      style="background:#F1F5F9; color:#64748B; border:1px solid #CBD5E1; font-size:.72rem;">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            @if($p->is_active)
                                                <form method="POST"
                                                      action="{{ route('admin.periodes.nonaktifkan', $p) }}"
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-sm fw-semibold"
                                                            style="background:#FEE2E2; color:#991B1B; border:1px solid #FCA5A5; border-radius:7px; font-size:.75rem;"
                                                            onclick="return confirm('Nonaktifkan periode {{ $p->label }}?')">
                                                        <i class="bi bi-pause-circle me-1"></i>Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                @php
                                                    $punyaData = ($p->setoran_hafalan_count + $p->murajaah_count + $p->target_hafalan_count) > 0;
                                                @endphp
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <form method="POST"
                                                          action="{{ route('admin.periodes.aktifkan', $p) }}"
                                                          class="d-inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="btn btn-sm fw-semibold"
                                                                style="background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7; border-radius:7px; font-size:.75rem;"
                                                                onclick="return confirm('Aktifkan {{ $p->label }}?\n\nPeriode aktif sebelumnya akan dinonaktifkan, dan data baru akan dicatat pada periode ini.')">
                                                            <i class="bi bi-play-circle me-1"></i>Aktifkan
                                                        </button>
                                                    </form>
                                                    @if(!$punyaData)
                                                        <form method="POST"
                                                              action="{{ route('admin.periodes.destroy', $p) }}"
                                                              class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-sm fw-semibold"
                                                                    style="background:#FEE2E2; color:#991B1B; border:1px solid #FCA5A5; border-radius:7px; font-size:.75rem;"
                                                                    onclick="return confirm('Hapus periode {{ $p->label }}? Tindakan ini tidak dapat dibatalkan.')">
                                                                <i class="bi bi-trash me-1"></i>Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="border-0 px-4 pb-4 pt-0">
                <button type="button" 
                        class="btn btn-sm btn-secondary rounded-pill px-4 fw-semibold"
                        onclick="tutupModalPeriode()">
                    <i class="bi bi-x-lg me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
    {{-- /MODAL KELOLA PERIODE --}}

@endsection

@section('scripts')
<script>
// ══════════════════════════════════════════════════════════════════════
// FUNGSI MODAL KELOLA PERIODE (Vanilla JavaScript - Tanpa Bootstrap JS)
// ══════════════════════════════════════════════════════════════════════

function bukaModalPeriode() {
    var modal = document.getElementById('modalKelolaPeriode');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent scroll
        
        // Tambahkan listener untuk ESC key
        document.addEventListener('keydown', handleEscapeKey);
    }
}

function tutupModalPeriode() {
    var modal = document.getElementById('modalKelolaPeriode');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = ''; // Restore scroll
        
        // Hapus listener ESC key
        document.removeEventListener('keydown', handleEscapeKey);
    }
}

function handleEscapeKey(e) {
    if (e.key === 'Escape' || e.keyCode === 27) {
        tutupModalPeriode();
    }
}

// Auto-buka modal jika ada error validasi form periode
@if($errors->any() && (old('tahun_ajaran') || old('semester')))
document.addEventListener('DOMContentLoaded', function() {
    bukaModalPeriode();
});
@endif
</script>
@endsection