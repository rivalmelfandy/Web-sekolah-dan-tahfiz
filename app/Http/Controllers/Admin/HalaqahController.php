<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHalaqahRequest;
use App\Http\Requests\Admin\UpdateHalaqahRequest;
use App\Models\Halaqah;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HalaqahController extends Controller
{
    /**
     * Daftar seluruh halaqah beserta ustadz pembimbing dan jumlah siswa.
     */
    public function index(Request $request): View
    {
        $halaqahList = Halaqah::with([
            'ustadz:id,nama_lengkap',
            'siswa' => fn ($q) => $q->orderBy('nama_lengkap')->select(['id', 'nama_lengkap', 'nip_nis', 'halaqah_id']),
        ])
            ->withCount(['siswa'])
            ->orderBy('kode_halaqah')
            ->paginate(20)
            ->withQueryString();

        return view('admin.halaqah.index', compact('halaqahList'));
    }

    /**
     * Form tambah halaqah baru.
     * Hanya menampilkan siswa yang belum memiliki kelompok halaqah.
     */
    public function create(): View
    {
        $ustadzList = User::where('role', UserRole::Ustadz)
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nip_nis']);

        // Hanya siswa yang belum masuk halaqah mana pun.
        $siswaList = User::where('role', UserRole::Siswa)
            ->whereNull('halaqah_id')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nip_nis', 'halaqah_id']);

        return view('admin.halaqah.create', compact('ustadzList', 'siswaList'));
    }

    /**
     * Simpan halaqah baru.
     * Setelah record halaqah dibuat, perbarui halaqah_id untuk siswa yang dicentang.
     * Validasi ketat: semua siswa_ids wajib belum memiliki halaqah_id.
     */
    public function store(StoreHalaqahRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $siswaIds = array_map('intval', $data['siswa_ids'] ?? []);

        // Validasi ketat: pastikan tidak ada siswa yang sudah terdaftar di halaqah lain.
        if (! empty($siswaIds)) {
            $sudahPunyaHalaqah = User::where('role', UserRole::Siswa)
                ->whereIn('id', $siswaIds)
                ->whereNotNull('halaqah_id')
                ->pluck('nama_lengkap');

            if ($sudahPunyaHalaqah->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'siswa_ids' => 'Salah satu siswa yang dipilih sudah terdaftar di kelompok halaqah lain. Keluarkan dari halaqah sebelumnya terlebih dahulu.',
                ]);
            }
        }

        $halaqah = Halaqah::create([
            'kode_halaqah' => $data['kode_halaqah'],
            'nama_halaqah' => $data['nama_halaqah'],
            'ustadz_id' => $data['ustadz_id'] ?? null,
            'target_juz' => 'Juz 29 - 30',
        ]);

        // Tetapkan halaqah_id untuk siswa yang dicentang (hanya role=siswa).
        if (! empty($siswaIds)) {
            User::where('role', UserRole::Siswa)
                ->whereIn('id', $siswaIds)
                ->whereNull('halaqah_id')
                ->update(['halaqah_id' => $halaqah->id]);
        }

        return redirect()
            ->route('admin.halaqah.index')
            ->with('success', 'Halaqah berhasil ditambahkan.');
    }

    /**
     * Form edit halaqah.
     * Daftar siswa hanya menampilkan: anggota halaqah ini + siswa yang belum punya halaqah.
     */
    public function edit(Halaqah $halaqah): View
    {
        $ustadzList = User::where('role', UserRole::Ustadz)
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nip_nis']);

        // Hanya siswa milik halaqah ini ATAU yang belum masuk halaqah mana pun.
        $siswaList = User::where('role', UserRole::Siswa)
            ->where(function ($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id)
                    ->orWhereNull('halaqah_id');
            })
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nip_nis', 'halaqah_id']);

        // ID siswa yang saat ini tergabung di halaqah ini (untuk state awal checkbox).
        $siswaHalaqahIni = $siswaList
            ->where('halaqah_id', $halaqah->id)
            ->pluck('id')
            ->toArray();

        return view('admin.halaqah.edit', compact('halaqah', 'ustadzList', 'siswaList', 'siswaHalaqahIni'));
    }

    /**
     * Perbarui data halaqah dan sinkronkan keanggotaan siswa.
     *
     * - Siswa dicentang → halaqah_id = $halaqah->id
     * - Siswa sebelumnya di halaqah ini tapi tidak dicentang → halaqah_id = null
     * - Validasi ketat: siswa_ids hanya boleh dari anggota halaqah ini atau yang belum punya halaqah.
     */
    public function update(UpdateHalaqahRequest $request, Halaqah $halaqah): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['target_juz'])) {
            $data['target_juz'] = 'Juz 29 - 30';
        }

        $siswaIds = array_map('intval', $data['siswa_ids'] ?? []);

        // Validasi ketat: pastikan semua siswa_ids berasal dari halaqah ini atau belum punya halaqah.
        if (! empty($siswaIds)) {
            $tidakValid = User::where('role', UserRole::Siswa)
                ->whereIn('id', $siswaIds)
                ->whereNotNull('halaqah_id')
                ->where('halaqah_id', '!=', $halaqah->id)
                ->pluck('nama_lengkap');

            if ($tidakValid->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'siswa_ids' => 'Salah satu siswa yang dipilih sudah terdaftar di kelompok halaqah lain. Keluarkan dari halaqah sebelumnya terlebih dahulu.',
                ]);
            }
        }

        $halaqah->update([
            'kode_halaqah' => $data['kode_halaqah'],
            'nama_halaqah' => $data['nama_halaqah'],
            'ustadz_id' => $data['ustadz_id'] ?? null,
            'target_juz' => $data['target_juz'],
        ]);

        // Lepaskan dulu semua anggota lama halaqah ini yang tidak ada di daftar terpilih.
        User::where('role', UserRole::Siswa)
            ->where('halaqah_id', $halaqah->id)
            ->when(! empty($siswaIds), fn ($q) => $q->whereNotIn('id', $siswaIds))
            ->update(['halaqah_id' => null]);

        // Tetapkan halaqah_id untuk siswa terpilih (yang belum punya halaqah atau sudah di halaqah ini).
        if (! empty($siswaIds)) {
            User::where('role', UserRole::Siswa)
                ->whereIn('id', $siswaIds)
                ->where(function ($q) use ($halaqah) {
                    $q->whereNull('halaqah_id')
                        ->orWhere('halaqah_id', $halaqah->id);
                })
                ->update(['halaqah_id' => $halaqah->id]);
        }

        return redirect()
            ->route('admin.halaqah.index')
            ->with('success', 'Data halaqah berhasil diperbarui.');
    }

    /**
     * Hapus halaqah.
     * FK users.halaqah_id ON DELETE SET NULL ditangani database.
     */
    public function destroy(Halaqah $halaqah): RedirectResponse
    {
        $halaqah->delete();

        return redirect()
            ->route('admin.halaqah.index')
            ->with('success', 'Halaqah berhasil dihapus.');
    }
}
