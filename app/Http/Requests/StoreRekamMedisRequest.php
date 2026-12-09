<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRekamMedisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'registrasi_id' => 'nullable|integer|exists:registrasis,id',
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan_utama' => 'required|string',
            'tekanan_darah' => 'nullable|string',
            'suhu_badan' => 'nullable|numeric',
            'nadi' => 'nullable|integer',
            'pernapasan' => 'nullable|integer',
            'berat_badan' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'saturasi_oksigen' => 'nullable|integer',
            'diagnosa' => 'required|string',
            'diagnosa_code' => 'nullable|string',
            'rencana_tindakan' => 'nullable|string',
            'resep_obat' => 'nullable|array|max:100',
            'resep_obat.*' => 'array:id,obat_id,medication,dosage,frequency,duration,notes',
            'resep_obat.*.obat_id' => 'required|integer|exists:obats,id',
            'resep_obat.*.medication' => 'required|string|max:255',
            'resep_obat.*.dosage' => 'nullable|string|max:255',
            'resep_obat.*.frequency' => 'nullable|string|max:255',
            'resep_obat.*.duration' => 'nullable|string|max:255',
            'resep_obat.*.notes' => 'nullable|string|max:1000',
            'hasil_lab' => 'nullable|string',
            'catatan_dokter' => 'nullable|string',
            'status' => 'required|in:draft,completed,reviewed'
        ];
    }
}
