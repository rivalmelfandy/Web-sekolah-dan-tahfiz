@extends('layouts.ustadz', ['title' => 'Setoran Hafalan'])

@section('breadcrumb', 'Setoran Hafalan')

@section('styles')
    <style>
        .hafalan-modal-mushaf {
            max-width: 920px !important;
            width: 95% !important;
        }

        .mushaf-header-mewah {
            background: linear-gradient(135deg, #064E3B 0%, #0F766E 100%) !important;
            color: #FFFFFF !important;
            padding: 20px 26px !important;
            border-bottom: 0 !important;
        }

        .mushaf-header-mewah h5 {
            color: #FFFFFF !important;
            font-size: 1.3rem !important;
            letter-spacing: -0.01em;
        }

        .mushaf-judul-arab {
            font-family: 'Amiri', 'Traditional Arabic', serif !important;
            font-size: 26px !important;
            color: #FDE047 !important;
            line-height: 1.2;
        }

        .mushaf-body-mewah {
            background: #F8FAFC !important;
            max-height: 68vh !important;
            overflow-y: auto !important;
            padding: 24px !important;
        }

        .card-ayat-mushaf {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 16px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .card-ayat-mushaf:hover {
            border-color: #0D9488;
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.08);
        }

        .card-ayat-mushaf.aktif {
            border-color: #0D9488 !important;
            background: #F0FDF9 !important;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2) !important;
        }

        .nomor-ayat-mushaf {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #E6F4F1;
            color: #0F766E;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #99F6E4;
        }

        .teks-arab-mushaf {
            font-family: 'Amiri', 'Traditional Arabic', serif;
            font-size: 28px;
            line-height: 2.2;
            color: #0F172A;
            text-align: right;
            direction: rtl;
            margin: 0;
        }

        .cell-baca-surah {
            cursor: pointer;
            transition: all 0.15s ease;
        }

        tr:hover .cell-baca-surah {
            background-color: #F0FDF9 !important;
        }

        tr:hover .cell-baca-surah .hafalan-surah-nama {
            color: #0D9488 !important;
        }

        .badge-baca-mushaf {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            background-color: #C5A059 !important;
            color: #FFFFFF !important;
            border: 1px solid #C5A059 !important;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .badge-baca-mushaf i {
            color: #FFFFFF !important;
        }

        tr:hover .badge-baca-mushaf,
        .badge-baca-mushaf:hover {
            background-color: #B08D47 !important;
            color: #FFFFFF !important;
            border-color: #B08D47 !important;
        }

        tr:hover .badge-baca-mushaf i,
        .badge-baca-mushaf:hover i {
            color: #FFFFFF !important;
        }

        /* ── Tombol Mushaf ikon ringkas di kolom tersendiri ─────────── */
        .btn-mushaf-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border: 1.5px solid #BFDBFE;
            border-radius: 8px;
            background: #EFF6FF;
            color: #1D4ED8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.15s ease;
            padding: 0;
        }

        .btn-mushaf-icon:hover {
            background: #1D4ED8;
            color: #FFFFFF;
            border-color: #1D4ED8;
            box-shadow: 0 2px 8px rgba(29, 78, 216, 0.25);
        }

        /* ══ Responsif Modal Mushaf (mobile < 768px) ══════════════════ */

        /* Dialog: lebar penuh di mobile, hapus min-width statis */
        @media (max-width: 767.98px) {
            .hafalan-modal-mushaf {
                width: calc(100% - 1.5rem) !important;
                max-width: 920px !important;
                margin: 0.75rem auto !important;
                min-width: unset !important;
            }

            #modalBacaSurah .modal-content {
                max-height: 90vh;
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            /* Cegah horizontal scroll di halaman belakang modal */
            body.modal-open {
                overflow-x: hidden;
            }

            /* Header: wrap ke dua baris */
            .mushaf-header-mewah {
                flex-wrap: wrap !important;
                gap: 10px !important;
                padding: 14px 16px !important;
            }

            /* Baris 1: judul surah + tombol tutup tetap di pojok kanan */
            .mushaf-header-mewah > div:first-child {
                flex: 1 1 0;
                min-width: 0;
            }

            /* Baris 2: kontrol Lompat Ayat turun ke baris penuh */
            .mushaf-header-mewah .mushaf-lompat-wrap {
                width: 100%;
                order: 3;
            }

            /* Tombol tutup tetap di pojok kanan baris 1 */
            .mushaf-header-mewah .btn-close {
                order: 2;
                margin-left: auto;
            }

            /* Kontainer div yang menggabungkan Lompat+Close */
            .mushaf-header-mewah .mushaf-controls-wrap {
                display: contents;
            }

            /* Area body scroll: tinggi proporsional viewport */
            .mushaf-body-mewah {
                flex: 1 1 auto;
                max-height: none !important;
                padding: 14px !important;
            }

            /* Kartu ayat: padding lebih rapat */
            .card-ayat-mushaf {
                padding: 14px 14px !important;
                border-radius: 10px !important;
            }

            /* Teks Arab: ukuran adaptif, tidak melebihi lebar kartu */
            .teks-arab-mushaf {
                font-size: clamp(1.35rem, 5.5vw, 1.85rem) !important;
                line-height: 2 !important;
                word-break: break-word;
                overflow-wrap: break-word;
            }

            /* Nomor ayat sedikit mengecil */
            .nomor-ayat-mushaf {
                width: 32px !important;
                height: 32px !important;
                min-width: 32px !important;
                font-size: 12px !important;
            }
        }

        /* Layar sangat sempit < 400px */
        @media (max-width: 399.98px) {
            .teks-arab-mushaf {
                font-size: clamp(1.2rem, 6vw, 1.5rem) !important;
                line-height: 1.9 !important;
            }

            .mushaf-body-mewah {
                padding: 10px !important;
            }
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

    {{-- ── Notifikasi Alert ─────────────────────────────────────────────── --}}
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
                <div class="fw-semibold mb-1">Gagal menyimpan setoran hafalan:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ── Header Banner ────────────────────────────────────────────────── --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #1E293B; font-size: 1.65rem;">
            <i class="bi bi-journal-check" style="color:#0f172a; font-size:1.4rem;"></i>Penerimaan Setoran Siswa
        </h2>
        <p class="text-muted small mb-0">Pilih siswa di panel kiri untuk membuka daftar surah, membaca mushaf, dan mencatat
            setoran hafalan.</p>
    </div>

    {{-- ── Layout 2 Kolom (Sesuai Desain RPLBO) ─────────────────────────── --}}
    <div class="hafalan-layout">

        {{-- ══ PANEL KIRI: DAFTAR PILIH SISWA ══════════════════════════════ --}}
        <section class="hafalan-panel hafalan-panel-siswa" aria-label="Pilih siswa">
            <h2 class="hafalan-panel-title">
                <i class="bi bi-person"></i>
                <span>Pilih Siswa ({{ $santriList->count() }})</span>
            </h2>
            @if($halaqahList->count() > 1)
            <div class="mb-2">
                <select class="form-select form-select-sm"
                        style="border-color:#E2E8F0; border-radius:8px; font-size:.8rem;"
                        onchange="window.location.href='{{ route('ustadz.hafalan.index') }}?halaqah_id='+this.value">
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
                <input type="search" id="searchHafalanSiswa" placeholder="Cari nama atau NIS..." autocomplete="off">
            </div>
            <div id="listHafalanSiswa">
                @forelse($santriList as $s)
                    @php
                        $kata = explode(' ', trim($s->nama_lengkap));
                        $inisial = strtoupper(substr($kata[0], 0, 1));
                        if (isset($kata[1]))
                            $inisial .= strtoupper(substr($kata[1], 0, 1));
                        $hasTgt = isset($targetAktifMap[$s->id]);
                        $targetData = $hasTgt ? $targetAktifMap[$s->id] : null;
                    @endphp
                    <button type="button" class="hafalan-siswa-card" data-id="{{ $s->id }}" data-nama="{{ $s->nama_lengkap }}"
                        data-nis="{{ $s->nip_nis }}" data-inisial="{{ $inisial }}"
                        @if($hasTgt && $targetData)
                        data-has-target="1"
                        data-surah-awal="{{ $targetData->surah_awal }}"
                        data-surah-akhir="{{ $targetData->surah_akhir }}"
                        @else
                        data-has-target="0"
                        @endif
                    >
                        <span class="hafalan-avatar" aria-hidden="true">{{ $inisial }}</span>
                        <span class="hafalan-siswa-meta">
                            <span class="hafalan-siswa-nama">{{ $s->nama_lengkap }}</span>
                            <span class="hafalan-siswa-nis">NIS: {{ $s->nip_nis }}
                                @if($halaqahList->count() > 1 && $s->halaqah)
                                    &bull; <span style="color:#0D7377;">{{ $s->halaqah->nama_halaqah }}</span>
                                @endif
                            </span>
                        </span>
                        @if($hasTgt)
                            <span
                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1 ms-auto"
                                style="font-size:10px;">Target</span>
                        @endif
                    </button>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada siswa dalam halaqah ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- ══ PANEL KANAN: DAFTAR SURAH TARGET (MUNCUL SETELAH SISWA DI-KLIK) ══ --}}
        <section class="hafalan-panel hafalan-panel-surah" aria-label="Daftar surah target hafalan">

            {{-- State Awal: Belum Memilih Siswa --}}
            <div id="hafalanEmpty" class="hafalan-empty">
                <i class="bi bi-book fs-1 text-muted d-block mb-3"></i>
                <p>Pilih siswa terlebih dahulu di panel kiri untuk melihat daftar surah target hafalan.</p>
            </div>

            {{-- State Aktif: Muncul Otomatis Saat Nama Siswa Diklik --}}
            <div id="hafalanSurahArea" style="display: none;">
                {{-- Header Ringkasan & Filter Target Juz --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom gap-2">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Daftar Surah Target Hafalan</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="small text-muted">Daftar Juz:</span>
                            <select class="form-select form-select-sm fw-bold border-0 bg-light text-dark"
                                style="width: auto; cursor: pointer; border-radius:8px;" id="selectJuzHafalan">
                                <option value="1">Juz 1 (2 Surah)</option>
                                <option value="2">Juz 2 (1 Surah)</option>
                                <option value="3">Juz 3 (2 Surah)</option>
                                <option value="4">Juz 4 (2 Surah)</option>
                                <option value="5">Juz 5 (1 Surah)</option>
                                <option value="30" selected>Juz 30 (37 Surah)</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span
                            class="badge fw-semibold rounded-pill px-3 py-2"
                            style="background:#EFF6FF; color:#1E40AF; border:1px solid #DBEAFE; font-size: 0.85rem;">
                            <i class="bi bi-person-fill me-1"></i>Siswa: <span id="displayNamaSantriHafalan"
                                class="fw-bold">-</span>
                        </span>
                        <button type="button" class="btn btn-sm px-3 py-1 rounded-pill fw-semibold shadow-sm"
                            style="background:#EA580C; color:#FFFFFF; font-size:12px; border:none;" onclick="bukaSetoranBebas()">
                            <i class="bi bi-plus-circle me-1"></i>Setoran Bebas
                        </button>
                    </div>
                </div>

                {{-- Tabel Daftar Surah Target (SCROLL CONTAINER + STICKY HEADER) --}}
                <div class="table-responsive w-100"
                    style="max-height: 480px; overflow-x: auto; overflow-y: auto; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 24px;">
                    <table class="hafalan-table mb-0" id="tabelSurahHafalan">
                        <thead style="position: sticky; top: 0; background: #FFFFFF; z-index: 2;">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama Surah</th>
                                <th style="width: 150px;">Target Ayat</th>
                                <th style="width: 170px;" class="text-center">Status</th>
                                <th class="col-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodySurahHafalan">
                            {{-- Diisi secara dinamis via JavaScript sesuai santri & juz yang dipilih --}}
                        </tbody>
                    </table>
                </div>

                {{-- Tabel Riwayat Setoran Nyata dari Database (dirender ulang via JS) --}}
                <div class="pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0 text-dark" style="font-size:13.5px;">
                            <i class="bi bi-clock-history me-1" style="color:#117A74;"></i>Riwayat Setoran
                        </h6>
                    </div>
                    <div class="table-responsive w-100" style="border:1px solid #E2E8F0; border-radius:10px; overflow-x:auto;">
                        <table class="table table-hover align-middle mb-0" style="font-size:12.5px;">
                            <thead style="background:#F8FAFC;">
                                <tr style="font-size:11.5px; color:#64748B; text-transform:uppercase; letter-spacing:0.03em;">
                                    <th class="ps-3 py-2 fw-semibold" style="width:40px;">No</th>
                                    <th class="py-2 fw-semibold" style="width:110px;">Tanggal</th>
                                    <th class="py-2 fw-semibold" style="min-width:120px;">Surah</th>
                                    <th class="py-2 fw-semibold" style="width:90px;">Ayat</th>
                                    <th class="py-2 fw-semibold" style="width:120px;">Nilai</th>
                                    <th class="py-2 pe-3 fw-semibold text-center" style="width:130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRiwayatSetoran">
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted small">
                                        Pilih siswa untuk melihat riwayat setoran.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

    </div>

    {{-- ═══════════════════════════════════════════════════════════════════
    MODAL POP-UP: EDIT SETORAN HAFALAN
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="modal fade" id="modalEditSetoran" tabindex="-1" aria-labelledby="modalEditSetoranLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form id="formEditSetoran" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0 text-white py-3 px-4"
                         style="background: linear-gradient(135deg, #1E3A5F 0%, #2563EB 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                                <i class="bi bi-pencil-square fs-4 text-warning"></i>
                            </div>
                            <div>
                                <span class="badge bg-warning text-dark fw-bold px-2 mb-1 d-inline-block"
                                      style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                    EDIT SETORAN
                                </span>
                                <h5 class="modal-title fw-bold mb-0 text-white" id="editModalJudulSurah">Edit Setoran</h5>
                                <div class="small text-white-50" id="editModalSubInfo">–</div>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3 mb-3"
                             style="background-color: #EFF6FF; border: 1px solid #BFDBFE;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width: 36px; height: 36px; background: #2563EB; font-size: 0.82rem;"
                                     id="editModalAvatarSantri">–</div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Santri:</small>
                                    <span class="fw-bold text-dark" style="font-size: 13.5px;" id="editModalNamaSantri">–</span>
                                </div>
                            </div>
                            <span class="badge bg-white text-muted border px-2 py-1" style="font-size:11px;"
                                  id="editModalNisSantri">NIS: –</span>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Dari Ayat <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="ayat_awal" id="editModalAyatAwal"
                                       class="form-control" min="1" required
                                       style="border-radius:10px; height:42px; font-size:14px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Sampai Ayat <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="ayat_akhir" id="editModalAyatAkhir"
                                       class="form-control" min="1" required
                                       style="border-radius:10px; height:42px; font-size:14px;">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Nilai Hafalan (0–100) <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="nilai_hafalan" id="editModalNilai"
                                       class="form-control" min="0" max="100" required
                                       style="border-radius:10px; height:42px; font-size:14px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Tanggal Setor <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal_setor" id="editModalTanggal"
                                       class="form-control" required
                                       style="border-radius:10px; height:42px; font-size:14px;">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark mb-1">Catatan Ustadz (Opsional)</label>
                            <textarea name="catatan" id="editModalCatatan" class="form-control" rows="3"
                                      placeholder="Catatan makhraj, tajwid, atau kelancaran hafalan..."
                                      style="border-radius:10px; font-size:13.5px;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer px-4 py-3 bg-light border-0 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary"
                                data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-bold shadow-sm"
                                style="background:#2563EB;">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════════
    CUSTOM DELETE CONFIRMATION MODAL: HAPUS SETORAN HAFALAN
    ════════════════════════════════════════════════════════════════════ --}}
    <div id="deleteSetoranModal"
         class="delete-modal-overlay"
         role="dialog"
         aria-modal="true"
         aria-labelledby="deleteSetoranTitle"
         aria-describedby="deleteSetoranDesc"
         aria-hidden="true">
        <div class="delete-modal-card">
            <div class="delete-modal-icon" aria-hidden="true">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <h3 id="deleteSetoranTitle" class="delete-modal-title">
                Hapus Riwayat Setoran?
            </h3>

            <p id="deleteSetoranDesc" class="delete-modal-text">
                Anda yakin menghapus setoran <strong id="deleteSetoranInfo" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="deleteSetoranForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="delete-modal-actions">
                    <button type="button"
                            id="deleteSetoranCancelBtn"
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

    {{-- ═══════════════════════════════════════════════════════════════════
    MODAL POP-UP: DETAIL SETORAN HAFALAN
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="modal fade" id="modalDetailSetoran" tabindex="-1" aria-labelledby="modalDetailSetoranLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #064E3B 0%, #047857 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                            <i class="bi bi-journal-bookmark-fill fs-4 text-white"></i>
                        </div>
                        <div>
                            <span class="badge fw-bold px-2 py-0.5 mb-1"
                                  style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.65rem; letter-spacing:0.5px;">
                                DETAIL SETORAN HAFALAN
                            </span>
                            <h5 class="modal-title fw-bold mb-0 text-white" id="modalDetailSetoranLabel">Informasi Setoran</h5>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <dl class="row g-0 mb-0" style="font-size:13.5px;">
                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Nama Siswa</dt>
                        <dd class="col-7 fw-bold text-dark py-2 border-bottom mb-0" id="detailSetoranNama">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">NIS</dt>
                        <dd class="col-7 fw-semibold text-secondary py-2 border-bottom mb-0" id="detailSetoranNis">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Tanggal Setor</dt>
                        <dd class="col-7 py-2 border-bottom mb-0" id="detailSetoranTanggal">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Surah</dt>
                        <dd class="col-7 fw-bold text-dark py-2 border-bottom mb-0" id="detailSetoranSurah">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Ayat</dt>
                        <dd class="col-7 py-2 border-bottom mb-0" id="detailSetoranAyat">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2 border-bottom">Nilai</dt>
                        <dd class="col-7 py-2 border-bottom mb-0" id="detailSetoranNilai">–</dd>

                        <dt class="col-5 text-muted fw-semibold py-2">Catatan Ustadz</dt>
                        <dd class="col-7 py-2 mb-0 text-muted" id="detailSetoranCatatan">–</dd>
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

    {{-- ═══════════════════════════════════════════════════════════════════
    MODAL POP-UP: INPUT SETORAN HAFALAN
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="modal fade" id="modalInputSetoran" tabindex="-1" aria-labelledby="modalSetoranLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form action="{{ route('ustadz.hafalan.store') }}" method="POST" id="formSetoranModal">
                    @csrf
                    <input type="hidden" name="siswa_id" id="modalInputSiswaId" value="">
                    <input type="hidden" name="surah" id="modalInputSurahNama" value="">

                    <!-- Modal Header -->
                    <div class="modal-header border-0 text-white py-3 px-4"
                        style="background: linear-gradient(135deg, #0A2E2B 0%, #11756D 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="background: rgba(255,255,255,0.15); width: 42px; height: 42px;">
                                <i class="bi bi-journal-bookmark fs-4 text-warning"></i>
                            </div>
                            <div>
                                <span class="badge bg-warning text-dark fw-bold px-2 py-0.5 mb-1"
                                    style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                    SETORAN HAFALAN
                                </span>
                                <h5 class="modal-title fw-bold mb-0 text-white" id="modalJudulSurah">Surah Adh-Dhuha</h5>
                                <div class="small text-white-50 mt-0.5" id="modalSubInfo">Target: Ayat 1 s/d 11</div>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body p-4">
                        <!-- Card Ringkasan Santri -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3 mb-3"
                            style="background-color: #F0FDF9; border: 1px solid #CCFBF1;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                    style="width: 36px; height: 36px; background: #11756D; font-size: 0.82rem;"
                                    id="modalAvatarSantri">
                                    MF
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Santri yang Menyetor:</small>
                                    <span class="fw-bold text-dark" style="font-size: 13.5px;" id="modalNamaSantri">Nama
                                        Santri</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-1">
                                <span class="badge bg-white text-muted border px-2 py-1" style="font-size:11px;"
                                    id="modalNisSantri">NIS: -</span>
                                <span class="badge rounded-pill text-white px-2.5 py-1"
                                    style="background-color: #11756D; font-size:11px;" id="modalBadgeTotalAyat">11 Ayat</span>
                            </div>
                        </div>

                        {{-- Opsi Pilih Surah Jika Mode Bebas --}}
                        <div class="mb-3" id="wrapPilihSurahBebas" style="display:none;">
                            <label class="form-label small fw-bold text-dark mb-1">Pilih Surah Al-Qur'an <span
                                    class="text-danger">*</span></label>
                            <select id="selectSurahBebas" class="form-select"
                                style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                                <option value="">-- Pilih Surah --</option>
                                @foreach($surahList as $sr)
                                    <option value="{{ $sr['nama'] }}" data-ayat="{{ $sr['ayat'] }}">
                                        {{ $sr['nomor'] }}. {{ $sr['nama'] }} ({{ $sr['ayat'] }} Ayat)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Dari Ayat <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="ayat_awal" id="modalInputAyatAwal" class="form-control fw-bold"
                                    value="1" min="1" required
                                    style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                                <div id="infoAutoResume" class="mt-1 text-muted" style="display:none; font-size:11px; line-height:1.4;"></div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">
                                    Sampai Ayat <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="ayat_akhir" id="modalInputAyatAkhir" class="form-control fw-bold"
                                    value="11" min="1" required
                                    style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px; color:#11756D;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">Nilai Hafalan (0–100) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="nilai_hafalan" id="modalNilaiHafalan" class="form-control"
                                    value="80" min="0" max="100" required
                                    style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark mb-1">Tanggal Setor <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tanggal_setor" id="modalInputTanggal" class="form-control"
                                    value="{{ date('Y-m-d') }}" required
                                    style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; height:42px; font-size:14px;">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark mb-1">Catatan Ustadz (Opsional)</label>
                            <textarea name="catatan" id="modalTextareaCatatan" class="form-control" rows="3"
                                placeholder="Catatan makhraj, tajwid, atau kelancaran hafalan..."
                                style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; font-size:13.5px;"></textarea>
                        </div>

                        <div id="modalAyatError" class="alert alert-danger small py-2 mt-3 mb-0" style="display:none;"></div>
                    </div>

                    <div class="modal-footer px-4 py-3 bg-light border-0 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-bold shadow-sm"
                            style="background:#11756D;" id="modalBtnSubmit">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Setoran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL BACA SURAH (MUSHAF INTERAKTIF) ═════════════════════════════ --}}
    <div class="modal fade" id="modalBacaSurah" tabindex="-1" aria-labelledby="mushafJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl hafalan-modal-mushaf">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="mushaf-header mushaf-header-mewah d-flex align-items-start gap-2 flex-wrap">

                    {{-- Baris 1 kiri: nama surah & subjudul --}}
                    <div class="flex-grow-1" style="min-width: 0;">
                        <h5 id="mushafJudul" class="mb-1 fw-bold text-white d-flex align-items-center flex-wrap gap-2"></h5>
                        <p id="mushafSubjudul" class="mb-0 text-white-50 small"></p>
                    </div>

                    {{-- Baris 1 kanan: Lompat Ayat + tombol tutup (desktop inline, mobile wrap) --}}
                    <div class="d-flex align-items-center gap-2 mushaf-controls-wrap flex-wrap justify-content-end">
                        {{-- Kontrol Lompat Ayat (kelas mushaf-lompat-wrap agar bisa turun ke baris 2 di mobile) --}}
                        <div class="mushaf-lompat-wrap d-flex align-items-center gap-2 p-2 px-3 rounded-3"
                            style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);">
                            <label for="inputAyatMushaf" class="small text-white text-nowrap mb-0 fw-semibold"
                                style="font-size:12px;">Lompat Ayat:</label>
                            <input type="number" id="inputAyatMushaf"
                                class="form-control form-control-sm border-0 fw-semibold text-center"
                                style="width:64px; border-radius:8px; font-size:13px; background:#fff; color:#0F172A; height:32px;"
                                min="1" value="" placeholder="No.">
                            <button type="button" id="btnLompatAyat" class="btn btn-sm fw-semibold text-white px-3"
                                style="background:rgba(255,255,255,0.25); border:1px solid rgba(255,255,255,0.4); border-radius:8px; height:32px; font-size:12px; white-space:nowrap;">
                                Lompat
                            </button>
                        </div>
                        <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                    </div>

                </div>
                <div class="mushaf-body mushaf-body-mewah" id="mushafBody">
                    {{-- Diisi secara dinamis oleh JavaScript / API --}}
                </div>
                <div class="modal-footer bg-white border-top py-2.5 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">
                        <i class="bi bi-info-circle me-1 text-success"></i>Teks Arab Utsmani &amp; Terjemahan resmi
                        Kementerian Agama RI
                    </span>
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4 fw-semibold"
                        data-bs-dismiss="modal">
                        Tutup Mushaf
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        (function () {
            // ── Peta setoran per siswa dari database (dari controller) ──────────
            const SETORAN_PER_SISWA = @json($setoranPerSiswa);
            const TARGET_AKTIF_MAP = @json($targetAktifMap);

            // ── Database Kamus Surah per Juz ────────────────────────────────────
            const QURAN_JUZ = {
                '30': [
                    { no: 78, nama: "An-Naba'", arab: 'النبأ', ayat: 40, key: 'an-naba' },
                    { no: 79, nama: "An-Nazi'at", arab: 'النازعات', ayat: 46, key: 'an-naziat' },
                    { no: 80, nama: "'Abasa", arab: 'عبس', ayat: 42, key: 'abasa' },
                    { no: 81, nama: 'At-Takwir', arab: 'التكوير', ayat: 29, key: 'at-takwir' },
                    { no: 82, nama: 'Al-Infitar', arab: 'الانفطار', ayat: 19, key: 'al-infitar' },
                    { no: 83, nama: 'Al-Muthaffifin', arab: 'المطففين', ayat: 36, key: 'al-muthaffifin' },
                    { no: 84, nama: 'Al-Insyiqaq', arab: 'الانشقاق', ayat: 25, key: 'al-insyiqaq' },
                    { no: 85, nama: 'Al-Buruj', arab: 'البروج', ayat: 22, key: 'al-buruj' },
                    { no: 86, nama: 'At-Tariq', arab: 'الطارق', ayat: 17, key: 'at-tariq' },
                    { no: 87, nama: "Al-A'la", arab: 'الأعلى', ayat: 19, key: 'al-ala' },
                    { no: 88, nama: 'Al-Ghasyiyah', arab: 'الغاشية', ayat: 26, key: 'al-ghasyiyah' },
                    { no: 89, nama: 'Al-Fajr', arab: 'الفجر', ayat: 30, key: 'al-fajr' },
                    { no: 90, nama: 'Al-Balad', arab: 'البلد', ayat: 20, key: 'al-balad' },
                    { no: 91, nama: 'Asy-Syams', arab: 'الشمس', ayat: 15, key: 'asy-syams' },
                    { no: 92, nama: 'Al-Lail', arab: 'الليل', ayat: 21, key: 'al-lail' },
                    { no: 93, nama: 'Adh-Dhuha', arab: 'الضحى', ayat: 11, key: 'adh-dhuha' },
                    { no: 94, nama: 'Al-Insyirah', arab: 'الشرح', ayat: 8, key: 'al-insyirah' },
                    { no: 95, nama: 'At-Tin', arab: 'التين', ayat: 8, key: 'at-tin' },
                    { no: 96, nama: "Al-'Alaq", arab: 'العلق', ayat: 19, key: 'al-alaq' },
                    { no: 97, nama: 'Al-Qadr', arab: 'القدر', ayat: 5, key: 'al-qadr' },
                    { no: 98, nama: 'Al-Bayyinah', arab: 'البينة', ayat: 8, key: 'al-bayyinah' },
                    { no: 99, nama: 'Az-Zalzalah', arab: 'الزلزلة', ayat: 8, key: 'az-zalzalah' },
                    { no: 100, nama: "Al-'Adiyat", arab: 'العاديات', ayat: 11, key: 'al-adiyat' },
                    { no: 101, nama: "Al-Qari'ah", arab: 'القارعة', ayat: 11, key: 'al-qariah' },
                    { no: 102, nama: 'At-Takatsur', arab: 'التكاثر', ayat: 8, key: 'at-takatsur' },
                    { no: 103, nama: "Al-'Asr", arab: 'العصر', ayat: 3, key: 'al-asr' },
                    { no: 104, nama: 'Al-Humazah', arab: 'الهمزة', ayat: 9, key: 'al-humazah' },
                    { no: 105, nama: 'Al-Fil', arab: 'الفيل', ayat: 5, key: 'al-fil' },
                    { no: 106, nama: 'Quraisy', arab: 'قريش', ayat: 4, key: 'quraisy' },
                    { no: 107, nama: "Al-Ma'un", arab: 'الماعون', ayat: 7, key: 'al-maun' },
                    { no: 108, nama: 'Al-Kautsar', arab: 'الكوثر', ayat: 3, key: 'al-kautsar' },
                    { no: 109, nama: 'Al-Kafirun', arab: 'الكافرون', ayat: 6, key: 'al-kafirun' },
                    { no: 110, nama: 'An-Nasr', arab: 'النصر', ayat: 3, key: 'an-nasr' },
                    { no: 111, nama: 'Al-Lahab', arab: 'المسد', ayat: 5, key: 'al-lahab' },
                    { no: 112, nama: 'Al-Ikhlas', arab: 'الإخلاص', ayat: 4, key: 'al-ikhlas' },
                    { no: 113, nama: 'Al-Falaq', arab: 'الفلق', ayat: 5, key: 'al-falaq' },
                    { no: 114, nama: 'An-Nas', arab: 'الناس', ayat: 6, key: 'an-nas' }
                ],
                '1': [
                    { no: 1, nama: 'Al-Fatihah', arab: 'الفاتحة', ayat: 7, key: 'al-fatihah' },
                    { no: 2, nama: 'Al-Baqarah', arab: 'البقرة', ayat: 141, key: 'al-baqarah-1' }
                ],
                '2': [
                    { no: 2, keterangan: 'Ayat 142-252', nama: 'Al-Baqarah', arab: 'البقرة', ayat: 252, key: 'al-baqarah-2' }
                ],
                '3': [
                    { no: 2, keterangan: 'Ayat 253-286', nama: 'Al-Baqarah', arab: 'البقرة', ayat: 286, key: 'al-baqarah-3' },
                    { no: 3, keterangan: 'Ayat 1-92', nama: "Ali 'Imran", arab: 'آل عمران', ayat: 92, key: 'ali-imran-1' }
                ],
                '4': [
                    { no: 3, keterangan: 'Ayat 93-200', nama: "Ali 'Imran", arab: 'آل عمران', ayat: 200, key: 'ali-imran-2' },
                    { no: 4, keterangan: 'Ayat 1-23', nama: 'An-Nisa', arab: 'النساء', ayat: 23, key: 'an-nisa-1' }
                ],
                '5': [
                    { no: 4, keterangan: 'Ayat 24-147', nama: 'An-Nisa', arab: 'النساء', ayat: 147, key: 'an-nisa-2' }
                ],
            };

            // ── Dataset Teks Mushaf (5 Surah) ────────────────────────────────────
            const MUSHAF_MOCK = {
                'adh-dhuha': {
                    no: 93, nama: 'Adh-Dhuha', arab: 'الضحى', arti: 'Duha', jumlah: 11, golongan: 'Makkiyah',
                    ayat: [
                        { arab: 'وَالضُّحَىٰ', latin: 'Waḍ-ḍuḥā.', arti: 'Demi waktu duha' },
                        { arab: 'وَاللَّيْلِ إِذَا سَجَىٰ', latin: 'Wal-laili izā sajā.', arti: 'dan demi waktu malam apabila telah sunyi' },
                        { arab: 'مَا وَدَّعَكَ رَبُّكَ وَمَا قَلَىٰ', latin: 'Mā wadda\'aka rabbuka wa mā qalā.', arti: 'Tuhanmu tidak meninggalkan engkau dan tidak (pula) membencimu' },
                        { arab: 'وَلَلْآخِرَةُ خَيْرٌ لَّكَ مِنَ الْأُولَىٰ', latin: 'Wa lal-ākhiratu khairul laka minal-ūlā.', arti: 'Dan sungguh, akhirat itu lebih baik bagimu daripada yang permulaan' },
                        { arab: 'وَلَسَوْفَ يُعْطِيكَ رَبُّكَ فَتَرْضَىٰ', latin: 'Wa lasaufa yu\'ṭīka rabbuka fa tarḍā.', arti: 'Dan sungguh, kelak Tuhanmu pasti memberikan karunia-Nya kepadamu' },
                        { arab: 'أَلَمْ يَجِدْكَ يَتِيمًا فَآوَىٰ', latin: 'Alam yajidka yatīman fa āwā.', arti: 'Bukankah Dia mendapatimu sebagai seorang yatim, lalu Dia melindungi(-mu)' },
                        { arab: 'وَوَجَدَكَ ضَالًّا فَهَدَىٰ', latin: 'Wa wajadaka ḍāllan fa hadā.', arti: 'Dan Dia mendapatimu sebagai seorang yang bingung, lalu Dia memberikan petunjuk' },
                        { arab: 'وَوَجَدَكَ عَائِلًا فَأَغْنَىٰ', latin: 'Wa wajadaka \'ā\'ilan fa aghnā.', arti: 'Dan Dia mendapatimu sebagai seorang yang kekurangan, lalu Dia memberikan kecukupan' },
                        { arab: 'فَأَمَّا الْيَتِيمَ فَلَا تَقْهَرْ', latin: 'Fa ammal-yatīma fa lā taqhar.', arti: 'Maka terhadap anak yatim janganlah engkau berlaku sewenang-wenang' },
                        { arab: 'وَأَمَّا السَّائِلَ فَلَا تَنْهَرْ', latin: 'Wa ammas-sā\'ila fa lā tanhar.', arti: 'Dan terhadap orang yang meminta-minta janganlah engkau menghardik(-nya)' },
                        { arab: 'وَأَمَّا بِنِعْمَةِ رَبِّكَ فَحَدِّثْ', latin: 'Wa ammā bini\'mati rabbika fa ḥaddiṡ.', arti: 'Dan terhadap nikmat Tuhanmu hendaklah engkau nyatakan (dengan bersyukur)' }
                    ]
                },
                'al-insyirah': {
                    no: 94, nama: 'Al-Insyirah', arab: 'الشرح', arti: 'Kelapangan', jumlah: 8, golongan: 'Makkiyah',
                    ayat: [
                        { arab: 'أَلَمْ نَشْرَحْ لَكَ صَدْرَكَ', latin: 'Alam nasyraḥ laka ṣadrak.', arti: 'Bukankah Kami telah melapangkan dadamu (Muhammad)?' },
                        { arab: 'وَوَضَعْنَا عَنكَ وِزْرَكَ', latin: 'Wa waḍa\'nā \'anka wizrak.', arti: 'dan Kami pun telah menurunkan bebanmu darimu' },
                        { arab: 'الَّذِي أَنقَضَ ظَهْرَكَ', latin: 'Allażī anqaḍa ẓahrak.', arti: 'yang memberatkan punggungmu' },
                        { arab: 'وَرَفَعْنَا لَكَ ذِكْرَكَ', latin: 'Wa rafa\'nā laka żikrak.', arti: 'dan Kami tinggikan sebutan (nama)mu bagimu' },
                        { arab: 'فَإِنَّ مَعَ الْعُسْرِ يُسْرًا', latin: 'Fa inna ma\'al-\'usri yusrā.', arti: 'Maka sesungguhnya beserta kesulitan ada kemudahan' },
                        { arab: 'إِنَّ مَعَ الْعُسْرِ يُسْرًا', latin: 'Inna ma\'al-\'usri yusrā.', arti: 'sesungguhnya beserta kesulitan ada kemudahan' },
                        { arab: 'فَإِذَا فَرَغْتَ فَانصَبْ', latin: 'Fa iżā faraghta fanṣab.', arti: 'Maka apabila engkau telah selesai (dari sesuatu urusan), tetaplah bekerja keras' },
                        { arab: 'وَإِلَىٰ رَبِّكَ فَارْغَبْ', latin: 'Wa ilā rabbika farghab.', arti: 'dan hanya kepada Tuhanmulah engkau berharap' }
                    ]
                },
                'at-tin': {
                    no: 95, nama: 'At-Tin', arab: 'التين', arti: 'Buah Tin', jumlah: 8, golongan: 'Makkiyah',
                    ayat: [
                        { arab: 'وَالتِّينِ وَالزَّيْتُونِ', latin: 'Wat-tīni waz-zaitūn.', arti: 'Demi (buah) Tin dan (buah) Zaitun' },
                        { arab: 'وَطُورِ سِينِينَ', latin: 'Wa ṭūri sīnīn.', arti: 'demi gunung Sinai' },
                        { arab: 'وَهَٰذَا الْبَلَدِ الْأَمِينِ', latin: 'Wa hażal-baladil-amīn.', arti: 'dan demi negeri (Mekah) yang aman ini' },
                        { arab: 'لَقَدْ خَلَقْنَا الْإِنسَانَ فِي أَحْسَنِ تَقْوِيمٍ', latin: 'Laqad khalaqnal-insāna fī aḥsani taqwīm.', arti: 'Sungguh, Kami telah menciptakan manusia dalam bentuk yang sebaik-baiknya' },
                        { arab: 'ثُمَّ رَدَدْنَاهُ أَسْفَلَ سَافِلِينَ', latin: 'Ṡumma radadnāhu asfala sāfilīn.', arti: 'kemudian Kami kembalikan dia ke tempat yang serendah-rendahnya' },
                        { arab: 'إِلَّا الَّذِينَ آمَنُوا وَعَمِلُوا الصَّالِحَاتِ', latin: 'Illal-lażīna āmanū wa \'amiluṣ-ṣāliḥāti...', arti: 'kecuali orang-orang yang beriman dan mengerjakan kebajikan' },
                        { arab: 'فَمَا يُكَذِّبُكَ بَعْدُ بِالدِّينِ', latin: 'Fama yukażżibuka ba\'du bid-dīn.', arti: 'Maka apa yang menyebabkan (mereka) mendustakanmu tentang hari pembalasan?' },
                        { arab: 'أَلَيْسَ اللَّهُ بِأَحْكَمِ الْحَاكِمِينَ', latin: 'Alaisallāhu bi-aḥkamil-ḥākimīn.', arti: 'Bukankah Allah hakim yang paling adil?' }
                    ]
                },
                'al-qadr': {
                    no: 97, nama: 'Al-Qadr', arab: 'القدر', arti: 'Kemuliaan', jumlah: 5, golongan: 'Makkiyah',
                    ayat: [
                        { arab: 'إِنَّا أَنزَلْنَاهُ فِي لَيْلَةِ الْقَدْرِ', latin: 'Innā anzalnāhu fī lailatil-qadr.', arti: 'Sesungguhnya Kami telah menurunkannya (Al-Qur\'an) pada malam qadar' },
                        { arab: 'وَمَا أَدْرَاكَ مَا لَيْلَةُ الْقَدْرِ', latin: 'Wa mā adrāka mā lailatul-qadr.', arti: 'Dan tahukah kamu apakah malam kemuliaan itu?' },
                        { arab: 'لَيْلَةُ الْقَدْرِ خَيْرٌ مِّنْ أَلْفِ شَهْرٍ', latin: 'Lailatul-qadri khairum min alfi syahr.', arti: 'Malam kemuliaan itu lebih baik daripada seribu bulan' },
                        { arab: 'تَنَزَّلُ الْمَلَائِكَةُ وَالرُّوحُ فِيهَا', latin: 'Tanazzalul-malā\'ikatu war-rūḥu fīhā...', arti: 'Pada malam itu turun para malaikat dan Ruh (Jibril) dengan izin Tuhannya' },
                        { arab: 'سَلَامٌ هِيَ حَتَّىٰ مَطْلَعِ الْفَجْرِ', latin: 'Salāmun hiya ḥattā maṭla\'il-fajr.', arti: 'Sejahteralah (malam itu) sampai terbit fajar' }
                    ]
                }
            };

            let siswaAktif = null;

            function escHtml(str) {
                return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            // ── Normalisasi nama surah untuk lookup setoran DB ───────────────────
            function normNama(n) {
                return String(n || '').toLowerCase()
                    .replace(/[^a-z0-9]/g, '');
            }

            // ── Daftar lengkap 114 surah Al-Qur'an (untuk rentang target) ────────
            const MASTER_SURAH = [
                { no: 1, nama: 'Al-Fatihah', arab: 'الفاتحة', ayat: 7, key: 'al-fatihah' },
                { no: 2, nama: 'Al-Baqarah', arab: 'البقرة', ayat: 286, key: 'al-baqarah' },
                { no: 3, nama: "Ali 'Imran", arab: 'آل عمران', ayat: 200, key: 'ali-imran' },
                { no: 4, nama: 'An-Nisa', arab: 'النساء', ayat: 176, key: 'an-nisa' },
                { no: 5, nama: "Al-Ma'idah", arab: 'المائدة', ayat: 120, key: 'al-maidah' },
                { no: 6, nama: "Al-An'am", arab: 'الأنعام', ayat: 165, key: 'al-anam' },
                { no: 7, nama: "Al-A'raf", arab: 'الأعراف', ayat: 206, key: 'al-araf' },
                { no: 8, nama: 'Al-Anfal', arab: 'الأنفال', ayat: 75, key: 'al-anfal' },
                { no: 9, nama: 'At-Taubah', arab: 'التوبة', ayat: 129, key: 'at-taubah' },
                { no: 10, nama: 'Yunus', arab: 'يونس', ayat: 109, key: 'yunus' },
                { no: 11, nama: 'Hud', arab: 'هود', ayat: 123, key: 'hud' },
                { no: 12, nama: 'Yusuf', arab: 'يوسف', ayat: 111, key: 'yusuf' },
                { no: 13, nama: "Ar-Ra'd", arab: 'الرعد', ayat: 43, key: 'ar-rad' },
                { no: 14, nama: 'Ibrahim', arab: 'إبراهيم', ayat: 52, key: 'ibrahim' },
                { no: 15, nama: 'Al-Hijr', arab: 'الحجر', ayat: 99, key: 'al-hijr' },
                { no: 16, nama: 'An-Nahl', arab: 'النحل', ayat: 128, key: 'an-nahl' },
                { no: 17, nama: "Al-Isra'", arab: 'الإسراء', ayat: 111, key: 'al-isra' },
                { no: 18, nama: 'Al-Kahf', arab: 'الكهف', ayat: 110, key: 'al-kahf' },
                { no: 19, nama: 'Maryam', arab: 'مريم', ayat: 98, key: 'maryam' },
                { no: 20, nama: 'Thaha', arab: 'طه', ayat: 135, key: 'thaha' },
                { no: 21, nama: "Al-Anbiya'", arab: 'الأنبياء', ayat: 112, key: 'al-anbiya' },
                { no: 22, nama: 'Al-Hajj', arab: 'الحج', ayat: 78, key: 'al-hajj' },
                { no: 23, nama: "Al-Mu'minun", arab: 'المؤمنون', ayat: 118, key: 'al-muminun' },
                { no: 24, nama: 'An-Nur', arab: 'النور', ayat: 64, key: 'an-nur' },
                { no: 25, nama: 'Al-Furqan', arab: 'الفرقان', ayat: 77, key: 'al-furqan' },
                { no: 26, nama: "Asy-Syu'ara'", arab: 'الشعراء', ayat: 227, key: 'asy-syuara' },
                { no: 27, nama: 'An-Naml', arab: 'النمل', ayat: 93, key: 'an-naml' },
                { no: 28, nama: 'Al-Qasas', arab: 'القصص', ayat: 88, key: 'al-qasas' },
                { no: 29, nama: "Al-'Ankabut", arab: 'العنكبوت', ayat: 69, key: 'al-ankabut' },
                { no: 30, nama: 'Ar-Rum', arab: 'الروم', ayat: 60, key: 'ar-rum' },
                { no: 31, nama: 'Luqman', arab: 'لقمان', ayat: 34, key: 'luqman' },
                { no: 32, nama: 'As-Sajdah', arab: 'السجدة', ayat: 30, key: 'as-sajdah' },
                { no: 33, nama: 'Al-Ahzab', arab: 'الأحزاب', ayat: 73, key: 'al-ahzab' },
                { no: 34, nama: "Saba'", arab: 'سبأ', ayat: 54, key: 'saba' },
                { no: 35, nama: 'Fatir', arab: 'فاطر', ayat: 45, key: 'fatir' },
                { no: 36, nama: 'Yasin', arab: 'يس', ayat: 83, key: 'yasin' },
                { no: 37, nama: 'As-Saffat', arab: 'الصافات', ayat: 182, key: 'as-saffat' },
                { no: 38, nama: 'Sad', arab: 'ص', ayat: 88, key: 'sad' },
                { no: 39, nama: 'Az-Zumar', arab: 'الزمر', ayat: 75, key: 'az-zumar' },
                { no: 40, nama: 'Ghafir', arab: 'غافر', ayat: 85, key: 'ghafir' },
                { no: 41, nama: 'Fussilat', arab: 'فصلت', ayat: 54, key: 'fussilat' },
                { no: 42, nama: 'Asy-Syura', arab: 'الشورى', ayat: 53, key: 'asy-syura' },
                { no: 43, nama: 'Az-Zukhruf', arab: 'الزخرف', ayat: 89, key: 'az-zukhruf' },
                { no: 44, nama: 'Ad-Dukhan', arab: 'الدخان', ayat: 59, key: 'ad-dukhan' },
                { no: 45, nama: 'Al-Jatsiyah', arab: 'الجاثية', ayat: 37, key: 'al-jatsiyah' },
                { no: 46, nama: 'Al-Ahqaf', arab: 'الأحقاف', ayat: 35, key: 'al-ahqaf' },
                { no: 47, nama: 'Muhammad', arab: 'محمد', ayat: 38, key: 'muhammad' },
                { no: 48, nama: 'Al-Fath', arab: 'الفتح', ayat: 29, key: 'al-fath' },
                { no: 49, nama: 'Al-Hujurat', arab: 'الحجرات', ayat: 18, key: 'al-hujurat' },
                { no: 50, nama: 'Qaf', arab: 'ق', ayat: 45, key: 'qaf' },
                { no: 51, nama: 'Az-Zariyat', arab: 'الذاريات', ayat: 60, key: 'az-zariyat' },
                { no: 52, nama: 'At-Tur', arab: 'الطور', ayat: 49, key: 'at-tur' },
                { no: 53, nama: 'An-Najm', arab: 'النجم', ayat: 62, key: 'an-najm' },
                { no: 54, nama: 'Al-Qamar', arab: 'القمر', ayat: 55, key: 'al-qamar' },
                { no: 55, nama: 'Ar-Rahman', arab: 'الرحمن', ayat: 78, key: 'ar-rahman' },
                { no: 56, nama: "Al-Waqi'ah", arab: 'الواقعة', ayat: 96, key: 'al-waqiah' },
                { no: 57, nama: 'Al-Hadid', arab: 'الحديد', ayat: 29, key: 'al-hadid' },
                { no: 58, nama: 'Al-Mujadilah', arab: 'المجادلة', ayat: 22, key: 'al-mujadilah' },
                { no: 59, nama: 'Al-Hasyr', arab: 'الحشر', ayat: 24, key: 'al-hasyr' },
                { no: 60, nama: 'Al-Mumtahanah', arab: 'الممتحنة', ayat: 13, key: 'al-mumtahanah' },
                { no: 61, nama: 'As-Saff', arab: 'الصف', ayat: 14, key: 'as-saff' },
                { no: 62, nama: "Al-Jumu'ah", arab: 'الجمعة', ayat: 11, key: 'al-jumuah' },
                { no: 63, nama: 'Al-Munafiqun', arab: 'المنافقون', ayat: 11, key: 'al-munafiqun' },
                { no: 64, nama: 'At-Taghabun', arab: 'التغابن', ayat: 18, key: 'at-taghabun' },
                { no: 65, nama: 'At-Talaq', arab: 'الطلاق', ayat: 12, key: 'at-talaq' },
                { no: 66, nama: 'At-Tahrim', arab: 'التحريم', ayat: 12, key: 'at-tahrim' },
                { no: 67, nama: 'Al-Mulk', arab: 'الملك', ayat: 30, key: 'al-mulk' },
                { no: 68, nama: 'Al-Qalam', arab: 'القلم', ayat: 52, key: 'al-qalam' },
                { no: 69, nama: 'Al-Haqqah', arab: 'الحاقة', ayat: 52, key: 'al-haqqah' },
                { no: 70, nama: "Al-Ma'arij", arab: 'المعارج', ayat: 44, key: 'al-maarij' },
                { no: 71, nama: 'Nuh', arab: 'نوح', ayat: 28, key: 'nuh' },
                { no: 72, nama: 'Al-Jinn', arab: 'الجن', ayat: 28, key: 'al-jinn' },
                { no: 73, nama: 'Al-Muzzammil', arab: 'المزمل', ayat: 20, key: 'al-muzzammil' },
                { no: 74, nama: 'Al-Muddatstsir', arab: 'المدثر', ayat: 56, key: 'al-muddatstsir' },
                { no: 75, nama: 'Al-Qiyamah', arab: 'القيامة', ayat: 40, key: 'al-qiyamah' },
                { no: 76, nama: 'Al-Insan', arab: 'الإنسان', ayat: 31, key: 'al-insan' },
                { no: 77, nama: 'Al-Mursalat', arab: 'المرسلات', ayat: 50, key: 'al-mursalat' },
                { no: 78, nama: "An-Naba'", arab: 'النبأ', ayat: 40, key: 'an-naba' },
                { no: 79, nama: "An-Nazi'at", arab: 'النازعات', ayat: 46, key: 'an-naziat' },
                { no: 80, nama: "'Abasa", arab: 'عبس', ayat: 42, key: 'abasa' },
                { no: 81, nama: 'At-Takwir', arab: 'التكوير', ayat: 29, key: 'at-takwir' },
                { no: 82, nama: 'Al-Infitar', arab: 'الانفطار', ayat: 19, key: 'al-infitar' },
                { no: 83, nama: 'Al-Muthaffifin', arab: 'المطففين', ayat: 36, key: 'al-muthaffifin' },
                { no: 84, nama: 'Al-Insyiqaq', arab: 'الانشقاق', ayat: 25, key: 'al-insyiqaq' },
                { no: 85, nama: 'Al-Buruj', arab: 'البروج', ayat: 22, key: 'al-buruj' },
                { no: 86, nama: 'At-Tariq', arab: 'الطارق', ayat: 17, key: 'at-tariq' },
                { no: 87, nama: "Al-A'la", arab: 'الأعلى', ayat: 19, key: 'al-ala' },
                { no: 88, nama: 'Al-Ghasyiyah', arab: 'الغاشية', ayat: 26, key: 'al-ghasyiyah' },
                { no: 89, nama: 'Al-Fajr', arab: 'الفجر', ayat: 30, key: 'al-fajr' },
                { no: 90, nama: 'Al-Balad', arab: 'البلد', ayat: 20, key: 'al-balad' },
                { no: 91, nama: 'Asy-Syams', arab: 'الشمس', ayat: 15, key: 'asy-syams' },
                { no: 92, nama: 'Al-Lail', arab: 'الليل', ayat: 21, key: 'al-lail' },
                { no: 93, nama: 'Adh-Dhuha', arab: 'الضحى', ayat: 11, key: 'adh-dhuha' },
                { no: 94, nama: 'Al-Insyirah', arab: 'الشرح', ayat: 8, key: 'al-insyirah' },
                { no: 95, nama: 'At-Tin', arab: 'التين', ayat: 8, key: 'at-tin' },
                { no: 96, nama: "Al-'Alaq", arab: 'العلق', ayat: 19, key: 'al-alaq' },
                { no: 97, nama: 'Al-Qadr', arab: 'القدر', ayat: 5, key: 'al-qadr' },
                { no: 98, nama: 'Al-Bayyinah', arab: 'البينة', ayat: 8, key: 'al-bayyinah' },
                { no: 99, nama: 'Az-Zalzalah', arab: 'الزلزلة', ayat: 8, key: 'az-zalzalah' },
                { no: 100, nama: "Al-'Adiyat", arab: 'العاديات', ayat: 11, key: 'al-adiyat' },
                { no: 101, nama: "Al-Qari'ah", arab: 'القارعة', ayat: 11, key: 'al-qariah' },
                { no: 102, nama: 'At-Takatsur', arab: 'التكاثر', ayat: 8, key: 'at-takatsur' },
                { no: 103, nama: "Al-'Asr", arab: 'العصر', ayat: 3, key: 'al-asr' },
                { no: 104, nama: 'Al-Humazah', arab: 'الهمزة', ayat: 9, key: 'al-humazah' },
                { no: 105, nama: 'Al-Fil', arab: 'الفيل', ayat: 5, key: 'al-fil' },
                { no: 106, nama: 'Quraisy', arab: 'قريش', ayat: 4, key: 'quraisy' },
                { no: 107, nama: "Al-Ma'un", arab: 'الماعون', ayat: 7, key: 'al-maun' },
                { no: 108, nama: 'Al-Kautsar', arab: 'الكوثر', ayat: 3, key: 'al-kautsar' },
                { no: 109, nama: 'Al-Kafirun', arab: 'الكافرون', ayat: 6, key: 'al-kafirun' },
                { no: 110, nama: 'An-Nasr', arab: 'النصر', ayat: 3, key: 'an-nasr' },
                { no: 111, nama: 'Al-Lahab', arab: 'المسد', ayat: 5, key: 'al-lahab' },
                { no: 112, nama: 'Al-Ikhlas', arab: 'الإخلاص', ayat: 4, key: 'al-ikhlas' },
                { no: 113, nama: 'Al-Falaq', arab: 'الفلق', ayat: 5, key: 'al-falaq' },
                { no: 114, nama: 'An-Nas', arab: 'الناس', ayat: 6, key: 'an-nas' }
            ];

            // ── Ekstrak nama surah murni (hapus awalan "Juz X – " dan akhiran "(Ayat ...)") ──
            function ekstrakNamaSurah(teks) {
                return String(teks || '')
                    .replace(/^Juz\s+.*?\s*[–—-]\s*/i, '')
                    .replace(/\s*\(Ayat\s+[^)]*\)\s*$/i, '')
                    .trim();
            }

            // ── Fungsi untuk membuat rentang surah dari target aktif ────────────
            function buatRentangSurahTarget(surahAwal, surahAkhir) {
                const namaAwalMurni = ekstrakNamaSurah(surahAwal);
                const namaAkhirMurni = ekstrakNamaSurah(surahAkhir);

                const normAwal = normNama(namaAwalMurni);
                const normAkhir = normNama(namaAkhirMurni);

                const idxAwal = MASTER_SURAH.findIndex(s => normNama(s.nama) === normAwal);
                const idxAkhir = MASTER_SURAH.findIndex(s => normNama(s.nama) === normAkhir);

                if (idxAwal === -1 || idxAkhir === -1) {
                    return [];
                }

                return MASTER_SURAH.slice(idxAwal, idxAkhir + 1);
            }

            // ── Perbarui dropdown dengan opsi Target Aktif ──────────────────────
            function updateDropdownTargetAktif(siswa) {
                const dropdown = document.getElementById('selectJuzHafalan');
                if (!dropdown) {
                    return;
                }

                // Hapus opsi target_aktif lama jika ada
                const oldTargetOption = dropdown.querySelector('option[value="target_aktif"]');
                if (oldTargetOption) {
                    oldTargetOption.remove();
                }

                if (!siswa || !siswa.targetAktif) {
                    // Tidak ada target → default ke Juz 30
                    dropdown.value = '30';
                    return;
                }

                // Buat rentang surah dari target
                const rentangSurah = buatRentangSurahTarget(
                    siswa.targetAktif.surahAwal,
                    siswa.targetAktif.surahAkhir
                );

                if (rentangSurah.length === 0) {
                    dropdown.value = '30';
                    return;
                }

                // Simpan ke QURAN_JUZ
                QURAN_JUZ['target_aktif'] = rentangSurah;

                // Buat label ringkas dengan nama surah murni
                const jumlahSurah = rentangSurah.length;
                const namaAwalMurni = ekstrakNamaSurah(siswa.targetAktif.surahAwal) || rentangSurah[0].nama;
                const namaAkhirMurni = ekstrakNamaSurah(siswa.targetAktif.surahAkhir) || rentangSurah[rentangSurah.length - 1].nama;
                const labelOpsi = `Target Aktif (${jumlahSurah} Surah: ${namaAwalMurni} – ${namaAkhirMurni})`;

                // Tambahkan opsi baru di posisi paling atas
                const newOption = document.createElement('option');
                newOption.value = 'target_aktif';
                newOption.textContent = labelOpsi;
                newOption.selected = true;
                dropdown.insertBefore(newOption, dropdown.firstChild);

                // Set value dropdown
                dropdown.value = 'target_aktif';
            }

            // ── Render Tabel Surah dengan Status Real dari Database ─────────────
            function renderSurahPerJuz(juzKey) {
                const tbody = document.getElementById('tbodySurahHafalan');
                if (!tbody) return;

                const surahArray = QURAN_JUZ[juzKey] || QURAN_JUZ['30'];

                // Ambil setoran siswa aktif dari DB
                const setoranList = siswaAktif ? (SETORAN_PER_SISWA[siswaAktif.id] || []) : [];

                // Buat index: normKey → max ayat yang sudah disetor
                const setoranMap = {};
                setoranList.forEach(s => {
                    const k = normNama(s.surah);
                    const maxA = parseInt(s.ayat_akhir || 0);
                    if (!setoranMap[k] || maxA > setoranMap[k]) setoranMap[k] = maxA;
                });

                tbody.innerHTML = surahArray.map((s, idx) => {
                    const k = normNama(s.nama);
                    const maxSetoran = setoranMap[k] || 0;
                    const sudahSelesai = maxSetoran >= s.ayat;

                    let statusBadge;
                    if (sudahSelesai) {
                        statusBadge = `<span class="hafalan-badge hafalan-badge-selesai"><i class="bi bi-check-circle-fill me-1"></i>Selesai</span>`;
                    } else if (maxSetoran > 0) {
                        statusBadge = `<span class="hafalan-badge hafalan-badge-berjalan"><i class="bi bi-clock-history me-1"></i>Sedang Berjalan</span>`;
                    } else {
                        statusBadge = `<span class="hafalan-badge hafalan-badge-belum">Belum Setor</span>`;
                    }

                    const escapedNama = escHtml(s.nama).replace(/'/g, "\\'");
                    const escapedArab = (s.arab || '').replace(/'/g, "\\'");
                    const safeKey = s.key || '';
                    const targetAyatText = s.keterangan ? s.keterangan : `Ayat 1–${s.ayat}`;

                    // Tombol + dinonaktifkan & berubah ikon centang jika seluruh ayat sudah selesai
                    const tombolAksi = sudahSelesai
                        ? `<button type="button" class="btn-setoran-plus" disabled
                                   title="Seluruh ayat ${escHtml(s.nama)} sudah disetor"
                                   style="opacity:.45; cursor:not-allowed; background:#D1FAE5; border-color:#6EE7B7; color:#065F46;">
                               <i class="bi bi-check-lg"></i>
                           </button>`
                        : `<button type="button" class="btn-setoran-plus" title="Catat Setoran ${escHtml(s.nama)}"
                                   onclick="bukaLembarSetoran('${escapedNama}', ${s.ayat}, ${maxSetoran})">
                               <i class="bi bi-plus-lg"></i>
                           </button>`;

                    return `<tr>
                                            <td style="color:#94A3B8; font-size:13px; vertical-align:middle;">${idx + 1}.</td>
                                            <td class="cell-baca-surah"
                                                title="Klik untuk membuka Mushaf Surah ${escHtml(s.nama)}"
                                                onclick="bukaMushaf(${s.no}, '${escapedNama}', '${escapedArab}', '${safeKey}')"
                                                style="vertical-align:middle; cursor:pointer;">
                                                <div class="d-flex align-items-center justify-content-between gap-2 py-1">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-book-half text-success" style="font-size:15px;"></i>
                                                        <span class="hafalan-surah-nama fw-semibold text-dark">
                                                            ${escHtml(s.nama)} &ndash; <span class="hafalan-arab" style="font-family:'Amiri', serif; font-size:18px;">${s.arab}</span>
                                                        </span>
                                                    </div>
                                                    <span class="badge-baca-mushaf">
                                                        <i class="bi bi-book-half"></i> Baca Mushaf
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="cell-baca-surah"
                                                title="Klik untuk membuka Mushaf Surah ${escHtml(s.nama)}"
                                                onclick="bukaMushaf(${s.no}, '${escapedNama}', '${escapedArab}', '${safeKey}')"
                                                style="color:#475569; font-size:13.5px; vertical-align:middle; cursor:pointer;">
                                                <span>${targetAyatText}</span>
                                            </td>
                                            <td class="text-center" style="vertical-align:middle;">${statusBadge}</td>
                                            <td class="col-aksi" style="vertical-align:middle;">${tombolAksi}</td>
                                        </tr>`;
                }).join('');
            }

            // ── Render Riwayat Setoran dari Database ─────────────────────────────
            function renderRiwayatSetoran(siswaId) {
                const tbody = document.getElementById('tbodyRiwayatSetoran');
                const counter = document.getElementById('totalSetoranCount');
                const list = SETORAN_PER_SISWA[siswaId] || [];

                if (counter) counter.textContent = list.length;

                if (!tbody) return;
                if (list.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted small">Belum ada riwayat setoran hafalan yang tercatat untuk siswa ini.</td></tr>`;
                    return;
                }

                tbody.innerHTML = list.slice(0, 15).map((s, idx) => {
                    const tgl = s.tanggal_setor ? s.tanggal_setor.substring(0, 10) : '-';
                    const nilaiH = s.nilai_hafalan ?? '–';
                    let kualBadge;
                    if (nilaiH >= 80) {
                        kualBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">A (${nilaiH})</span>`;
                    } else if (nilaiH >= 75) {
                        kualBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">AB (${nilaiH})</span>`;
                    } else if (nilaiH >= 65) {
                        kualBadge = `<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill">B (${nilaiH})</span>`;
                    } else if (nilaiH >= 60) {
                        kualBadge = `<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">BC (${nilaiH})</span>`;
                    } else if (nilaiH >= 55) {
                        kualBadge = `<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">C (${nilaiH})</span>`;
                    } else if (nilaiH >= 50) {
                        kualBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">D (${nilaiH})</span>`;
                    } else {
                        kualBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">E (${nilaiH})</span>`;
                    }
                    return `<tr>
                                            <td class="ps-3 text-muted small">${idx + 1}</td>
                                            <td class="text-nowrap small text-secondary fw-semibold">${tgl}</td>
                                            <td class="fw-bold text-dark">${escHtml(s.surah)}</td>
                                            <td class="text-muted small">${s.ayat_awal}–${s.ayat_akhir}</td>
                                            <td>${kualBadge}</td>
                                            <td class="pe-3 text-center text-nowrap">
                                                <div class="d-inline-flex gap-1 align-items-center">
                                                <button type="button"
                                                        class="btn btn-sm rounded-pill px-2 py-1"
                                                        style="background:#ECFDF5; color:#065F46; border:1px solid #6EE7B7; font-size:11px;"
                                                        title="Lihat detail"
                                                        onclick="bukaDetailSetoran(${s.id}, '${escHtml(s.surah).replace(/'/g,"\\'")}', ${s.ayat_awal}, ${s.ayat_akhir}, ${nilaiH}, '${tgl}', '${escHtml(s.catatan || '').replace(/'/g,"\\'")}')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm rounded-pill px-2 py-1"
                                                        style="background:#EFF6FF; color:#2563EB; border:1px solid #BFDBFE; font-size:11px;"
                                                        title="Edit setoran"
                                                        onclick="bukaEditSetoran(${s.id}, '${escHtml(s.surah).replace(/'/g,"\\'")}', ${s.ayat_awal}, ${s.ayat_akhir}, ${s.nilai_hafalan}, '${tgl}', '${escHtml(s.catatan || '').replace(/'/g,"\\'")}')">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm rounded-pill px-2 py-1 js-delete-setoran-btn"
                                                        style="background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; font-size:11px;"
                                                        title="Hapus setoran"
                                                        aria-label="Hapus setoran"
                                                        data-delete-url="${'{{ route("ustadz.hafalan.destroy", ":id") }}'.replace(':id', s.id)}"
                                                        data-surah="${escHtml(s.surah)}"
                                                        data-ayat-range="${s.ayat_awal}–${s.ayat_akhir}">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                                </div>
                                            </td>
                                        </tr>`;
                }).join('');
            }

            // ── Buka Modal Detail Setoran ─────────────────────────────────────────
            window.bukaDetailSetoran = function (id, surah, ayatAwal, ayatAkhir, nilai, tanggal, catatan) {
                // Hitung label predikat dari nilai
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

                document.getElementById('detailSetoranNama').textContent    = siswaAktif ? siswaAktif.nama : '–';
                document.getElementById('detailSetoranNis').textContent     = siswaAktif ? siswaAktif.nis  : '–';
                document.getElementById('detailSetoranTanggal').textContent = tanggal;
                document.getElementById('detailSetoranSurah').textContent   = surah;
                document.getElementById('detailSetoranAyat').textContent    = `${ayatAwal}–${ayatAkhir}`;
                document.getElementById('detailSetoranNilai').textContent   = predikat;
                document.getElementById('detailSetoranCatatan').textContent = catatan || '–';

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailSetoran')).show();
            };

            // ── Buka Modal Edit Setoran ───────────────────────────────────────────
            window.bukaEditSetoran = function (id, surah, ayatAwal, ayatAkhir, nilai, tanggal, catatan) {
                const urlUpdate = '{{ route("ustadz.hafalan.update", ":id") }}'.replace(':id', id);
                document.getElementById('formEditSetoran').action = urlUpdate;

                document.getElementById('editModalJudulSurah').textContent = 'Edit Setoran – ' + surah;
                document.getElementById('editModalSubInfo').textContent = 'Ayat ' + ayatAwal + '–' + ayatAkhir;
                document.getElementById('editModalNamaSantri').textContent = siswaAktif ? siswaAktif.nama : '–';
                document.getElementById('editModalNisSantri').textContent = 'NIS: ' + (siswaAktif ? siswaAktif.nis : '–');
                document.getElementById('editModalAvatarSantri').textContent = siswaAktif ? siswaAktif.inisial : '–';

                document.getElementById('editModalAyatAwal').value  = ayatAwal;
                document.getElementById('editModalAyatAkhir').value = ayatAkhir;
                document.getElementById('editModalNilai').value     = nilai;
                document.getElementById('editModalTanggal').value   = tanggal;
                document.getElementById('editModalCatatan').value   = catatan;

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditSetoran')).show();
            };

            // ── Custom Delete Confirmation Modal (Hapus Setoran) ─────────────────
            (function () {
                const modal = document.getElementById('deleteSetoranModal');
                const form = document.getElementById('deleteSetoranForm');
                const infoEl = document.getElementById('deleteSetoranInfo');
                const cancelBtn = document.getElementById('deleteSetoranCancelBtn');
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
                    infoEl.textContent = ayatRange ? `${surah} (Ayat ${ayatRange})` : surah;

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
                    const button = event.target.closest('.js-delete-setoran-btn');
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

            // ── Buka Lembar Setoran Eksklusif ────────────────────────────────────
            // maxSetoranAkhir: ayat_akhir tertinggi yang sudah disetor (0 jika belum pernah)
            window.bukaLembarSetoran = function (surahNama, totalAyat, maxSetoranAkhir) {
                if (!siswaAktif) {
                    alert('Silakan pilih santri terlebih dahulu di panel kiri!');
                    return;
                }

                maxSetoranAkhir = parseInt(maxSetoranAkhir || 0, 10);
                const ayatBerikutnya = maxSetoranAkhir > 0 ? maxSetoranAkhir + 1 : 1;
                const adaRiwayat = maxSetoranAkhir > 0;

                document.getElementById('modalInputSiswaId').value = siswaAktif.id;
                document.getElementById('modalInputSurahNama').value = surahNama;
                document.getElementById('wrapPilihSurahBebas').style.display = 'none';

                document.getElementById('modalJudulSurah').textContent = 'Surah ' + surahNama;
                document.getElementById('modalSubInfo').textContent = 'Target: Ayat 1 s/d ' + totalAyat;
                document.getElementById('modalNamaSantri').textContent = siswaAktif.nama;
                document.getElementById('modalNisSantri').textContent = 'NIS: ' + siswaAktif.nis;
                document.getElementById('modalAvatarSantri').textContent = siswaAktif.inisial;
                document.getElementById('modalBadgeTotalAyat').textContent = 'Total ' + totalAyat + ' Ayat';

                const inputAwal  = document.getElementById('modalInputAyatAwal');
                const inputAkhir = document.getElementById('modalInputAyatAkhir');
                const infoResume = document.getElementById('infoAutoResume');

                // ── Set nilai & atribut Dari Ayat ─────────────────────────────
                inputAwal.value = ayatBerikutnya;
                inputAwal.min   = ayatBerikutnya;
                inputAwal.max   = totalAyat;

                if (adaRiwayat) {
                    // Kunci input — tidak boleh mundur ke ayat yang sudah disetor
                    inputAwal.setAttribute('readonly', 'readonly');
                    inputAwal.style.background  = '#F1F5F9';
                    inputAwal.style.cursor      = 'not-allowed';
                    inputAwal.style.color       = '#475569';
                    if (infoResume) {
                        infoResume.style.display = 'block';
                        infoResume.innerHTML =
                            `<i class="bi bi-lock-fill me-1" style="color:#0D9488;"></i>` +
                            `Otomatis melanjutkan setelah ayat terakhir yang disetor ` +
                            `<strong>(Ayat 1–${maxSetoranAkhir})</strong>.`;
                    }
                } else {
                    // Surah belum pernah disetor — biarkan input bebas diedit
                    inputAwal.removeAttribute('readonly');
                    inputAwal.style.background = '';
                    inputAwal.style.cursor     = '';
                    inputAwal.style.color      = '';
                    if (infoResume) infoResume.style.display = 'none';
                }

                // ── Set nilai & atribut Sampai Ayat ──────────────────────────
                inputAkhir.value = totalAyat;
                inputAkhir.min   = ayatBerikutnya;
                inputAkhir.max   = totalAyat;

                document.getElementById('modalAyatError').style.display = 'none';

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalInputSetoran')).show();
            };

            // ── Setoran Bebas (pilih surah sendiri) ─────────────────────────────
            window.bukaSetoranBebas = function () {
                if (!siswaAktif) {
                    alert('Silakan pilih santri terlebih dahulu di panel kiri!');
                    return;
                }

                document.getElementById('modalInputSiswaId').value = siswaAktif.id;
                document.getElementById('wrapPilihSurahBebas').style.display = 'block';

                document.getElementById('modalJudulSurah').textContent = 'Setoran Bebas (Pilih Surah)';
                document.getElementById('modalSubInfo').textContent = 'Pilih surah dari 114 surah Al-Qur\'an';
                document.getElementById('modalNamaSantri').textContent = siswaAktif.nama;
                document.getElementById('modalNisSantri').textContent = 'NIS: ' + siswaAktif.nis;
                document.getElementById('modalAvatarSantri').textContent = siswaAktif.inisial;
                document.getElementById('modalBadgeTotalAyat').textContent = 'Surah Bebas';

                document.getElementById('selectSurahBebas').value = '';
                document.getElementById('modalAyatError').style.display = 'none';

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalInputSetoran')).show();
            };

            // Sinkronisasi pilihan surah bebas
            document.getElementById('selectSurahBebas')?.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                const ayat = parseInt(opt.getAttribute('data-ayat') || '10');

                document.getElementById('modalInputSurahNama').value = this.value;
                document.getElementById('modalInputAyatAwal').value = 1;
                document.getElementById('modalInputAyatAwal').max = ayat;
                document.getElementById('modalInputAyatAkhir').value = ayat;
                document.getElementById('modalInputAyatAkhir').max = ayat;
                document.getElementById('modalBadgeTotalAyat').textContent = 'Total ' + ayat + ' Ayat';
            });

            // ── Cache memori mushaf agar surah yang pernah dibuka langsung instan ─────
            const mushafCache = {};

            // ── Buka Modal Mushaf Interaktif (Online API Al-Qur'an Kemenag RI) ────────
            window.bukaMushaf = function (noSurah, namaSurah, arabSurah, mockKey) {
                const modalEl = document.getElementById('modalBacaSurah');
                const modalJudul = document.getElementById('mushafJudul');
                const modalSubjudul = document.getElementById('mushafSubjudul');
                const tubuh = document.getElementById('mushafBody');
                const inputAyat = document.getElementById('inputAyatMushaf');

                modalJudul.innerHTML = `${escHtml(namaSurah)} <span class="mushaf-judul-arab ms-2">${arabSurah || ''}</span> <span style="font-size:14px; color:#64748B;">(QS. ${noSurah})</span>`;
                modalSubjudul.textContent = 'Memuat ayat dan terjemahan...';
                inputAyat.value = '';
                inputAyat.max = '';

                tubuh.innerHTML = `
                                        <div class="text-center py-5">
                                            <div class="spinner-border" style="color:#11756D; width:2.5rem; height:2.5rem;" role="status"></div>
                                            <div class="mt-3 text-muted small fw-semibold">Mengambil ayat-ayat Surah ${escHtml(namaSurah)}...</div>
                                        </div>`;

                bootstrap.Modal.getOrCreateInstance(modalEl).show();

                // 1. Cek Cache Memori
                if (mushafCache[noSurah]) {
                    renderDataMushaf(mushafCache[noSurah]);
                    return;
                }

                // 2. Fetch ke API Publik Al-Qur'an Indonesia (EQuran.id API v2)
                fetch(`https://equran.id/api/v2/surat/${noSurah}`)
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(json => {
                        if (json && json.data && json.data.ayat) {
                            mushafCache[noSurah] = json.data;
                            renderDataMushaf(json.data);
                        } else {
                            throw new Error('Data ayat kosong');
                        }
                    })
                    .catch(err => {
                        console.warn('API Utama gagal, mencoba data cadangan/mock...', err);
                        // 3. Fallback jika ada di MUSHAF_MOCK lokal
                        if (mockKey && MUSHAF_MOCK[mockKey]) {
                            renderDataFromMock(MUSHAF_MOCK[mockKey]);
                        } else {
                            tubuh.innerHTML = `
                                                    <div class="text-center py-5 text-muted">
                                                        <i class="bi bi-wifi-off fs-1 d-block mb-2 text-warning"></i>
                                                        <div class="fw-bold text-dark">Tidak Dapat Memuat Ayat Online</div>
                                                        <div class="small mt-1 text-secondary" style="max-width:360px; margin:0 auto;">
                                                            Pastikan koneksi internet Anda aktif untuk membaca mushaf Surah ${escHtml(namaSurah)}.
                                                        </div>
                                                        <button type="button" class="btn btn-sm text-white mt-3 rounded-pill px-4" style="background:#11756D;"
                                                                onclick="bukaMushaf(${noSurah}, '${escHtml(namaSurah).replace(/'/g, "\\'")}', '${(arabSurah || '').replace(/'/g, "\\'")}', '${mockKey || ''}')">
                                                            <i class="bi bi-arrow-clockwise me-1"></i>Coba Lagi
                                                        </button>
                                                    </div>`;
                        }
                    });

                function renderDataMushaf(data) {
                    const surahNo = data.nomor || noSurah;
                    modalJudul.innerHTML = `
                                            <span>${escHtml(data.namaLatin || namaSurah)}</span>
                                            <span class="mushaf-judul-arab ms-2">${data.nama || arabSurah || ''}</span>
                                            <span class="badge bg-white text-dark ms-2 fw-semibold" style="font-size:12px;">QS. ${surahNo}</span>
                                        `;
                    modalSubjudul.innerHTML = `
                                            <span class="text-white-50">Arti:</span> <strong class="text-white">${escHtml(data.arti || '')}</strong> &bull;
                                            <span class="text-white-50">Jumlah:</span> <strong class="text-white">${data.jumlahAyat || (data.ayat ? data.ayat.length : 0)} Ayat</strong> &bull;
                                            <span class="badge text-white border border-light-subtle px-2 py-0.5 rounded-pill" style="font-size:10.5px; background:rgba(255,255,255,0.18);">${data.tempatTurun || 'Makkiyah'}</span>
                                        `;

                    let bismillahHtml = '';
                    // Surah selain Al-Fatihah (1) dan At-Taubah (9) diberi hiasan Basmalah
                    if (parseInt(surahNo) !== 1 && parseInt(surahNo) !== 9) {
                        bismillahHtml = `
                                                <div class="text-center py-3 mb-4 rounded-3" style="background:#FFFFFF; border:1px solid #E2E8F0; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
                                                    <p class="m-0" style="font-family:'Amiri', 'Traditional Arabic', serif; font-size:26px; color:#11756D; line-height:2;">
                                                        بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
                                                    </p>
                                                    <span class="text-muted" style="font-size:12px;">Dengan nama Allah Yang Maha Pengasih lagi Maha Penyayang</span>
                                                </div>
                                            `;
                    }

                    let opsi = '<option value="">Lompat ke Ayat...</option>';
                    const jumlahAyatSurah = data.jumlahAyat || (data.ayat ? data.ayat.length : 0);
                    const ayatCards = (data.ayat || []).map(ayat => {
                        const noAyat = ayat.nomorAyat;
                        opsi += `<option value="${noAyat}">Ayat ${noAyat}</option>`;
                        return `
                                                <article class="card-ayat-mushaf" id="mushafAyat-${noAyat}">
                                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                                        <span class="nomor-ayat-mushaf" title="Ayat ke-${noAyat}">${noAyat}</span>
                                                        <p class="teks-arab-mushaf">${ayat.teksArab}</p>
                                                    </div>
                                                    <div class="pt-2 border-top">
                                                        <p class="mb-1 fw-semibold" style="color:#0D9488; font-size:14px; line-height:1.6;">${escHtml(ayat.teksLatin)}</p>
                                                        <p class="mb-0 text-secondary" style="font-size:14px; line-height:1.65;">${escHtml(ayat.teksIndonesia)}</p>
                                                    </div>
                                                </article>
                                            `;
                    }).join('');

                    tubuh.innerHTML = bismillahHtml + ayatCards;
                    // Set batas max input sesuai jumlah ayat surah ini
                    inputAyat.max = jumlahAyatSurah;
                    inputAyat.placeholder = `1–${jumlahAyatSurah}`;
                    inputAyat.value = '';
                    tubuh.scrollTop = 0;
                }

                function renderDataFromMock(mock) {
                    const surahNo = mock.no || noSurah;
                    modalJudul.innerHTML = `
                                            <span>${escHtml(mock.nama)}</span>
                                            <span class="mushaf-judul-arab ms-2">${mock.arab}</span>
                                            <span class="badge bg-white text-dark ms-2 fw-semibold" style="font-size:12px;">QS. ${surahNo}</span>
                                        `;
                    modalSubjudul.innerHTML = `
                                            <span class="text-white-50">Arti:</span> <strong class="text-white">${escHtml(mock.arti)}</strong> &bull;
                                            <span class="text-white-50">Jumlah:</span> <strong class="text-white">${mock.jumlah} Ayat</strong> &bull;
                                            <span class="badge text-white border border-light-subtle px-2 py-0.5 rounded-pill" style="font-size:10.5px; background:rgba(255,255,255,0.18);">${mock.golongan}</span>
                                        `;

                    let bismillahHtml = '';
                    if (parseInt(surahNo) !== 1 && parseInt(surahNo) !== 9) {
                        bismillahHtml = `
                                                <div class="text-center py-3 mb-4 rounded-3" style="background:#FFFFFF; border:1px solid #E2E8F0; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
                                                    <p class="m-0" style="font-family:'Amiri', 'Traditional Arabic', serif; font-size:26px; color:#11756D; line-height:2;">
                                                        بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
                                                    </p>
                                                    <span class="text-muted" style="font-size:12px;">Dengan nama Allah Yang Maha Pengasih lagi Maha Penyayang</span>
                                                </div>
                                            `;
                    }

                    let opsi = '<option value="">Lompat ke Ayat...</option>';
                    const jumlahAyatMock = mock.jumlah || mock.ayat.length;
                    const ayatCards = mock.ayat.map((ayat, idx) => {
                        const noAyat = idx + 1;
                        opsi += `<option value="${noAyat}">Ayat ${noAyat}</option>`;
                        return `
                                                <article class="card-ayat-mushaf" id="mushafAyat-${noAyat}">
                                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                                        <span class="nomor-ayat-mushaf" title="Ayat ke-${noAyat}">${noAyat}</span>
                                                        <p class="teks-arab-mushaf">${ayat.arab}</p>
                                                    </div>
                                                    <div class="pt-2 border-top">
                                                        <p class="mb-1 fw-semibold" style="color:#0D9488; font-size:14px; line-height:1.6;">${escHtml(ayat.latin)}</p>
                                                        <p class="mb-0 text-secondary" style="font-size:14px; line-height:1.65;">${escHtml(ayat.arti)}</p>
                                                    </div>
                                                </article>
                                            `;
                    }).join('');

                    tubuh.innerHTML = bismillahHtml + ayatCards;
                    // Set batas max input sesuai jumlah ayat surah ini
                    inputAyat.max = jumlahAyatMock;
                    inputAyat.placeholder = `1–${jumlahAyatMock}`;
                    inputAyat.value = '';
                    tubuh.scrollTop = 0;
                }
            };

            // ── Event: tombol Lompat & Enter pada input ayat mushaf ─────────────
            function lompatKeAyat() {
                const inputAyat = document.getElementById('inputAyatMushaf');
                const tubuh = document.getElementById('mushafBody');
                const no = parseInt(inputAyat.value, 10);
                const maxAyat = parseInt(inputAyat.max, 10) || 0;

                if (!no || no < 1) {
                    inputAyat.style.borderColor = '#EF4444';
                    setTimeout(() => { inputAyat.style.borderColor = ''; }, 1500);
                    return;
                }
                if (maxAyat > 0 && no > maxAyat) {
                    inputAyat.style.borderColor = '#EF4444';
                    inputAyat.title = `Maksimal ayat: ${maxAyat}`;
                    setTimeout(() => { inputAyat.style.borderColor = ''; inputAyat.title = ''; }, 2000);
                    return;
                }

                tubuh.querySelectorAll('.card-ayat-mushaf').forEach(el => el.classList.remove('aktif'));
                const target = document.getElementById('mushafAyat-' + no);
                if (target) {
                    target.classList.add('aktif');
                    tubuh.scrollTo({ top: target.offsetTop - tubuh.offsetTop - 15, behavior: 'smooth' });
                }
            }

            document.getElementById('btnLompatAyat')?.addEventListener('click', lompatKeAyat);
            document.getElementById('inputAyatMushaf')?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); lompatKeAyat(); }
            });
            // ── Event: ganti pilihan Juz ─────────────────────────────────────────
            document.getElementById('selectJuzHafalan')?.addEventListener('change', function () {
                renderSurahPerJuz(this.value);
            });

            // ── Event: klik kartu siswa di panel kiri ───────────────────────────
            document.getElementById('listHafalanSiswa')?.addEventListener('click', function (e) {
                const card = e.target.closest('.hafalan-siswa-card');
                if (!card) return;

                siswaAktif = {
                    id: card.getAttribute('data-id'),
                    nama: card.getAttribute('data-nama'),
                    nis: card.getAttribute('data-nis'),
                    inisial: card.getAttribute('data-inisial') || 'S'
                };

                // Ambil data target aktif jika ada
                const hasTarget = card.getAttribute('data-has-target') === '1';

                if (hasTarget) {
                    const surahAwal = card.getAttribute('data-surah-awal');
                    const surahAkhir = card.getAttribute('data-surah-akhir');

                    if (surahAwal && surahAkhir && surahAwal !== '' && surahAkhir !== '') {
                        siswaAktif.targetAktif = {
                            surahAwal: surahAwal.trim(),
                            surahAkhir: surahAkhir.trim()
                        };
                    }
                }

                document.querySelectorAll('.hafalan-siswa-card').forEach(el => el.classList.remove('aktif'));
                card.classList.add('aktif');

                document.getElementById('hafalanEmpty').style.display = 'none';
                document.getElementById('hafalanSurahArea').style.display = 'block';
                document.getElementById('displayNamaSantriHafalan').textContent = siswaAktif.nama;

                // Update dropdown dengan target aktif (jika ada)
                updateDropdownTargetAktif(siswaAktif);

                const juzDipilih = document.getElementById('selectJuzHafalan')?.value || '30';
                renderSurahPerJuz(juzDipilih);
                renderRiwayatSetoran(siswaAktif.id);
            });

            // ── Event: klik tombol baca mushaf di tabel surah ────────────────────
            document.getElementById('tbodySurahHafalan')?.addEventListener('click', function (e) {
                const btnBaca = e.target.closest('.btn-baca-mushaf');
                if (btnBaca) {
                    e.stopPropagation();
                    bukaMushaf(btnBaca.getAttribute('data-key'), btnBaca.getAttribute('data-nama'));
                }
            });

            // ── Validasi form sebelum submit ─────────────────────────────────────
            document.getElementById('formSetoranModal')?.addEventListener('submit', function (e) {
                const awal = parseInt(document.getElementById('modalInputAyatAwal').value, 10);
                const akhir = parseInt(document.getElementById('modalInputAyatAkhir').value, 10);
                const surah = document.getElementById('modalInputSurahNama').value.trim();
                const err = document.getElementById('modalAyatError');

                if (!surah) {
                    e.preventDefault();
                    err.textContent = 'Pilih surah yang disetor terlebih dahulu!';
                    err.style.display = 'block';
                    return false;
                }
                if (akhir < awal) {
                    e.preventDefault();
                    err.textContent = 'Ayat akhir tidak boleh lebih kecil dari ayat awal!';
                    err.style.display = 'block';
                    return false;
                }
                err.style.display = 'none';
                return true;
            });

            // ── Filter pencarian siswa panel kiri ────────────────────────────────
            document.getElementById('searchHafalanSiswa')?.addEventListener('input', function () {
                const kw = this.value.toLowerCase().trim();
                document.querySelectorAll('#listHafalanSiswa .hafalan-siswa-card').forEach(c => {
                    const n = (c.getAttribute('data-nama') || '').toLowerCase();
                    const s = (c.getAttribute('data-nis') || '').toLowerCase();
                    c.style.display = (n.includes(kw) || s.includes(kw)) ? '' : 'none';
                });
            });

            // ── Auto-pilih siswa jika ada query siswa_id setelah simpan setoran ──
            @if($selectedSiswa)
                (function () {
                    const card = document.querySelector('.hafalan-siswa-card[data-id="{{ $selectedSiswa->id }}"]');
                    if (card) card.click();
                })();
            @endif

                            })();
    </script>
@endsection