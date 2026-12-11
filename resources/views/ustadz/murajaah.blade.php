@extends('layouts.ustadz', ['title' => 'Evaluasi Murajaah'])

@section('breadcrumb', 'Murajaah')

@section('styles')
<style>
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
            <div class="fw-semibold mb-1">Gagal menyimpan evaluasi murajaah:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ── Header Banner ──────────────────────────────────────────────────── --}}
<div class="mb-4">
    <h2 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #1E293B; font-size: 1.65rem;">
        <i class="bi bi-arrow-repeat" style="color:#0f172a; font-size:1.4rem;"></i>Evaluasi Murajaah Siswa
    </h2>
    <p class="text-muted small mb-0">Uji dan perkuat hafalan lama siswa binaan agar tetap mutqin dan terjaga kelancarannya.</p>
</div>

{{-- ── Layout 2 Kolom (Identik dengan Tab Hafalan & RPLBO) ─────────────── --}}
<div class="hafalan-layout">

    {{-- ══ PANEL KIRI: DAFTAR PILIH SISWA ══════════════════════════════════ --}}
    <section class="hafalan-panel hafalan-panel-siswa" aria-label="Pilih siswa murajaah">
        <h2 class="hafalan-panel-title">
            <i class="bi bi-person"></i>
            <span>Pilih Siswa ({{ $santriList->count() }})</span>
        </h2>
        @if($halaqahList->count() > 1)
        <div class="mb-2">
            <select class="form-select form-select-sm"
                    style="border-color:#E2E8F0; border-radius:8px; font-size:.8rem;"
                    onchange="window.location.href='{{ route('ustadz.murajaah.index') }}?halaqah_id='+this.value">
                <option value="">Semua Halaqah ({{ $halaqahList->count() }})</option>
                @foreach($halaqahList as $hl)
                    <option value="{{ $hl->id }}" {{ $selectedHalaqahId == $hl->id ? 'selected' : '' }}>
                        {{ $hl->nama_halaqah }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="hafalan-search-wrap">
            <i class="bi bi-search"></i>
            <input type="search" id="searchMurajaahSiswa" placeholder="Cari nama atau NIS..." autocomplete="off">
        </div>
        <div id="listMurajaahSiswa">
            @forelse($santriList as $s)
                @php
                    $kata = explode(' ', trim($s->nama_lengkap));
                    $inisial = strtoupper(substr($kata[0], 0, 1));
                    if (isset($kata[1])) $inisial .= strtoupper(substr($kata[1], 0, 1));
                @endphp
                <button type="button"
                        class="hafalan-siswa-card"
                        data-id="{{ $s->id }}"
                        data-nama="{{ $s->nama_lengkap }}"
                        data-nis="{{ $s->nip_nis }}"
                        data-inisial="{{ $inisial }}"
                        data-search-nama="{{ strtolower($s->nama_lengkap) }}"
                        data-search-nis="{{ strtolower($s->nip_nis) }}"
                        onclick="pilihSantriMurajaah(this)">
                    <span class="hafalan-avatar" aria-hidden="true">{{ $inisial }}</span>
                    <span class="hafalan-siswa-meta">
                        <span class="hafalan-siswa-nama text-truncate">{{ $s->nama_lengkap }}</span>
                        <span class="hafalan-siswa-nis">NIS: {{ $s->nip_nis }}
                            @if($halaqahList->count() > 1 && $s->halaqah)
                                &bull; <span style="color:#0D7377;">{{ $s->halaqah->nama_halaqah }}</span>
                            @endif
                        </span>
                    </span>
                </button>
            @empty
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-people" style="font-size:2rem;opacity:.35;"></i>
                    <p class="mt-2 mb-0">Belum ada siswa di halaqah Anda.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ══ PANEL KANAN: RIWAYAT SETORAN & EVALUASI MURAJAAH ══════════════ --}}
    <section class="hafalan-panel hafalan-panel-surah" aria-label="Riwayat setoran dan evaluasi murajaah" id="panelKananMurajaah">

        {{-- State kosong --}}
        <div id="murajaahEmpty" class="hafalan-empty">
            <p>Pilih siswa di panel kiri untuk melihat riwayat setoran dan menambahkan evaluasi murajaah.</p>
        </div>

        {{-- State aktif (muncul setelah siswa dipilih) --}}
        <div id="murajaahRiwayatArea" hidden>

            {{-- Header panel kanan --}}
            <div class="hafalan-surah-head">
                <div>
                    <h2>Riwayat Setoran &amp; Evaluasi Murajaah</h2>
                    <p>Pilih baris setoran untuk memperbaiki kualitas hafalan melalui murajaah</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="hafalan-santri-pill" id="badgeSantriMurajaah">Siswa: –</span>
                    <button type="button"
                            class="btn btn-sm text-white fw-semibold px-3 py-1 rounded-pill shadow-sm"
                            style="background:#11756D; font-size:12px; line-height:1.5;"
                            onclick="openModalMurajaahBebas()">
                        <i class="bi bi-journal-plus me-1"></i>Murajaah Mandiri
                    </button>
                </div>
            </div>

            {{-- Tabel 1: Riwayat Setoran yang bisa di-evaluasi --}}
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold" style="font-size:14px; color:#1E293B;">
                        <i class="bi bi-list-check me-1" style="color:#11756D;"></i>Daftar Setoran Santri
                    </span>
                    <span class="text-muted" style="font-size:12px;" id="infoJumlahSetoran">Menampilkan 0 setoran</span>
                </div>
                <div class="table-responsive w-100" style="max-height: 320px; overflow-x: auto; overflow-y: auto; border: 1px solid #F1F5F9; border-radius: 10px;">
                    <table class="hafalan-table mb-0">
                        <thead style="position: sticky; top: 0; background: #FFFFFF; z-index: 2;">
                            <tr>
                                <th style="width:110px;">Tanggal</th>
                                <th style="min-width:160px;">Nama Surah</th>
                                <th style="width:140px;">Rentang Ayat</th>
                                <th style="width:150px;">Kualitas Setor</th>
                                <th class="col-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelSetoranMurajaah">
                            <tr><td colspan="5" class="text-center text-muted small py-3">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end align-items-center mt-2" style="font-size:12px; color:#94A3B8;">
                    <span>Tekan tombol <strong style="color:#11756D;">+</strong> pada baris setoran untuk mengevaluasi murajaah</span>
                </div>
            </div>

            {{-- Tabel 2: Riwayat Hasil Evaluasi Murajaah --}}
            <div class="pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold" style="font-size:14px; color:#1E293B;">
                        <i class="bi bi-patch-check-fill me-1" style="color:#11756D;"></i>Riwayat Hasil Evaluasi Murajaah
                    </span>
                    <span class="text-muted" style="font-size:12px;" id="labelJmlMurajaah">(0 evaluasi)</span>
                </div>
                <div class="table-responsive w-100" style="max-height: 260px; overflow-x: auto; overflow-y: auto; border: 1px solid #E2E8F0; border-radius: 10px;">
                    <table class="hafalan-table mb-0">
                        <thead style="position: sticky; top: 0; background: #FFFFFF; z-index: 2;">
                            <tr>
                                <th style="width:40px;">No</th>
                                <th style="width:110px;">Tanggal</th>
                                <th style="min-width:130px;">Surah</th>
                                <th style="width:90px;">Ayat</th>
                                <th style="width:150px;">Hasil Evaluasi</th>
                                <th style="width:120px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelRiwayatMurajaah">
                            <tr><td colspan="6" class="text-center text-muted small py-3">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /murajaahRiwayatArea --}}
    </section>

</div>{{-- /hafalan-layout --}}

{{-- ══ MODAL: LEMBAR EVALUASI MURAJAAH (dari baris setoran) ════════════════ --}}
<div class="modal fade" id="modalEvaluasiMurajaah" tabindex="-1" aria-labelledby="modalEvaluasiMurajaahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form method="POST" action="{{ route('ustadz.murajaah.store') }}">
                @csrf
                <input type="hidden" name="siswa_id" id="modalMurajaahSiswaId">
                <input type="hidden" name="setoran_id" id="modalSetoranId">

                {{-- Header Gradient Elegan --}}
                <div class="modal-header border-0 text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #0A2E2B 0%, #11756D 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                            <i class="bi bi-patch-check fs-4 text-warning"></i>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark fw-bold px-2 py-0.5 mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                EVALUASI PENGUATAN HAFALAN
                            </span>
                            <h5 class="modal-title fw-bold mb-0 text-white" id="modalEvaluasiMurajaahLabel">
                                Lembar Evaluasi Murajaah
                            </h5>
                            <div class="small text-white-50 mt-0.5">
                                Santri: <span id="modalNamaSantriMurajaah" class="fw-semibold text-white">-</span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    {{-- Nama Surah (read-only dari baris setoran) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nama Surah <span class="text-danger">*</span></label>
                        <input type="text" name="surah" id="modalSurah" class="form-control"
                               readonly
                               style="background:#F1F5F9; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Rentang Ayat (read-only, diisi otomatis) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Rentang Ayat</label>
                        <input type="text" name="ayat_range" id="modalAyatRange" class="form-control"
                               readonly
                               style="background:#F1F5F9; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Nilai Murajaah --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nilai Murajaah (0–100) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai_murajaah" id="modalNilaiMurajaah" class="form-control"
                               value="80" min="0" max="100" required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Tanggal Murajaah --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Tanggal Evaluasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_murajaah" id="modalTanggalMurajaah" class="form-control"
                               value="{{ date('Y-m-d') }}" required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Catatan Ustadz --}}
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Catatan Ustadz (Opsional)</label>
                        <textarea name="catatan" id="modalCatatanSetor" rows="3" class="form-control"
                                  placeholder="Catatan makhraj, tajwid, kelancaran sambungan ayat..."
                                  style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; font-size:13.5px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 bg-light border-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold ms-auto"
                            style="background:#11756D;">
                        <i class="bi bi-save me-1"></i>Simpan Evaluasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ CUSTOM DELETE CONFIRMATION MODAL: HAPUS EVALUASI MURAJAAH ═══════════ --}}
<div id="deleteMurajaahModal"
     class="delete-modal-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="deleteMurajaahTitle"
     aria-describedby="deleteMurajaahDesc"
     aria-hidden="true">
    <div class="delete-modal-card">
        <div class="delete-modal-icon" aria-hidden="true">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>

        <h3 id="deleteMurajaahTitle" class="delete-modal-title">
            Hapus Evaluasi Murajaah?
        </h3>

        <p id="deleteMurajaahDesc" class="delete-modal-text">
            Anda yakin menghapus catatan evaluasi murajaah untuk <strong id="deleteMurajaahInfo" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteMurajaahForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="delete-modal-actions">
                <button type="button"
                        id="deleteMurajaahCancelBtn"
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

{{-- ══ MODAL: DETAIL EVALUASI MURAJAAH ══════════════════════════════════════ --}}
<div class="modal fade" id="modalDetailMurajaah" tabindex="-1" aria-labelledby="modalDetailMurajaahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4"
                 style="background: linear-gradient(135deg, #064E3B 0%, #047857 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                        <i class="bi bi-patch-check-fill fs-4 text-white"></i>
                    </div>
                    <div>
                        <span class="badge fw-bold px-2 py-0.5 mb-1"
                              style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.65rem; letter-spacing:0.5px;">
                            DETAIL EVALUASI MURAJAAH
                        </span>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="modalDetailMurajaahLabel">Informasi Murajaah</h5>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <dl class="row g-0 mb-0" style="font-size:13.5px;">
                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Nama Siswa</dt>
                    <dd class="col-7 fw-bold text-dark py-2 border-bottom mb-0" id="detailMurajaahNama">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">NIS</dt>
                    <dd class="col-7 fw-semibold text-secondary py-2 border-bottom mb-0" id="detailMurajaahNis">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Tanggal Evaluasi</dt>
                    <dd class="col-7 py-2 border-bottom mb-0" id="detailMurajaahTanggal">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Surah</dt>
                    <dd class="col-7 fw-bold text-dark py-2 border-bottom mb-0" id="detailMurajaahSurah">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Ayat</dt>
                    <dd class="col-7 py-2 border-bottom mb-0" id="detailMurajaahAyat">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Hasil Evaluasi</dt>
                    <dd class="col-7 py-2 border-bottom mb-0" id="detailMurajaahNilai">–</dd>

                    <dt class="col-5 text-muted fw-semibold py-2">Catatan Ustadz</dt>
                    <dd class="col-7 py-2 mb-0 text-muted" id="detailMurajaahCatatan">–</dd>
                </dl>
            </div>
            <div class="modal-footer px-4 py-3 bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══ MODAL: EDIT EVALUASI MURAJAAH ════════════════════════════════════════ --}}
<div class="modal fade" id="modalEditMurajaah" tabindex="-1" aria-labelledby="modalEditMurajaahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="formEditMurajaah" method="POST" action="#">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #1E3A5F 0%, #2563EB 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                            <i class="bi bi-pencil-square fs-4 text-white"></i>
                        </div>
                        <div>
                            <span class="badge fw-bold px-2 py-0.5 mb-1"
                                  style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.65rem; letter-spacing:0.5px;">
                                EDIT EVALUASI MURAJAAH
                            </span>
                            <h5 class="modal-title fw-bold mb-0 text-white" id="modalEditMurajaahLabel">
                                Perbarui Evaluasi Murajaah
                            </h5>
                            <div class="small text-white-50 mt-0.5">
                                Santri: <span id="editMurajaahNamaSiswa" class="fw-semibold text-white">-</span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    {{-- Surah & Rentang (readonly, hanya informasi) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Surah &amp; Rentang Ayat</label>
                        <input type="text" id="editMurajaahSurahInfo" class="form-control" readonly
                               style="background:#F1F5F9; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Rentang Ayat (dapat diedit) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Rentang Ayat (Opsional)</label>
                        <input type="text" name="ayat_range" id="editMurajaahAyatRange" class="form-control"
                               placeholder="Contoh: Ayat 1–11"
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Nilai Murajaah --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nilai Murajaah (0–100) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai_murajaah" id="editMurajaahNilai" class="form-control"
                               min="0" max="100" required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Tanggal Evaluasi --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Tanggal Evaluasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_murajaah" id="editMurajaahTanggal" class="form-control"
                               required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Catatan Ustadz --}}
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Catatan Ustadz (Opsional)</label>
                        <textarea name="catatan" id="editMurajaahCatatan" rows="3" class="form-control"
                                  placeholder="Catatan makhraj, tajwid, kelancaran sambungan ayat..."
                                  style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; font-size:13.5px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 bg-light border-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold ms-auto"
                            style="background:#2563EB;">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ MODAL: MURAJAAH MANDIRI ═══════════════════════════════════════════════ --}}
<div class="modal fade" id="modalMurajaahMandiri" tabindex="-1" aria-labelledby="modalMurajaahMandiriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form method="POST" action="{{ route('ustadz.murajaah.store') }}">
                @csrf
                {{-- Jalur B: setoran_id kosong, siswa_id + surah + ayat_awal/akhir diisi --}}
                <input type="hidden" name="siswa_id" id="mandiriSiswaId">

                {{-- Header --}}
                <div class="modal-header border-0 text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #0A2E2B 0%, #11756D 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                            <i class="bi bi-journal-plus fs-4 text-warning"></i>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark fw-bold px-2 py-0.5 mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                MURAJAAH MANDIRI
                            </span>
                            <h5 class="modal-title fw-bold mb-0 text-white" id="modalMurajaahMandiriLabel">
                                Evaluasi Murajaah Mandiri
                            </h5>
                            <div class="small text-white-50 mt-0.5">
                                Santri: <span id="mandiriNamaSantri" class="fw-semibold text-white">-</span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">

                    {{-- Notice belum ada setoran --}}
                    <div id="mandiriNoticeKosong" class="alert alert-warning small py-2 mb-3" style="display:none;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Siswa belum memiliki setoran hafalan. Murajaah Mandiri tidak dapat dilakukan.
                    </div>

                    {{-- Dropdown Surah dari setoran siswa --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">
                            Nama Surah <span class="text-danger">*</span>
                            <span class="text-muted fw-normal">(hanya surah yang sudah disetor)</span>
                        </label>
                        <select name="surah" id="mandiriSurah" class="form-select" required
                                style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;"
                                onchange="onMandiriSurahChange()">
                            <option value="" disabled selected>-- Pilih Surah yang Sudah Disetor --</option>
                        </select>
                    </div>

                    {{-- Rentang Ayat: Dari Ayat & Sampai Ayat --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">
                                Dari Ayat <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="ayat_awal" id="mandiriAyatAwal" class="form-control"
                                   min="1" max="999" required
                                   style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">
                                Sampai Ayat <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="ayat_akhir" id="mandiriAyatAkhir" class="form-control"
                                   min="1" max="999" required
                                   style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                        </div>
                    </div>
                    <div class="text-muted small mb-3" id="mandiriInfoRentang" style="font-size:12px; display:none;">
                        <i class="bi bi-info-circle me-1"></i>
                        Rentang yang bisa dievaluasi: Ayat <span id="mandiriInfoMin">?</span>–<span id="mandiriInfoMax">?</span>
                        (sesuai setoran hafalan siswa)
                    </div>

                    {{-- Nilai Murajaah --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nilai Murajaah (0–100) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai_murajaah" id="mandiriNilai" class="form-control"
                               value="80" min="0" max="100" required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Tanggal Evaluasi --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Tanggal Evaluasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_murajaah" id="mandiriTanggal" class="form-control"
                               value="{{ date('Y-m-d') }}" required
                               style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                    </div>

                    {{-- Catatan Ustadz --}}
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Catatan Ustadz (Opsional)</label>
                        <textarea name="catatan" id="mandiriCatatan" rows="3" class="form-control"
                                  placeholder="Catatan makhraj, tajwid, kelancaran sambungan ayat..."
                                  style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; font-size:13.5px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 bg-light border-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" id="mandiriBtnSimpan" class="btn text-white rounded-pill px-4 fw-bold ms-auto"
                            style="background:#11756D;">
                        <i class="bi bi-save me-1"></i>Simpan Murajaah Mandiri
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// ── Data dari DB (di-encode controller) ─────────────────────────────────────
const SETORAN_PER_SISWA      = @json($setoranPerSiswa);
const MURAJAAH_PER_SISWA     = @json($murajaahPerSiswa);
const SURAH_SETORAN_PER_SISWA = @json($surahSetoranPerSiswa);

// ── State aktif ──────────────────────────────────────────────────────────────
let aktivSiswaId = null;

// ── Helper: format tanggal ───────────────────────────────────────────────────
function fmtTgl(str) {
    if (!str) return '-';
    const d = new Date(str);
    if (isNaN(d)) return str;
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}

// ── Helper: badge nilai/indeks ───────────────────────────────────────────────
function badgeNilai(nilai) {
    const n = parseInt(nilai);
    if (isNaN(n)) return `<span class="hafalan-badge hafalan-badge-belum">${nilai || '-'}</span>`;
    if (n >= 80) return `<span class="hafalan-badge hafalan-badge-selesai"><i class="bi bi-check-circle-fill me-1"></i>A (${n})</span>`;
    if (n >= 75) return `<span class="hafalan-badge hafalan-badge-selesai"><i class="bi bi-check-circle-fill me-1"></i>AB (${n})</span>`;
    if (n >= 65) return `<span class="hafalan-badge hafalan-badge-berjalan"><i class="bi bi-clock-history me-1"></i>B (${n})</span>`;
    if (n >= 60) return `<span class="hafalan-badge hafalan-badge-berjalan"><i class="bi bi-clock-history me-1"></i>BC (${n})</span>`;
    if (n >= 55) return `<span class="hafalan-badge" style="background:#FEF9C3; color:#B45309;"><i class="bi bi-dash-circle me-1"></i>C (${n})</span>`;
    if (n >= 50) return `<span class="hafalan-badge" style="background:#FEE2E2; color:#B91C1C;"><i class="bi bi-x-circle-fill me-1"></i>D (${n})</span>`;
    return `<span class="hafalan-badge" style="background:#FEE2E2; color:#B91C1C;"><i class="bi bi-x-circle-fill me-1"></i>E (${n})</span>`;
}

// ── Pilih santri ─────────────────────────────────────────────────────────────
function pilihSantriMurajaah(btn) {
    // Hapus highlight lama
    document.querySelectorAll('#listMurajaahSiswa .hafalan-siswa-card').forEach(c => {
        c.classList.remove('aktif', 'active');
    });

    // Highlight yang dipilih
    btn.classList.add('aktif', 'active');

    const id      = parseInt(btn.dataset.id);
    const nama    = btn.dataset.nama;
    aktivSiswaId  = id;

    // Update header panel kanan
    document.getElementById('badgeSantriMurajaah').textContent = 'Siswa: ' + nama;

    // Render tabel setoran & riwayat murajaah
    renderTabelSetoran(id);
    renderTabelMurajaah(id);

    // Tampilkan panel kanan (sembunyikan empty state tanpa konflik CSS)
    document.getElementById('murajaahEmpty').hidden       = true;
    document.getElementById('murajaahRiwayatArea').hidden = false;
}

// ── Render tabel setoran yang bisa di-murajaah ───────────────────────────────
function renderTabelSetoran(siswaId) {
    const tbody  = document.getElementById('tabelSetoranMurajaah');
    const label  = document.getElementById('infoJumlahSetoran');
    const list   = SETORAN_PER_SISWA[siswaId] ?? [];
    label.textContent = `Menampilkan ${list.length} setoran`;

    if (!list.length) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted small py-4">
            <i class="bi bi-inbox" style="font-size:1.75rem;opacity:.35;"></i>
            <div class="mt-2">Belum ada setoran hafalan untuk siswa ini.</div>
        </td></tr>`;
        return;
    }

    tbody.innerHTML = list.map((s, i) => {
        const ayat = `Ayat ${s.ayat_awal}–${s.ayat_akhir}`;
        return `<tr>
            <td style="color:#64748B; font-size:13px;">${fmtTgl(s.tanggal_setor)}</td>
            <td>
                <span class="fw-bold text-dark" style="font-size:13.5px;">${s.surah ?? '-'}</span>
            </td>
            <td style="color:#64748B; font-size:13px;">${ayat}</td>
            <td>${badgeNilai(s.nilai_hafalan ?? '-')}</td>
            <td class="col-aksi">
                <button type="button" class="btn-setoran-plus"
                        title="Evaluasi Murajaah ${s.surah}"
                        onclick="openModalEvaluasiSetoran(${s.id ?? 0}, '${(s.surah ?? '').replace(/'/g,"\\'")}', '${ayat.replace(/'/g,"\\'")}')">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
}

// ── Render tabel riwayat hasil evaluasi murajaah ─────────────────────────────
function renderTabelMurajaah(siswaId) {
    const tbody = document.getElementById('tabelRiwayatMurajaah');
    const label = document.getElementById('labelJmlMurajaah');
    const list  = MURAJAAH_PER_SISWA[siswaId] ?? [];
    label.textContent = `(${list.length} evaluasi)`;

    if (!list.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted small py-4">
            <i class="bi bi-journal-x" style="font-size:1.75rem;opacity:.35;"></i>
            <div class="mt-2">Belum ada catatan evaluasi murajaah untuk siswa ini.</div>
        </td></tr>`;
        return;
    }

    // Ambil nama & NIS siswa aktif untuk modal detail
    const siswaCard = document.querySelector(`#listMurajaahSiswa .hafalan-siswa-card[data-id="${siswaId}"]`);
    const namaSiswa = siswaCard ? siswaCard.dataset.nama : 'Siswa';
    const nisSiswa  = siswaCard ? (siswaCard.dataset.nis || '–') : '–';

    tbody.innerHTML = list.map((m, i) => {
        // Fallback surah
        const surahNama = m.surah || m.setoran?.surah || '-';

        // Ayat murni: ekstrak angka dari ayat_range (misal "Ayat 9–11" → "9–11")
        // atau ambil dari setoran relasi
        let ayatDisplay = '–';
        if (m.ayat_range) {
            ayatDisplay = m.ayat_range.replace(/^Ayat\s*/i, '');
        } else if (m.setoran?.ayat_awal != null && m.setoran?.ayat_akhir != null) {
            ayatDisplay = m.setoran.ayat_awal === m.setoran.ayat_akhir
                ? String(m.setoran.ayat_awal)
                : `${m.setoran.ayat_awal}–${m.setoran.ayat_akhir}`;
        }

        const tglIso = m.tanggal_murajaah
            ? String(m.tanggal_murajaah).substring(0, 10)
            : new Date().toISOString().slice(0, 10);

        const surahDisplay    = m.ayat_range
            ? `${surahNama} (${m.ayat_range})`
            : surahNama;
        const escapedSurahDisplay = surahDisplay.replace(/'/g, "\\'").replace(/"/g, '&quot;');
        const escapedNama         = namaSiswa.replace(/'/g, "\\'");
        const escapedNis          = nisSiswa.replace(/'/g, "\\'");
        const escapedAyatRange    = (m.ayat_range || '').replace(/'/g, "\\'");
        const escapedCatatan      = (m.catatan || '').replace(/'/g, "\\'").replace(/\n/g, '\\n');
        const escapedSurah        = surahNama.replace(/'/g, "\\'");

        const escAttr = (val) => String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
        const deleteUrl = '{{ route("ustadz.murajaah.destroy", ":id") }}'.replace(':id', m.id);

        return `<tr>
            <td style="color:#94A3B8; font-size:13px;">${i + 1}.</td>
            <td style="color:#64748B; font-size:13px;">${fmtTgl(m.tanggal_murajaah)}</td>
            <td class="fw-semibold text-dark" style="font-size:13px;">${surahNama !== '-' ? surahNama : '–'}</td>
            <td style="color:#64748B; font-size:13px;">${ayatDisplay}</td>
            <td>${badgeNilai(m.nilai_murajaah ?? '-')}</td>
            <td class="text-center text-nowrap">
                <div class="d-inline-flex gap-1 align-items-center justify-content-center">
                    <button type="button"
                            class="btn btn-sm rounded-pill px-2 py-0.5 fw-semibold"
                            style="background:#ECFDF5; color:#065F46; border:1px solid #6EE7B7; font-size:11.5px;"
                            onclick="openDetailMurajaah('${escapedNama}', '${escapedNis}', '${tglIso}', '${escapedSurah}', '${ayatDisplay}', ${m.nilai_murajaah ?? 0}, '${escapedCatatan}')">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button type="button"
                            class="btn btn-sm rounded-pill px-2 py-1"
                            style="background:#EFF6FF; color:#2563EB; border:1px solid #BFDBFE; font-size:11px;"
                            title="Edit Evaluasi" aria-label="Edit Evaluasi"
                            onclick="openEditMurajaah(${m.id}, '${escapedNama}', '${escapedSurahDisplay}', '${escapedAyatRange}', ${m.nilai_murajaah ?? 80}, '${tglIso}', '${escapedCatatan}')">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <button type="button"
                            class="btn btn-sm rounded-pill px-2 py-1 js-delete-murajaah-btn"
                            style="background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; font-size:11px;"
                            title="Hapus Evaluasi" aria-label="Hapus Evaluasi"
                            data-delete-url="${deleteUrl}"
                            data-surah="${escAttr(surahNama)}"
                            data-ayat-range="${escAttr(ayatDisplay)}">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

// ── Buka Modal Edit Murajaah ─────────────────────────────────────────────────
function openEditMurajaah(murajaahId, namaSiswa, surahDisplay, ayatRange, nilai, tanggal, catatan) {
    const baseUrl = '{{ url("ustadz/murajaah") }}';
    document.getElementById('formEditMurajaah').action = `${baseUrl}/${murajaahId}`;
    document.getElementById('editMurajaahNamaSiswa').textContent  = namaSiswa;
    document.getElementById('editMurajaahSurahInfo').value        = surahDisplay;
    document.getElementById('editMurajaahAyatRange').value        = ayatRange;
    document.getElementById('editMurajaahNilai').value            = nilai;
    document.getElementById('editMurajaahTanggal').value          = tanggal;
    document.getElementById('editMurajaahCatatan').value          = catatan.replace(/\\n/g, '\n');

    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditMurajaah')).show();
}

// ── Buka Modal Detail Murajaah ───────────────────────────────────────────────
function openDetailMurajaah(nama, nis, tanggal, surah, ayat, nilai, catatan) {
    const n = parseInt(nilai);
    let predikat = '–';
    if (!isNaN(n)) {
        if (n >= 80) predikat = `A (${n})`;
        else if (n >= 75) predikat = `AB (${n})`;
        else if (n >= 65) predikat = `B (${n})`;
        else if (n >= 60) predikat = `BC (${n})`;
        else if (n >= 55) predikat = `C (${n})`;
        else if (n >= 50) predikat = `D (${n})`;
        else predikat = `E (${n})`;
    }

    document.getElementById('detailMurajaahNama').textContent    = nama || '–';
    document.getElementById('detailMurajaahNis').textContent     = nis  || '–';
    document.getElementById('detailMurajaahTanggal').textContent = tanggal || '–';
    document.getElementById('detailMurajaahSurah').textContent   = surah || '–';
    document.getElementById('detailMurajaahAyat').textContent    = ayat  || '–';
    document.getElementById('detailMurajaahNilai').textContent   = predikat;
    document.getElementById('detailMurajaahCatatan').textContent = catatan ? catatan.replace(/\\n/g, '\n') : '–';

    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailMurajaah')).show();
}

// ── Custom Delete Confirmation Modal (Hapus Murajaah) ────────────────────────
(function () {
    const modal = document.getElementById('deleteMurajaahModal');
    const form = document.getElementById('deleteMurajaahForm');
    const infoEl = document.getElementById('deleteMurajaahInfo');
    const cancelBtn = document.getElementById('deleteMurajaahCancelBtn');
    let lastTrigger = null;

    if (!modal || !form || !infoEl || !cancelBtn) {
        return;
    }

    function openDeleteModal(trigger) {
        const deleteUrl = trigger.getAttribute('data-delete-url');
        const surah = trigger.getAttribute('data-surah') || '';
        const ayatRange = trigger.getAttribute('data-ayat-range') || '';

        if (!deleteUrl) {
            return;
        }

        lastTrigger = trigger;
        form.setAttribute('action', deleteUrl);
        infoEl.textContent = (ayatRange && ayatRange !== '–')
            ? `${surah} (Ayat ${ayatRange})`
            : surah;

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

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.js-delete-murajaah-btn');
        if (button) {
            openDeleteModal(button);
        }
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

// ── Buka modal dari baris setoran (Jalur A) ───────────────────────────────────
function openModalEvaluasiSetoran(setoranId, surah, ayatRange) {
    document.getElementById('modalSetoranId').value         = setoranId;
    document.getElementById('modalSurah').value             = surah;
    document.getElementById('modalAyatRange').value         = ayatRange;
    document.getElementById('modalMurajaahSiswaId').value   = aktivSiswaId ?? '';
    document.getElementById('modalNilaiMurajaah').value     = 80;
    document.getElementById('modalTanggalMurajaah').value   = new Date().toISOString().slice(0, 10);

    const siswaCard = document.querySelector(`#listMurajaahSiswa .hafalan-siswa-card[data-id="${aktivSiswaId}"]`);
    const namaSiswa = siswaCard ? siswaCard.dataset.nama : 'Siswa';
    document.getElementById('modalNamaSantriMurajaah').textContent = namaSiswa;

    const catatan = document.getElementById('modalCatatanSetor');
    if (catatan) { catatan.value = ''; }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEvaluasiMurajaah')).show();
}

// ── Buka modal Murajaah Mandiri (Jalur B) ────────────────────────────────────
function openModalMurajaahBebas() {
    const siswaId = aktivSiswaId;
    document.getElementById('mandiriSiswaId').value = siswaId ?? '';
    document.getElementById('mandiriNilai').value   = 80;
    document.getElementById('mandiriTanggal').value = new Date().toISOString().slice(0, 10);
    document.getElementById('mandiriCatatan').value = '';

    const siswaCard = document.querySelector(`#listMurajaahSiswa .hafalan-siswa-card[data-id="${siswaId}"]`);
    const namaSiswa = siswaCard ? siswaCard.dataset.nama : 'Siswa';
    document.getElementById('mandiriNamaSantri').textContent = namaSiswa;

    // Isi dropdown surah dari data setoran siswa ini
    const surahList = (siswaId && SURAH_SETORAN_PER_SISWA[siswaId])
        ? Object.values(SURAH_SETORAN_PER_SISWA[siswaId])
        : [];

    const sel     = document.getElementById('mandiriSurah');
    const notice  = document.getElementById('mandiriNoticeKosong');
    const btnSave = document.getElementById('mandiriBtnSimpan');

    // Reset dropdown
    sel.innerHTML = '<option value="" disabled selected>-- Pilih Surah yang Sudah Disetor --</option>';

    if (!surahList.length) {
        notice.style.display  = '';
        btnSave.disabled      = true;
        sel.disabled          = true;
    } else {
        notice.style.display  = 'none';
        btnSave.disabled      = false;
        sel.disabled          = false;

        surahList.forEach(item => {
            const opt = document.createElement('option');
            opt.value              = item.surah;
            opt.textContent        = `${item.surah} (Ayat ${item.min_ayat}–${item.max_ayat})`;
            opt.dataset.minAyat    = item.min_ayat;
            opt.dataset.maxAyat    = item.max_ayat;
            sel.appendChild(opt);
        });
    }

    // Reset ayat & info
    document.getElementById('mandiriAyatAwal').value  = '';
    document.getElementById('mandiriAyatAkhir').value = '';
    document.getElementById('mandiriInfoRentang').style.display = 'none';

    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMurajaahMandiri')).show();
}

// ── Handler: saat surah mandiri dipilih → isi batas ayat otomatis ────────────
function onMandiriSurahChange() {
    const sel     = document.getElementById('mandiriSurah');
    const selOpt  = sel.options[sel.selectedIndex];
    if (!selOpt || !selOpt.value) { return; }

    const minAyat = parseInt(selOpt.dataset.minAyat || '1', 10);
    const maxAyat = parseInt(selOpt.dataset.maxAyat || '1', 10);

    const inputAwal  = document.getElementById('mandiriAyatAwal');
    const inputAkhir = document.getElementById('mandiriAyatAkhir');

    inputAwal.value = minAyat;
    inputAwal.min   = minAyat;
    inputAwal.max   = maxAyat;

    inputAkhir.value = maxAyat;
    inputAkhir.min   = minAyat;
    inputAkhir.max   = maxAyat;

    // Tampilkan keterangan rentang
    const info = document.getElementById('mandiriInfoRentang');
    document.getElementById('mandiriInfoMin').textContent = minAyat;
    document.getElementById('mandiriInfoMax').textContent = maxAyat;
    info.style.display = '';
}

// ── Filter pencarian panel kiri ──────────────────────────────────────────────
document.getElementById('searchMurajaahSiswa')?.addEventListener('input', function() {
    const kw = this.value.toLowerCase().trim();
    document.querySelectorAll('#listMurajaahSiswa .hafalan-siswa-card').forEach(card => {
        const nama = card.dataset.searchNama ?? '';
        const nis  = card.dataset.searchNis  ?? '';
        card.style.display = (nama.includes(kw) || nis.includes(kw)) ? '' : 'none';
    });
});

// ── Auto-pilih siswa setelah redirect dari store ──────────────────────────────
@if($selectedSiswa)
document.addEventListener('DOMContentLoaded', function() {
    const targetBtn = document.querySelector(
        '#listMurajaahSiswa .hafalan-siswa-card[data-id="{{ $selectedSiswa->id }}"]'
    );
    if (targetBtn) {
        targetBtn.click();
        setTimeout(() => targetBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 100);
    }
});
@endif
</script>
@endsection
