<?php

namespace App\Http\Requests\Ustadz;

use App\Support\QuranHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTargetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUstadz() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'siswa')],
            'surah_awal' => ['required', 'string', 'max:180'],
            'surah_akhir' => ['required', 'string', 'max:180'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Pilih siswa terlebih dahulu.',
            'siswa_id.exists' => 'Data siswa tidak valid.',
            'surah_awal.required' => 'Surah/Juz awal wajib diisi.',
            'surah_akhir.required' => 'Surah/Juz akhir wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai target wajib diisi.',
            'tanggal_akhir.required' => 'Batas akhir target wajib diisi.',
            'tanggal_akhir.after_or_equal' => 'Batas akhir harus sama dengan atau setelah tanggal mulai.',
        ];
    }

    /**
     * Validasi tambahan: batas akhir hafalan tidak boleh mendahului urutan batas awal dalam kurikulum.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $awal = $this->input('surah_awal');
            $akhir = $this->input('surah_akhir');

            if (! $awal || ! $akhir) {
                return;
            }

            $kurikulum = QuranHelper::getKurikulumTarget();

            // Buat indeks global untuk setiap opsi kurikulum
            $indexMap = [];
            $i = 0;
            foreach ($kurikulum as $list) {
                foreach ($list as $opsiTeks) {
                    // Nilai yang dikirim form = "Juz X – Nama (Ayat N)" tanpa bagian "–akhir"
                    // Nilai $opsiTeks = "Juz X – Nama (Ayat 1–N)"
                    // Normalisasi: ambil prefix + ayat pertama
                    preg_match('/^(.*?)\s*\(Ayat\s*(\d+)/u', $opsiTeks, $m);
                    if (! empty($m[1]) && ! empty($m[2])) {
                        $normKey = trim($m[1]).' (Ayat '.(int) $m[2].')';
                        $indexMap[$normKey] = $i;
                    }
                    $i++;
                }
            }

            $idxAwal = $indexMap[$awal] ?? null;
            $idxAkhir = $indexMap[$akhir] ?? null;

            if ($idxAwal === null) {
                $validator->errors()->add('surah_awal', 'Pilihan batas awal hafalan tidak valid.');

                return;
            }

            if ($idxAkhir === null) {
                $validator->errors()->add('surah_akhir', 'Pilihan batas akhir hafalan tidak valid.');

                return;
            }

            if ($idxAkhir < $idxAwal) {
                $validator->errors()->add('surah_akhir', 'Batas akhir target tidak boleh mendahului urutan batas awal hafalan.');
            }
        });
    }
}
