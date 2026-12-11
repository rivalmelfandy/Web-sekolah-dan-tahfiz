@extends('layouts.ustadz', ['title' => 'Target Hafalan'])

@section('breadcrumb', 'Target Hafalan')

@section('styles')
<style>
.target-panel {
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}
.target-siswa-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 12px;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    transition: all .15s ease;
    background: transparent;
    width: 100%;
    text-align: left;
}
.target-siswa-card:hover {
    background-color: #F8FAFC;
    border-color: #E2E8F0;
}
.target-siswa-card.aktif {
    background-color: #F0FDF9;
    border-color: #11756D;
    border-left: 4px solid #11756D;
}
.duration-pill-btn {
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #64748B;
    font-size: 11.5px;
    font-weight: 500;
    padding: 3px 9px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.duration-pill-btn:hover, .duration-pill-btn.active {
    border-color: #2563EB;
    background: #EFF6FF;
    color: #1D4ED8;
    font-weight: 600;
}
.target-field {
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    padding: 9px 12px;
    font-size: 13.5px;
    background-color: #FFFFFF;
}
.target-field:focus {
    border-color: #11756D;
    box-shadow: 0 0 0 3px rgba(17, 117, 109, 0.12);
}
.target-select optgroup {
    font-weight: 700;
    color: #11756D;
    background: #F8FAFC;
}
.target-select option {
    font-weight: 500;
    color: #1E293B;
    background: #FFFFFF;
    padding: 4px 8px;
}

/* ── Custom Delete Confirmation Modal ───────────────────────────── */
.delete-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2050;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background-color: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease, visibility 0.2s ease;
}
.delete-modal-overlay.is-open {
    opacity: 1;
    visibility: visible;
}
.delete-modal-card {
    width: 100%;
    max-width: 420px;
    background: #FFFFFF;
    border-radius: 1rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    padding: 1.75rem 1.5rem 1.5rem;
    text-align: center;
    transform: scale(0.92);
    opacity: 0;
    transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
}
.delete-modal-overlay.is-open .delete-modal-card {
    transform: scale(1);
    opacity: 1;
}
.delete-modal-icon {
    width: 3.5rem;
    height: 3.5rem;
    margin: 0 auto 1rem;
    border-radius: 9999px;
    background-color: #FEE2E2;
    color: #DC2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.delete-modal-title {
    color: #0F172A;
    font-size: 1.125rem;
    font-weight: 700;
    margin: 0 0 0.5rem;
}
.delete-modal-text {
    color: #334155;
    font-size: 0.9375rem;
    line-height: 1.55;
    margin-bottom: 1.5rem;
}
.delete-modal-actions {
    display: flex;
    gap: 0.75rem;
}
.delete-modal-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    padding: 0.625rem 1rem;
    border-radius: 0.625rem;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
}
.delete-modal-btn:active {
    transform: scale(0.95);
}
.delete-modal-btn-cancel {
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #1E293B;
}
.delete-modal-btn-cancel:hover {
    background-color: #F8FAFC;
    border-color: #CBD5E1;
}
.delete-modal-btn-confirm {
    background-color: #DC2626;
    border: 1px solid #DC2626;
    color: #FFFFFF;
}
.delete-modal-btn-confirm:hover {
    background-color: #B91C1C;
    border-color: #B91C1C;
}
</style>
@endsection

@section('content')

{{-- ── Notifikasi Alert ──────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 py-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span class="small">{{ session('success') }}</span>
        <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger d-flex align-items-start gap-2 py-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
        <div class="small">
            <div class="fw-semibold mb-1">Gagal menyimpan target:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ── Header Banner ──────────────────────────────────────────────────── --}}
<div class="mb-4">
    <h2 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #1E293B; font-size: 1.65rem;">
        <i class="bi bi-bullseye" style="color:#0f172a; font-size:1.4rem;"></i>Target Hafalan Siswa
    </h2>
    <p class="text-muted small mb-0">Tetapkan sasaran juz atau surah dan rentang tanggal target bagi siswa halaqah binaan Anda.</p>
</div>

<div class="row g-4 align-items-start">

    {{-- ══ PANEL KIRI: DAFTAR PILIH SISWA ══════════════════════════════════ --}}
    <div class="col-12 col-lg-4">
        <div class="target-panel p-3 bg-white">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-person text-secondary"></i>
                <span>Pilih Siswa ({{ $santriList->count() }})</span>
            </h6>
            @if($halaqahList->count() > 1)
            <div class="mb-2">
                <select class="form-select form-select-sm"
                        style="border-color:#E2E8F0; border-radius:8px; font-size:.8rem;"
                        onchange="window.location.href='{{ route('ustadz.target.index') }}?halaqah_id='+this.value">
                    <option value="">Semua Halaqah ({{ $halaqahList->count() }})</option>
                    @foreach($halaqahList as $hl)
                        <option value="{{ $hl->id }}" {{ $selectedHalaqahId == $hl->id ? 'selected' : '' }}>
                            {{ $hl->nama_halaqah }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="mb-3 position-relative">
                <i class="bi bi-search position-absolute text-muted" style="top: 13px; left: 14px; font-size: 14px;"></i>
                <input type="text" id="cariSantriTarget" class="form-control ps-5"
                       placeholder="Cari nama atau NIS..."
                       style="height: 42px; border-radius: 10px; background-color: #F1F5F9; border: 1px solid #E2E8F0; font-size: 13.5px;">
            </div>

            <div class="d-flex flex-column gap-1 overflow-y-auto" style="max-height: 560px;" id="listSantriTarget">
                @forelse($santriList as $s)
                    @php
                        $hasTarget = isset($targetAktifMap[$s->id]);
                        $isAktif = $selectedSiswa && $selectedSiswa->id === $s->id;
                        $kata = explode(' ', trim($s->nama_lengkap));
                        $inisial = strtoupper(substr($kata[0], 0, 1));
                        if (isset($kata[1])) $inisial .= strtoupper(substr($kata[1], 0, 1));
                    @endphp
                    <button type="button"
                            class="target-siswa-card {{ $isAktif ? 'aktif' : '' }}"
                            data-id="{{ $s->id }}"
                            data-nama="{{ $s->nama_lengkap }}"
                            data-nis="{{ $s->nip_nis }}"
                            data-inisial="{{ $inisial }}"
                            onclick="pilihSantriTarget({{ $s->id }}, '{{ addslashes($s->nama_lengkap) }}', '{{ addslashes($s->nip_nis) }}', '{{ $inisial }}', this)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 40px; height: 40px; background: {{ $isAktif ? '#11756D' : '#E2E8F0' }}; color: {{ $isAktif ? '#fff' : '#64748B' }}; font-weight: bold; font-size: 13.5px;"
                             id="avatarSantriCard-{{ $s->id }}">
                            {{ $inisial }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;">{{ $s->nama_lengkap }}</div>
                            <div class="small text-muted text-truncate" style="font-size: 11.5px;">NIS: {{ $s->nip_nis }}
                                @if($halaqahList->count() > 1 && $s->halaqah)
                                    &bull; <span style="color:#0D7377;">{{ $s->halaqah->nama_halaqah }}</span>
                                @endif
                            </div>
                        </div>
                        @if($hasTarget)
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 10px;">
                                Aktif
                            </span>
                        @endif
                    </button>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada siswa dalam halaqah ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ══ PANEL KANAN: FORM TAMBAH TARGET & DETAIL TARGET AKTIF ═════════ --}}
    <div class="col-12 col-lg-8">
        <div class="target-panel p-4 bg-white">

            {{-- 1. Empty State Sebelum Siswa Dipilih --}}
            <div id="targetEmptyState" class="text-center py-5 my-auto" style="{{ $selectedSiswa ? 'display: none;' : '' }}">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3"
                     style="width: 56px; height: 56px; background: #F1F5F9; color: #64748B;">
                    <i class="bi bi-person-check fs-3"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1" style="font-size: 15px;">Pilih Siswa Terlebih Dahulu</h5>
                <p class="text-muted small mb-0" style="max-width: 380px; margin: 0 auto;">
                    Klik salah satu siswa di panel kiri untuk melihat target aktif atau menetapkan target hafalan baru.
                </p>
            </div>

            {{-- 2. Area Formulir dan Detail (Tampil Otomatis Saat Siswa Dipilih) --}}
            <div id="targetFormArea" style="{{ $selectedSiswa ? '' : 'display: none;' }}">

                {{-- Header Form dengan Badge Santri Terpilih --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.25rem;">Tetapkan Target Hafalan</h4>
                        <small class="text-muted">Komitmen capaian surah dan tenggat waktu evaluasi santri</small>
                    </div>
                    <div class="badge rounded-pill d-inline-flex align-items-center px-3 py-1.5 fw-semibold"
                         style="background-color: #E6F4F1; color: #11756D; font-size: 12px; gap: 6px;">
                        <i class="bi bi-person-fill"></i>
                        <span id="targetBadgeNama">{{ $selectedSiswa?->nama_lengkap ?? '-' }}</span>
                        <span class="opacity-75">•</span>
                        <span id="targetBadgeNis">NIS: {{ $selectedSiswa?->nip_nis ?? '-' }}</span>
                    </div>
                </div>

                {{-- Card Target Aktif Santri (Desain Elegan, Bersih & Tenang) --}}
                <div id="targetAktifSantriBox" class="p-3 rounded-3 mb-4"
                     style="background: #F8FAFC; border: 1px solid #DBEAFE; border-left: 4px solid #2563EB; {{ $targetAktif ? '' : 'display: none;' }}">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1.5">
                        <span class="text-uppercase fw-bold small" style="font-size: 11px; letter-spacing: 0.05em; color: #1D4ED8;">
                            <i class="bi bi-bullseye me-1"></i>Target Aktif Saat Ini
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5" style="font-size: 11px;" id="infoTargetBadgeStatus">
                                Aktif
                            </span>
                            <button type="button"
                                    id="btnEditTargetAktif"
                                    class="btn btn-sm rounded-pill px-2 py-0.5 fw-semibold"
                                    style="background:#EFF6FF; color:#2563EB; border:1px solid #BFDBFE; font-size: 11px;"
                                    onclick="bukaEditTarget(null)">
                                <i class="bi bi-pencil-fill me-1"></i>Edit
                            </button>
                            <form id="formTandaiSelesai" action="{{ $targetAktif ? route('ustadz.target.selesai', $targetAktif->id) : '#' }}" method="POST"
                                  onsubmit="return confirm('Tandai target hafalan ini sebagai Selesai?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm rounded-pill px-2.5 py-0.5 fw-semibold"
                                        style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-size: 11px;">
                                    <i class="bi bi-check2 me-1"></i>Tandai Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="fw-bold text-dark mb-1" style="font-size: 15px;" id="infoTargetSasaran">
                        {{ $targetAktif ? $targetAktif->surah_awal . ' s.d. ' . $targetAktif->surah_akhir : '-' }}
                    </div>
                    <div class="small d-flex flex-wrap align-items-center gap-2" style="font-size: 12.5px; color:#64748B;">
                        <span><i class="bi bi-calendar3 me-1"></i><span id="infoTargetRentangTanggal">{{ $targetAktif ? ($targetAktif->tanggal_mulai?->translatedFormat('d M Y') . ' s.d. ' . $targetAktif->tanggal_akhir?->translatedFormat('d M Y')) : '-' }}</span></span>
                        <span class="opacity-50">•</span>
                        <span id="infoTargetSisa" class="fw-semibold" style="color:#D97706;">{{ $hariSisa !== null ? ($hariSisa >= 0 ? "Sisa $hariSisa Hari" : "Terlewat " . abs($hariSisa) . " Hari") : 'Aktif' }}</span>
                    </div>
                </div>

                {{-- Notice Jika Belum Ada Target Aktif --}}
                <div id="targetBelumAdaBox" class="p-3 rounded-3 mb-4 text-muted small"
                     style="background: #F8FAFC; border: 1px solid #E2E8F0; {{ $targetAktif ? 'display: none;' : '' }}">
                    <i class="bi bi-info-circle me-1 text-secondary"></i>
                    <span>Belum ada target aktif untuk santri ini. Gunakan formulir di bawah ini untuk menetapkan target baru.</span>
                </div>

                {{-- Formulir Input Target Baru --}}
                <form action="{{ route('ustadz.target.store') }}" method="POST" id="formTetapkanTarget">
                    @csrf
                    <input type="hidden" name="siswa_id" id="targetInputSiswaId" value="{{ $selectedSiswa?->id ?? '' }}">

                    <div class="row g-3 mb-3">
                        {{-- Baris 1 Kiri: Mulai Hafalan --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark mb-1">
                                Mulai Hafalan (Juz / Surah) <span class="text-danger">*</span>
                            </label>
                            @php
                                $setoranMapAwal = [];
                                if ($selectedSiswa && isset($setoranPerSiswa[$selectedSiswa->id])) {
                                    foreach ($setoranPerSiswa[$selectedSiswa->id] as $s) {
                                        $k = preg_replace('/[^a-z0-9]/', '', strtolower($s->surah));
                                        $maxA = (int) $s->ayat_akhir;
                                        if (!isset($setoranMapAwal[$k]) || $maxA > $setoranMapAwal[$k]) {
                                            $setoranMapAwal[$k] = $maxA;
                                        }
                                    }
                                }
                            @endphp
                            <select name="surah_awal" id="targetSurahAwal" class="form-select target-field target-select" required onchange="onSurahAwalChange()">
                                <option value="" disabled selected>-- Pilih Batas Awal --</option>
                                @php $globalIdxAwal = 0; @endphp
                                @foreach($kurikulumTarget as $juzNama => $daftarOpsi)
                                    <optgroup label="{{ $juzNama }}" data-juz="{{ $juzNama }}">
                                        @foreach($daftarOpsi as $idx => $opsiTeks)
                                            @php
                                                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)[–-](\d+)\)/u', $opsiTeks, $m);
                                                $prefix = isset($m[1]) ? trim($m[1]) : $opsiTeks;
                                                $ayatStart = isset($m[2]) ? (int)$m[2] : 1;
                                                $ayatEnd = isset($m[3]) ? (int)$m[3] : 1;
                                                $valAwal = "{$prefix} (Ayat {$ayatStart})";

                                                $surahNamaOnly = trim(preg_replace('/^.*?–\s*/u', '', $prefix));
                                                $normK = preg_replace('/[^a-z0-9]/', '', strtolower($surahNamaOnly));
                                                $maxSetorAwal = $setoranMapAwal[$normK] ?? 0;

                                                $tagStatus = null;
                                                if ($maxSetorAwal >= $ayatEnd && $ayatEnd > 0) {
                                                    $tagStatus = '[Selesai]';
                                                } elseif ($maxSetorAwal > 0) {
                                                    $tagStatus = "[Setor s.d. Ayat {$maxSetorAwal}]";
                                                }

                                                if ($tagStatus) {
                                                    $padCount = max(6, 46 - mb_strlen($opsiTeks));
                                                    $spaces = str_repeat("\u{00A0}", $padCount);
                                                    $labelTeks = "{$opsiTeks}{$spaces}{$tagStatus}";
                                                } else {
                                                    $labelTeks = $opsiTeks;
                                                }
                                            @endphp
                                            <option value="{{ $valAwal }}"
                                                    data-global-idx="{{ $globalIdxAwal }}"
                                                    data-juz="{{ $juzNama }}"
                                                    data-prefix="{{ $prefix }}"
                                                    data-ayat-start="{{ $ayatStart }}"
                                                    data-ayat-end="{{ $ayatEnd }}"
                                                    data-raw-display="{{ $opsiTeks }}">
                                                {{ $labelTeks }}
                                            </option>
                                            @php $globalIdxAwal++; @endphp
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        {{-- Baris 1 Kanan: Tanggal Mulai --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark mb-1">
                                Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="targetTanggalMulai"
                                   class="form-control target-field"
                                   value="{{ date('Y-m-d') }}" required onchange="onTanggalMulaiChange()">
                        </div>

                        {{-- Baris 2 Kiri: Batas Akhir Hafalan --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark mb-1">
                                Batas Akhir Hafalan (Juz / Surah) <span class="text-danger">*</span>
                            </label>
                            <select name="surah_akhir" id="targetSurahAkhir" class="form-select target-field target-select" required onchange="onSurahAkhirChange()">
                                <option value="" disabled selected>-- Pilih Batas Akhir --</option>
                                @php $globalIdxAkhir = 0; @endphp
                                @foreach($kurikulumTarget as $juzNama => $daftarOpsi)
                                    <optgroup label="{{ $juzNama }}" data-juz="{{ $juzNama }}">
                                        @foreach($daftarOpsi as $opsiTeks)
                                            @php
                                                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)[–-](\d+)\)/u', $opsiTeks, $m);
                                                $prefixAkhir = isset($m[1]) ? trim($m[1]) : $opsiTeks;
                                                $ayatStartAkhir = isset($m[2]) ? (int)$m[2] : 1;
                                                $ayatEndAkhir   = isset($m[3]) ? (int)$m[3] : 1;
                                                $valAkhir = "{$prefixAkhir} (Ayat {$ayatStartAkhir})";
                                            @endphp
                                            <option value="{{ $valAkhir }}"
                                                    data-global-idx="{{ $globalIdxAkhir }}"
                                                    data-juz="{{ $juzNama }}"
                                                    data-prefix="{{ $prefixAkhir }}"
                                                    data-ayat-start="{{ $ayatStartAkhir }}"
                                                    data-ayat-end="{{ $ayatEndAkhir }}"
                                                    data-raw-display="{{ $opsiTeks }}">
                                                {{ $opsiTeks }}
                                            </option>
                                            @php $globalIdxAkhir++; @endphp
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div id="targetUrutanError" class="text-danger small mt-1" style="display:none; font-size:12px;"></div>
                        </div>

                        {{-- Baris 2 Kanan: Tanggal Akhir --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark mb-1">
                                Tanggal Akhir <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_akhir" id="targetTanggalAkhir"
                                   class="form-control target-field"
                                   value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex align-items-center gap-2 pt-3 border-top">
                        <button type="submit" class="btn text-white fw-bold rounded-pill px-4 py-2 shadow-sm"
                                style="background-color: #0D7377; font-size: 13.5px;">
                            <i class="bi bi-check2 me-1"></i>Simpan Target Baru
                        </button>
                        <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                                style="font-size: 13.5px;" onclick="batalPilihTarget()">
                            Batal
                        </button>
                    </div>
                </form>

                {{-- Riwayat Penetapan Target Siswa Terpilih --}}
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark" style="font-size: 13.5px;">
                            <i class="bi bi-clock-history me-1 text-secondary"></i>Riwayat Target Siswa Ini
                        </span>
                    </div>
                    <div class="table-responsive" style="border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12.5px;">
                            <thead style="background: #F8FAFC;">
                                <tr style="font-size: 11.5px; color: #64748B; text-transform: uppercase; letter-spacing: 0.03em;">
                                    <th class="ps-3 py-2 fw-semibold" style="width: 40px;">No</th>
                                    <th class="py-2 fw-semibold">Rentang Target</th>
                                    <th class="py-2 fw-semibold" style="width: 200px;">Jadwal Target</th>
                                    <th class="py-2 pe-3 fw-semibold text-center" style="width: 100px;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRiwayatTarget">
                                @forelse($riwayatTarget as $idx => $tgt)
                                    @php
                                        $statusVal = $tgt->status?->value ?? $tgt->status;
                                        preg_match('/–\s*([^(]+)/u', $tgt->surah_awal, $mAwal);
                                        preg_match('/–\s*([^(]+)/u', $tgt->surah_akhir, $mAkhir);
                                        $namaAwal  = isset($mAwal[1])  ? trim($mAwal[1])  : $tgt->surah_awal;
                                        $namaAkhir = isset($mAkhir[1]) ? trim($mAkhir[1]) : $tgt->surah_akhir;
                                    @endphp
                                    <tr>
                                        <td class="ps-3 text-muted small">{{ $idx + 1 }}</td>
                                        <td>
                                            <span class="fw-semibold text-dark">{{ $namaAwal }} &rarr; {{ $namaAkhir }}</span>
                                        </td>
                                        <td>
                                            <span class="text-secondary small">
                                                {{ $tgt->tanggal_mulai?->translatedFormat('d M Y') }} s.d. {{ $tgt->tanggal_akhir?->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="pe-3 text-center">
                                            @if($statusVal === 'Aktif')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill">Aktif</span>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 rounded-pill">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted small">
                                            Belum ada riwayat penetapan target untuk siswa ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- ══ TABEL MONITORING TARGET SELURUH SANTRI ════════════════════════════ --}}
<div class="mt-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
            <div>
                <h5 class="fw-bold mb-1 text-dark" style="font-size: 15px;">
                    <i class="bi bi-clipboard2-data me-1" style="color:#117A74;"></i>Status Target Seluruh Siswa Halaqah
                </h5>
                <p class="text-muted small mb-0">Daftar lengkap komitmen hafalan siswa yang sedang berlangsung
                    @if($halaqahAktif)
                        di Halaqah <strong>{{ $halaqahAktif->nama_halaqah }}</strong>.
                    @elseif($halaqahList->count() > 1)
                        di seluruh halaqah binaan Anda.
                    @else
                        di Halaqah {{ $halaqah?->nama_halaqah ?? 'Ustadz' }}.
                    @endif
                </p>
            </div>
            <span class="badge bg-light text-muted border px-3 py-1.5 fw-semibold" style="font-size: 12px;">
                {{ $santriList->count() }} Total Siswa
            </span>
        </div>

        <div class="table-responsive rounded-3 border">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead class="table-light">
                    <tr class="small text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                        <th class="ps-3 py-2.5" style="width: 50px;">No</th>
                        <th class="py-2.5">Siswa</th>
                        <th class="py-2.5">Target Sasaran</th>
                        <th class="py-2.5">Rentang Tanggal</th>
                        <th class="py-2.5 text-center">Status</th>
                        <th class="pe-3 py-2.5 text-center" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($santriList as $idx => $st)
                        @php
                            $tgtData = $targetAktifMap->get($st->id);
                        @endphp
                        <tr class="santri-row-monitoring" style="cursor: pointer;" onclick="fokuskanSantri({{ $st->id }})">
                            <td class="ps-3 text-muted small">{{ $idx + 1 }}.</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $st->nama_lengkap }}</div>
                                <div class="text-muted small">NIS: {{ $st->nip_nis }}</div>
                            </td>
                            <td>
                                @if($tgtData)
                                    @php
                                        preg_match('/–\s*([^(]+)/u', $tgtData->surah_awal, $mTA);
                                        preg_match('/–\s*([^(]+)/u', $tgtData->surah_akhir, $mTK);
                                        $tampilAwal  = isset($mTA[1]) ? trim($mTA[1]) : $tgtData->surah_awal;
                                        $tampilAkhir = isset($mTK[1]) ? trim($mTK[1]) : $tgtData->surah_akhir;
                                    @endphp
                                    <span class="fw-semibold text-dark">{{ $tampilAwal }} &rarr; {{ $tampilAkhir }}</span>
                                @else
                                    <span class="text-muted small">Belum ada target</span>
                                @endif
                            </td>
                            <td>
                                @if($tgtData)
                                    <div class="small text-secondary">
                                        {{ $tgtData->tanggal_mulai?->translatedFormat('d M Y') }} s.d. {{ $tgtData->tanggal_akhir?->translatedFormat('d M Y') }}
                                    </div>
                                @else
                                    <span class="text-muted small">–</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($tgtData)
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-0.5" style="font-size: 11px;">
                                        Target Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-light text-muted border px-2.5 py-0.5" style="font-size: 11px;">
                                        Kosong
                                    </span>
                                @endif
                            </td>
                            <td class="pe-3 text-center text-nowrap">
                                <div class="d-inline-flex gap-1 align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 11.5px;"
                                            onclick="event.stopPropagation(); fokuskanSantri({{ $st->id }})">
                                        <i class="bi bi-pencil-square me-1"></i>Kelola
                                    </button>
                                    @if($tgtData)
                                        <button type="button"
                                                class="btn btn-sm rounded-pill px-2.5 py-0.5 fw-semibold"
                                                style="background:#EFF6FF; color:#2563EB; border:1px solid #BFDBFE; font-size: 11.5px;"
                                                data-id="{{ $tgtData->id }}"
                                                data-nama="{{ $st->nama_lengkap }}"
                                                data-surah-awal="{{ $tgtData->surah_awal }}"
                                                data-surah-akhir="{{ $tgtData->surah_akhir }}"
                                                data-tanggal-mulai="{{ $tgtData->tanggal_mulai?->format('Y-m-d') }}"
                                                data-tanggal-akhir="{{ $tgtData->tanggal_akhir?->format('Y-m-d') }}"
                                                data-status="{{ $tgtData->status?->value ?? $tgtData->status }}"
                                                onclick="event.stopPropagation(); openEditTargetModal(this)">
                                            <i class="bi bi-pencil-fill me-1"></i>Edit
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm rounded-pill px-2.5 py-0.5 fw-semibold js-delete-target-btn"
                                                style="background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; font-size: 11.5px;"
                                                data-delete-url="{{ route('ustadz.target.destroy', $tgtData->id) }}"
                                                data-siswa-name="{{ $st->nama_lengkap }}"
                                                data-target-sasaran="{{ $tampilAwal }} → {{ $tampilAkhir }}">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                Belum ada siswa dalam halaqah ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ══ CUSTOM DELETE CONFIRMATION MODAL: HAPUS TARGET HAFALAN ════════════ --}}
<div id="deleteTargetModal"
     class="delete-modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="deleteTargetTitle"
     aria-describedby="deleteTargetDesc"
     aria-hidden="true">
    <div class="delete-modal-card">
        <div class="delete-modal-icon" aria-hidden="true">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>

        <h3 id="deleteTargetTitle" class="delete-modal-title">
            Hapus Target Hafalan?
        </h3>

        <p id="deleteTargetDesc" class="delete-modal-text">
            Anda yakin menghapus target hafalan <strong id="deleteTargetSasaran" class="text-dark"></strong> milik siswa <strong id="deleteTargetSiswa" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteTargetForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="delete-modal-actions">
                <button type="button"
                        id="deleteTargetCancelBtn"
                        class="delete-modal-btn delete-modal-btn-cancel">
                    Batal
                </button>
                <button type="submit"
                        class="delete-modal-btn delete-modal-btn-confirm">
                    <i class="bi bi-trash-fill" aria-hidden="true"></i>
                    <span>Ya</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══ MODAL EDIT TARGET HAFALAN ═════════════════════════════════════════ --}}
<div class="modal fade" id="modalEditTarget" tabindex="-1" aria-labelledby="modalEditTargetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white px-4 py-3" style="background: linear-gradient(135deg, #0D7377, #117A74);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 42px; height: 42px; background: rgba(255,255,255,0.16);">
                        <i class="bi bi-pencil-square fs-5 text-white"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="modalEditTargetLabel">Edit Target Hafalan</h5>
                        <div class="small text-white-50">
                            Siswa: <span id="editTargetNamaSiswa" class="fw-semibold text-white">-</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formEditTarget" action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="editSurahAwal" class="form-label small fw-semibold text-dark mb-1">
                                Mulai Hafalan (Juz / Surah) <span class="text-danger">*</span>
                            </label>
                            <select name="surah_awal" id="editSurahAwal" class="form-select target-field target-select" required onchange="onEditSurahAwalChange()">
                                <option value="" disabled>-- Pilih Batas Awal --</option>
                                @php $editIdxAwal = 0; @endphp
                                @foreach($kurikulumTarget as $juzNama => $daftarOpsi)
                                    <optgroup label="{{ $juzNama }}" data-juz="{{ $juzNama }}">
                                        @foreach($daftarOpsi as $opsiTeks)
                                            @php
                                                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)[–-](\d+)\)/u', $opsiTeks, $m);
                                                $prefix = isset($m[1]) ? trim($m[1]) : $opsiTeks;
                                                $ayatStart = isset($m[2]) ? (int) $m[2] : 1;
                                                $valAwal = "{$prefix} (Ayat {$ayatStart})";
                                            @endphp
                                            <option value="{{ $valAwal }}" data-global-idx="{{ $editIdxAwal }}">
                                                {{ $opsiTeks }}
                                            </option>
                                            @php $editIdxAwal++; @endphp
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="editTanggalMulai" class="form-label small fw-semibold text-dark mb-1">
                                Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="editTanggalMulai" class="form-control target-field" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="editSurahAkhir" class="form-label small fw-semibold text-dark mb-1">
                                Batas Akhir Hafalan (Juz / Surah) <span class="text-danger">*</span>
                            </label>
                            <select name="surah_akhir" id="editSurahAkhir" class="form-select target-field target-select" required>
                                <option value="" disabled>-- Pilih Batas Akhir --</option>
                                @php $editIdxAkhir = 0; @endphp
                                @foreach($kurikulumTarget as $juzNama => $daftarOpsi)
                                    <optgroup label="{{ $juzNama }}" data-juz="{{ $juzNama }}">
                                        @foreach($daftarOpsi as $opsiTeks)
                                            @php
                                                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)[–-](\d+)\)/u', $opsiTeks, $m);
                                                $prefixAkhir = isset($m[1]) ? trim($m[1]) : $opsiTeks;
                                                $ayatStartAkhir = isset($m[2]) ? (int) $m[2] : 1;
                                                $valAkhir = "{$prefixAkhir} (Ayat {$ayatStartAkhir})";
                                            @endphp
                                            <option value="{{ $valAkhir }}" data-global-idx="{{ $editIdxAkhir }}">
                                                {{ $opsiTeks }}
                                            </option>
                                            @php $editIdxAkhir++; @endphp
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div id="editTargetUrutanError" class="text-danger small mt-1" style="display:none; font-size:12px;"></div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="editTanggalAkhir" class="form-label small fw-semibold text-dark mb-1">
                                Tanggal Akhir <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_akhir" id="editTanggalAkhir" class="form-control target-field" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="editStatusTarget" class="form-label small fw-semibold text-dark mb-1">
                                Status Target
                            </label>
                            <select name="status" id="editStatusTarget" class="form-select target-field" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold shadow-sm" style="background-color: #0D7377;">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Peta data siswa dan target untuk interaktivitas instan tanpa refresh
const targetAktifMapData = @json($targetAktifMap);
const riwayatTargetMapData = @json($riwayatTargetMap);
const setoranPerSiswaData = @json($setoranPerSiswa);
let santriTargetTerpilih = null;

function normNama(n) {
    return String(n || '').toLowerCase().replace(/[^a-z0-9]/g, '');
}

// ── Update Tanda Capaian Setoran pada Dropdown Batas Awal per Siswa ────
function updateLabelSetoranBatasAwal(siswaId) {
    const selAwal = document.getElementById('targetSurahAwal');
    if (!selAwal) return;

    const setoranList = (siswaId && setoranPerSiswaData[siswaId]) ? setoranPerSiswaData[siswaId] : [];
    
    // Hitung setoran maksimum per surah (normalized key)
    const setoranMap = {};
    setoranList.forEach(s => {
        const k = normNama(s.surah);
        const maxA = parseInt(s.ayat_akhir || 0, 10);
        if (!setoranMap[k] || maxA > setoranMap[k]) {
            setoranMap[k] = maxA;
        }
    });

    // Perbarui teks setiap option di dropdown Batas Awal
    selAwal.querySelectorAll('option').forEach(opt => {
        const rawDisplay = opt.getAttribute('data-raw-display');
        if (!rawDisplay) return; // lewati option placeholder

        const prefix = opt.getAttribute('data-prefix') || '';
        const surahDisplay = extractSurahDisplayName(prefix);
        const k = normNama(surahDisplay);
        const totalAyat = parseInt(opt.getAttribute('data-ayat-end') || '0', 10);
        const maxSetor = setoranMap[k] || 0;

        let tagStatus = null;
        if (maxSetor >= totalAyat && totalAyat > 0) {
            tagStatus = '[Selesai]';
        } else if (maxSetor > 0) {
            tagStatus = `[Setor s.d. Ayat ${maxSetor}]`;
        }

        if (tagStatus) {
            const padCount = Math.max(6, 46 - rawDisplay.length);
            const spaces = '\u00A0'.repeat(padCount);
            opt.textContent = `${rawDisplay}${spaces}${tagStatus}`;
        } else {
            opt.textContent = rawDisplay;
        }
    });
}

// Helper: Format tanggal bersih '26 Nov 2026' (bukan ISO timestamp mentah)
function fmtTglID(str) {
    if (!str) return '-';
    const clean = String(str).substring(0, 10);
    const parts = clean.split('-');
    if (parts.length === 3) {
        const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        if (!isNaN(d.getTime())) {
            return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }
    }
    return clean;
}

// ── Sinkronisasi Urutan Target (Per Surah, Memilih Batas Capaian Ayat) ──
function extractSurahDisplayName(str) {
    if (!str) return '';
    const m = String(str).match(/–\s*([^(]+)/);
    return m ? m[1].trim() : String(str).trim();
}

function updateRingkasanTarget() {
    const selAwal  = document.getElementById('targetSurahAwal');
    const selAkhir = document.getElementById('targetSurahAkhir');
    const boxRingkasan   = document.getElementById('boxRingkasanTarget');
    const badgeRingkasan = document.getElementById('badgeRingkasanTarget');
    if (!selAwal || !selAkhir || !boxRingkasan || !badgeRingkasan) return;

    const optAwal  = selAwal.options[selAwal.selectedIndex];
    const optAkhir = selAkhir.options[selAkhir.selectedIndex];
    if (!optAwal || !optAkhir || !optAwal.value || !optAkhir.value) {
        boxRingkasan.style.display = 'none';
        return;
    }

    const prefix = optAwal.getAttribute('data-prefix') || optAwal.value;
    const surahDisplay = extractSurahDisplayName(prefix);
    const startAyat = optAwal.getAttribute('data-ayat-start') || '1';
    
    // Ekstrak nomor ayat akhir yang dipilih
    const matchAkhir = optAkhir.value.match(/Ayat\s*(\d+)/i);
    const akhirAyat = matchAkhir ? matchAkhir[1] : '?';
    const totalAyat = optAwal.getAttribute('data-ayat-end') || akhirAyat;

    boxRingkasan.style.display = 'flex';
    if (String(akhirAyat) === String(totalAyat)) {
        badgeRingkasan.textContent = `Surah ${surahDisplay} (Ayat ${startAyat} s.d. ${akhirAyat} — Selesai Penuh)`;
    } else {
        badgeRingkasan.textContent = `Surah ${surahDisplay} (Ayat ${startAyat} s.d. Ayat ${akhirAyat})`;
    }
}

function onSurahAwalChange() {
    const selAwal  = document.getElementById('targetSurahAwal');
    const selAkhir = document.getElementById('targetSurahAkhir');
    const errBox   = document.getElementById('targetUrutanError');
    if (!selAwal || !selAkhir) return;

    if (errBox) errBox.style.display = 'none';

    const optAwal = selAwal.options[selAwal.selectedIndex];
    if (!optAwal || !optAwal.value) {
        // Tampilkan kembali semua opsi batas akhir
        selAkhir.querySelectorAll('option, optgroup').forEach(el => el.style.display = '');
        selAkhir.value = '';
        return;
    }

    const minIdx = parseInt(optAwal.getAttribute('data-global-idx') || '0', 10);

    // Sembunyikan opsi yang indeksnya < batas awal, tampilkan sisanya
    let firstVisibleOpt = null;
    selAkhir.querySelectorAll('option[data-global-idx]').forEach(opt => {
        const idx = parseInt(opt.getAttribute('data-global-idx') || '0', 10);
        if (idx < minIdx) {
            opt.style.display = 'none';
            if (opt.selected) {
                opt.selected = false;
                selAkhir.value = '';
            }
        } else {
            opt.style.display = '';
            if (!firstVisibleOpt) firstVisibleOpt = opt;
        }
    });

    // Sembunyikan optgroup yang seluruh isinya tersembunyi
    selAkhir.querySelectorAll('optgroup').forEach(grp => {
        const hasVisible = [...grp.querySelectorAll('option')].some(o => o.style.display !== 'none');
        grp.style.display = hasVisible ? '' : 'none';
    });

    // Default: pilih opsi pertama yang tersedia (sama surah = batas awal itu sendiri)
    if (firstVisibleOpt && !selAkhir.value) {
        selAkhir.value = firstVisibleOpt.value;
    }
}

function onSurahAkhirChange() {
    const errBox = document.getElementById('targetUrutanError');
    if (errBox) errBox.style.display = 'none';
    updateRingkasanTarget();
}

// ── Pilihan Cepat Durasi Tanggal ──────────────────────────────────────
function setDurasiTarget(days, btnEl) {
    const tglMulaiEl = document.getElementById('targetTanggalMulai');
    const tglAkhirEl = document.getElementById('targetTanggalAkhir');
    if (!tglMulaiEl || !tglAkhirEl) return;

    let baseDate = tglMulaiEl.value ? new Date(tglMulaiEl.value) : new Date();
    if (isNaN(baseDate.getTime())) baseDate = new Date();

    const endDate = new Date(baseDate.getTime() + days * 24 * 60 * 60 * 1000);
    const yyyy = endDate.getFullYear();
    const mm = String(endDate.getMonth() + 1).padStart(2, '0');
    const dd = String(endDate.getDate()).padStart(2, '0');
    tglAkhirEl.value = `${yyyy}-${mm}-${dd}`;

    document.querySelectorAll('.duration-pill-btn').forEach(b => b.classList.remove('active'));
    if (btnEl) btnEl.classList.add('active');
}

function onTanggalMulaiChange() {
    const activeDurBtn = document.querySelector('.duration-pill-btn.active');
    if (activeDurBtn) {
        const text = activeDurBtn.innerText;
        const match = text.match(/\d+/);
        if (match) {
            setDurasiTarget(parseInt(match[0], 10), activeDurBtn);
        }
    }
}

// ── Klik Kartu Siswa di Panel Kiri ────────────────────────────────────
function pilihSantriTarget(id, nama, nis, inisial, el) {
    santriTargetTerpilih = { id, nama, nis, inisial };

    // Update kartu aktif di panel kiri
    document.querySelectorAll('.target-siswa-card').forEach(card => card.classList.remove('aktif'));
    if (el) el.classList.add('aktif');

    // Sembunyikan empty state dan munculkan form area
    document.getElementById('targetEmptyState').style.display = 'none';
    document.getElementById('targetFormArea').style.display   = 'block';

    // Update identitas nama siswa di badge form
    document.getElementById('targetInputSiswaId').value = id;
    document.getElementById('targetBadgeNama').textContent = nama;
    document.getElementById('targetBadgeNis').textContent = 'NIS: ' + (nis || '-');

    // Cek apakah siswa ini memiliki target aktif
    const targetAktif = targetAktifMapData[id] || null;
    const boxAktif = document.getElementById('targetAktifSantriBox');
    const boxBelum = document.getElementById('targetBelumAdaBox');
    const formTandai = document.getElementById('formTandaiSelesai');

    if (targetAktif) {
        document.getElementById('infoTargetSasaran').textContent = targetAktif.surah_awal + ' s.d. ' + targetAktif.surah_akhir;
        
        const tglM = fmtTglID(targetAktif.tanggal_mulai);
        const tglA = fmtTglID(targetAktif.tanggal_akhir);
        document.getElementById('infoTargetRentangTanggal').textContent = `${tglM} s.d. ${tglA}`;

        // Hitung sisa hari
        let sisaHariText = 'Aktif';
        if (targetAktif.tanggal_akhir) {
            const rawAkhir = targetAktif.tanggal_akhir.substring(0, 10);
            const akhirDate = new Date(rawAkhir);
            const now = new Date();
            now.setHours(0,0,0,0);
            if (!isNaN(akhirDate.getTime())) {
                const diffTime = akhirDate - now;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                sisaHariText = diffDays >= 0 ? `Sisa ${diffDays} Hari` : `Terlewat ${Math.abs(diffDays)} Hari`;
            }
        }
        document.getElementById('infoTargetSisa').textContent = sisaHariText;
        document.getElementById('infoTargetSisa').style.color = '#D97706';

        if (formTandai) formTandai.action = '/ustadz/target/' + targetAktif.id + '/selesai';
        boxAktif.style.display = 'block';
        boxBelum.style.display = 'none';
    } else {
        boxAktif.style.display = 'none';
        boxBelum.style.display = 'block';
    }

    // Update tabel riwayat target siswa ini
    const riwayat = riwayatTargetMapData[id] || [];
    const tbody = document.getElementById('tbodyRiwayatTarget');
    if (tbody) {
        if (riwayat.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" class="text-center py-3 text-muted small">Belum ada riwayat penetapan target untuk siswa ini.</td></tr>`;
        } else {
            tbody.innerHTML = riwayat.map((tgt, idx) => {
                let badgeStatus = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 rounded-pill">Selesai</span>';
                if (tgt.status === 'Aktif') {
                    badgeStatus = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill">Aktif</span>';
                }
                const tglMulai = fmtTglID(tgt.tanggal_mulai);
                const tglAkhir = fmtTglID(tgt.tanggal_akhir);

                return `<tr>
                    <td class="ps-3 text-muted small">${idx + 1}</td>
                    <td><span class="fw-semibold text-dark">${tgt.surah_awal} &rarr; ${tgt.surah_akhir}</span></td>
                    <td><span class="text-secondary small">${tglMulai} s.d. ${tglAkhir}</span></td>
                    <td class="pe-3 text-center">${badgeStatus}</td>
                </tr>`;
            }).join('');
        }
    }

    // Perbarui label status setoran pada dropdown Batas Awal untuk santri yang dipilih
    updateLabelSetoranBatasAwal(id);
}

function batalPilihTarget() {
    santriTargetTerpilih = null;
    document.querySelectorAll('.target-siswa-card').forEach(card => card.classList.remove('aktif'));
    document.getElementById('targetEmptyState').style.display = 'block';
    document.getElementById('targetFormArea').style.display   = 'none';

    const form = document.getElementById('formTetapkanTarget');
    if (form) form.reset();
    document.getElementById('targetInputSiswaId').value = '';
    
    const selAkhir = document.getElementById('targetSurahAkhir');
    if (selAkhir) {
        selAkhir.querySelectorAll('option, optgroup').forEach(el => el.style.display = '');
        selAkhir.value = '';
    }

    // Reset label di dropdown Batas Awal kembali ke teks asli
    updateLabelSetoranBatasAwal(null);

    const errBox = document.getElementById('targetUrutanError');
    if (errBox) errBox.style.display = 'none';
    const boxR = document.getElementById('boxRingkasanTarget');
    if (boxR) boxR.style.display = 'none';
}

// ── Validasi Form Sebelum Disubmit ────────────────────────────────────
document.getElementById('formTetapkanTarget')?.addEventListener('submit', function (e) {
    const selAwal  = document.getElementById('targetSurahAwal');
    const selAkhir = document.getElementById('targetSurahAkhir');
    const optAwal  = selAwal?.options[selAwal.selectedIndex];
    const optAkhir = selAkhir?.options[selAkhir.selectedIndex];
    const errBox   = document.getElementById('targetUrutanError');

    if (!optAwal || !optAwal.value) {
        e.preventDefault();
        alert('Silakan tentukan Mulai Hafalan (Batas Awal) terlebih dahulu.');
        return false;
    }

    if (!optAkhir || !optAkhir.value) {
        e.preventDefault();
        alert('Silakan tentukan Batas Akhir Hafalan.');
        return false;
    }

    const idxAwal  = parseInt(optAwal.getAttribute('data-global-idx')  || '0', 10);
    const idxAkhir = parseInt(optAkhir.getAttribute('data-global-idx') || '0', 10);

    if (idxAkhir < idxAwal) {
        e.preventDefault();
        if (errBox) {
            errBox.style.display = 'block';
            errBox.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>Batas akhir tidak boleh mendahului urutan batas awal hafalan.';
        }
        return false;
    }
});

function fokuskanSantri(id) {
    const card = document.querySelector(`.target-siswa-card[data-id="${id}"]`);
    if (card) {
        card.click();
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

// ── Modal Edit & Hapus Target ─────────────────────────────────────────
function onEditSurahAwalChange() {
    const selAwal  = document.getElementById('editSurahAwal');
    const selAkhir = document.getElementById('editSurahAkhir');
    const errBox   = document.getElementById('editTargetUrutanError');
    if (!selAwal || !selAkhir) return;

    if (errBox) errBox.style.display = 'none';

    const optAwal = selAwal.options[selAwal.selectedIndex];
    if (!optAwal || !optAwal.value) {
        selAkhir.querySelectorAll('option, optgroup').forEach(el => el.style.display = '');
        return;
    }

    const minIdx = parseInt(optAwal.getAttribute('data-global-idx') || '0', 10);

    selAkhir.querySelectorAll('option[data-global-idx]').forEach(opt => {
        const idx = parseInt(opt.getAttribute('data-global-idx') || '0', 10);
        if (idx < minIdx) {
            opt.style.display = 'none';
            if (opt.selected) {
                opt.selected = false;
                selAkhir.value = '';
            }
        } else {
            opt.style.display = '';
        }
    });

    selAkhir.querySelectorAll('optgroup').forEach(grp => {
        const hasVisible = [...grp.querySelectorAll('option')].some(o => o.style.display !== 'none');
        grp.style.display = hasVisible ? '' : 'none';
    });
}

function openEditTargetModal(source) {
    let data = null;
    if (source instanceof HTMLElement) {
        data = {
            id: source.getAttribute('data-id'),
            nama_siswa: source.getAttribute('data-nama') || '-',
            surah_awal: source.getAttribute('data-surah-awal') || '',
            surah_akhir: source.getAttribute('data-surah-akhir') || '',
            tanggal_mulai: source.getAttribute('data-tanggal-mulai') || '',
            tanggal_akhir: source.getAttribute('data-tanggal-akhir') || '',
            status: source.getAttribute('data-status') || 'Aktif',
        };
    } else if (source && typeof source === 'object') {
        data = source;
    }

    if (!data || !data.id) return;

    document.getElementById('editTargetNamaSiswa').textContent = data.nama_siswa || '-';

    const formEdit = document.getElementById('formEditTarget');
    formEdit.action = `{{ url('/ustadz/target') }}/${data.id}`;

    const selAwal   = document.getElementById('editSurahAwal');
    const selAkhir  = document.getElementById('editSurahAkhir');
    const tglMulai  = document.getElementById('editTanggalMulai');
    const tglAkhir  = document.getElementById('editTanggalAkhir');
    const selStatus = document.getElementById('editStatusTarget');
    const errBox    = document.getElementById('editTargetUrutanError');

    if (errBox) errBox.style.display = 'none';

    selAwal.value = data.surah_awal || '';
    onEditSurahAwalChange();
    selAkhir.value = data.surah_akhir || '';

    tglMulai.value = String(data.tanggal_mulai || '').substring(0, 10);
    tglAkhir.value = String(data.tanggal_akhir || '').substring(0, 10);
    selStatus.value = (data.status === 'Aktif') ? 'Aktif' : 'Selesai';

    const modalEl = document.getElementById('modalEditTarget');
    if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}

function bukaEditTarget(targetId) {
    const siswaId = santriTargetTerpilih?.id || document.getElementById('targetInputSiswaId')?.value;
    if (!siswaId) return;

    let tgt = null;
    if (targetId === null || targetId === undefined) {
        tgt = targetAktifMapData[siswaId] || null;
    } else {
        const riwayat = riwayatTargetMapData[siswaId] || [];
        tgt = riwayat.find(t => Number(t.id) === Number(targetId)) || null;
        if (!tgt && targetAktifMapData[siswaId] && Number(targetAktifMapData[siswaId].id) === Number(targetId)) {
            tgt = targetAktifMapData[siswaId];
        }
    }

    if (!tgt) return;

    const namaSiswa = santriTargetTerpilih?.nama || document.getElementById('targetBadgeNama')?.textContent || '-';
    openEditTargetModal({
        id: tgt.id,
        nama_siswa: namaSiswa,
        surah_awal: tgt.surah_awal,
        surah_akhir: tgt.surah_akhir,
        tanggal_mulai: tgt.tanggal_mulai,
        tanggal_akhir: tgt.tanggal_akhir,
        status: tgt.status,
    });
}

// ── Custom Delete Confirmation Modal (Hapus Target) ─────────────────────
(function () {
    const modal = document.getElementById('deleteTargetModal');
    const form = document.getElementById('deleteTargetForm');
    const sasaranEl = document.getElementById('deleteTargetSasaran');
    const siswaEl = document.getElementById('deleteTargetSiswa');
    const cancelBtn = document.getElementById('deleteTargetCancelBtn');
    let lastTrigger = null;

    if (!modal || !form || !sasaranEl || !siswaEl || !cancelBtn) {
        return;
    }

    function openDeleteModal(trigger) {
        const deleteUrl = trigger.getAttribute('data-delete-url');
        const targetSasaran = trigger.getAttribute('data-target-sasaran') || '';
        const siswaName = trigger.getAttribute('data-siswa-name') || '';

        if (!deleteUrl) {
            return;
        }

        lastTrigger = trigger;
        form.setAttribute('action', deleteUrl);
        sasaranEl.textContent = targetSasaran;
        siswaEl.textContent = siswaName;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        cancelBtn.focus();
    }

    function closeDeleteModal() {
        if (!modal.classList.contains('is-open')) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    }

    document.querySelectorAll('.js-delete-target-btn').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            openDeleteModal(button);
        });
    });

    cancelBtn.addEventListener('click', closeDeleteModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeDeleteModal();
        }
    });
})();

document.getElementById('formEditTarget')?.addEventListener('submit', function (e) {
    const selAwal  = document.getElementById('editSurahAwal');
    const selAkhir = document.getElementById('editSurahAkhir');
    const optAwal  = selAwal?.options[selAwal.selectedIndex];
    const optAkhir = selAkhir?.options[selAkhir.selectedIndex];
    const errBox   = document.getElementById('editTargetUrutanError');

    if (!optAwal || !optAwal.value || !optAkhir || !optAkhir.value) {
        return;
    }

    const idxAwal  = parseInt(optAwal.getAttribute('data-global-idx')  || '0', 10);
    const idxAkhir = parseInt(optAkhir.getAttribute('data-global-idx') || '0', 10);

    if (idxAkhir < idxAwal) {
        e.preventDefault();
        if (errBox) {
            errBox.style.display = 'block';
            errBox.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>Batas akhir tidak boleh mendahului urutan batas awal hafalan.';
        }
        return false;
    }
});

// ── Pencarian Real-Time Siswa di Panel Kiri ───────────────────────────
document.getElementById('cariSantriTarget')?.addEventListener('input', function () {
    const val = this.value.trim().toLowerCase();
    document.querySelectorAll('.target-siswa-card').forEach(card => {
        const nama = (card.getAttribute('data-nama') || '').toLowerCase();
        const nis  = (card.getAttribute('data-nis')  || '').toLowerCase();
        card.style.display = (nama.includes(val) || nis.includes(val)) ? 'flex' : 'none';
    });
});

// ── Auto-pilih siswa awal jika ada siswa_id di URL ───────────────────
@if($selectedSiswa)
window.addEventListener('DOMContentLoaded', () => {
    const cardAktif = document.querySelector('.target-siswa-card[data-id="{{ $selectedSiswa->id }}"]');
    if (cardAktif) {
        cardAktif.click();
    }
});
@endif
</script>
@endsection
