<?php

namespace App\Http\Requests\Ustadz;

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
     * Validasi tambahan: target hafalan harus dalam surah yang sama dan ayat tidak boleh melangkah mundur.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $awal = $this->input('surah_awal');
            $akhir = $this->input('surah_akhir');

            if ($awal && $akhir) {
                // Ekstrak nama surah dan nomor ayat
                // Contoh: "Juz 30 – At-Tin (Ayat 1)" atau "Juz 30 – At-Tin (Ayat 1–8)"
                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)/u', $awal, $mAwal);
                preg_match('/^(.*?)\s*\(Ayat\s*(\d+)/u', $akhir, $mAkhir);

                if (!empty($mAwal[1]) && !empty($mAkhir[1])) {
                    $prefixAwal = trim($mAwal[1]);
                    $prefixAkhir = trim($mAkhir[1]);
                    $ayatAwal = (int) $mAwal[2];
                    $ayatAkhir = (int) $mAkhir[2];

                    if ($prefixAwal !== $prefixAkhir) {
                        $validator->errors()->add('surah_akhir', 'Batas akhir target harus berada dalam surah yang sama dengan batas awal (tidak boleh melompat ke surah lain).');
                    } elseif ($ayatAkhir < $ayatAwal) {
                        $validator->errors()->add('surah_akhir', 'Batas akhir ayat tidak boleh mendahului ayat awal.');
                    }
                } else {
                    // Fallback untuk pencocokan list kurikulum langsung
                    $kurikulum = \App\Support\QuranHelper::getKurikulumTarget();
                    $juzAwal = null;
                    $idxAwal = null;
                    $juzAkhir = null;
                    $idxAkhir = null;

                    foreach ($kurikulum as $juzNama => $list) {
                        $posAwal = array_search($awal, $list, true);
                        if ($posAwal !== false) {
                            $juzAwal = $juzNama;
                            $idxAwal = $posAwal;
                        }
                        $posAkhir = array_search($akhir, $list, true);
                        if ($posAkhir !== false) {
                            $juzAkhir = $juzNama;
                            $idxAkhir = $posAkhir;
                        }
                    }

                    if ($juzAwal && $juzAkhir) {
                        if ($juzAwal !== $juzAkhir) {
                            $validator->errors()->add('surah_akhir', 'Batas akhir target harus berada dalam juz yang sama dengan batas awal.');
                        } elseif ($idxAkhir < $idxAwal) {
                            $validator->errors()->add('surah_akhir', 'Batas akhir target tidak boleh mendahului urutan batas awal hafalan.');
                        }
                    }
                }
            }
        });
    }
}
