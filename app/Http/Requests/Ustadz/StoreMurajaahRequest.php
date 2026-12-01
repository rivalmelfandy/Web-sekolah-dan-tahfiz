<?php

namespace App\Http\Requests\Ustadz;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMurajaahRequest extends FormRequest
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
            // Murajaah dari baris setoran langsung: wajib ada setoran_id
            // Murajaah Mandiri: setoran_id boleh null, siswa_id + surah + rentang ayat wajib
            'setoran_id' => ['nullable', 'integer', Rule::exists('setoran_hafalan', 'id')],
            'siswa_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'surah' => ['nullable', 'string', 'max:100'],
            'ayat_awal' => ['nullable', 'integer', 'min:1'],
            'ayat_akhir' => ['nullable', 'integer', 'min:1', 'gte:ayat_awal'],
            'ayat_range' => ['nullable', 'string', 'max:50'],
            'nilai_murajaah' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'tanggal_murajaah' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'setoran_id.exists' => 'Data setoran tidak valid.',
            'siswa_id.exists' => 'Data siswa tidak valid.',
            'ayat_akhir.gte' => 'Sampai Ayat harus sama dengan atau lebih besar dari Dari Ayat.',
            'nilai_murajaah.required' => 'Nilai murajaah (0–100) wajib diisi.',
            'nilai_murajaah.min' => 'Nilai minimal 0.',
            'nilai_murajaah.max' => 'Nilai maksimal 100.',
            'tanggal_murajaah.required' => 'Tanggal murajaah wajib diisi.',
        ];
    }
}
