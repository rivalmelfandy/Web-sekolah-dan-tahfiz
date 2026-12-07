<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    /**
     * Tampilkan daftar semua periode (dipakai di modal via AJAX partial,
     * atau bisa juga halaman terpisah — saat ini hanya digunakan dari modal
     * di halaman Rekap Tahfidz).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
                'max:9',
            ],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'tahun_ajaran.regex' => 'Format tahun ajaran: YYYY/YYYY, contoh: 2026/2027.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ]);

        // Validasi konsistensi tahun ajaran (selisih tepat 1 tahun)
        [$tahunMulai, $tahunAkhir] = explode('/', $data['tahun_ajaran']);
        if ((int) $tahunAkhir - (int) $tahunMulai !== 1) {
            return back()
                ->withInput()
                ->withErrors(['tahun_ajaran' => 'Selisih tahun ajaran harus tepat 1 tahun, contoh: 2026/2027.']);
        }

        // Cegah duplikasi
        $sudahAda = Periode::where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors(['tahun_ajaran' => 'Periode ' . $data['tahun_ajaran'] . ' Semester ' . $data['semester'] . ' sudah terdaftar.']);
        }

        Periode::create([
            'tahun_ajaran' => $data['tahun_ajaran'],
            'semester' => $data['semester'],
            'is_active' => false,
        ]);

        return back()->with('success', 'Periode TA ' . $data['tahun_ajaran'] . ' – Semester ' . $data['semester'] . ' berhasil ditambahkan.');
    }

    /**
     * Aktifkan satu periode dan nonaktifkan semua periode lain.
     * Diakses via POST /admin/periodes/{periode}/aktifkan.
     */
    public function aktifkan(Periode $periode): RedirectResponse
    {
        // Nonaktifkan semua periode terlebih dahulu
        Periode::where('id', '!=', $periode->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $periode->update(['is_active' => true]);

        return back()->with('success', 'Periode ' . $periode->label . ' sekarang aktif. Data baru akan dicatat pada periode ini.');
    }

    /**
     * Nonaktifkan periode (kembali ke mode tanpa periode aktif).
     */
    public function nonaktifkan(Periode $periode): RedirectResponse
    {
        $periode->update(['is_active' => false]);

        return back()->with('info', 'Periode ' . $periode->label . ' telah dinonaktifkan. Sistem kini berjalan tanpa periode aktif.');
    }

    /**
     * Hapus periode yang nonaktif dan belum memiliki data transaksi apa pun.
     */
    public function destroy(Periode $periode): RedirectResponse
    {
        if ($periode->is_active) {
            return back()->with('error', 'Periode yang sedang aktif tidak dapat dihapus. Nonaktifkan terlebih dahulu.');
        }

        $punyaTransaksi = $periode->setoranHafalan()->exists()
            || $periode->murajaah()->exists()
            || $periode->targetHafalan()->exists();

        if ($punyaTransaksi) {
            return back()->with('error', 'Periode ' . $periode->label . ' tidak dapat dihapus karena sudah memiliki data transaksi tahfiz.');
        }

        $label = $periode->label;
        $periode->delete();

        return back()->with('success', 'Periode ' . $label . ' berhasil dihapus.');
    }
}
