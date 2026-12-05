<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    // Call inside the registration transaction so concurrent bookings serialize per poli.
    public static function nextTicket(int $id, string $date): array
    {
        $poli = self::whereKey($id)->where('status', 'aktif')->lockForUpdate()->first();
        if (!$poli?->kode_antrean) {
            throw \Illuminate\Validation\ValidationException::withMessages(['poli_id' => 'Pilih poli aktif dengan kode antrean.']);
        }

        return $poli->previewTicket($date);
    }

    public function previewTicket(string $date): array
    {
        $daily = Registrasi::whereDate('tanggal_kunjungan', $date);
        $sequence = (int) (clone $daily)->where('poli_id', $this->id)->max('urutan_antrean');
        do {
            $sequence++;
            $number = sprintf('%s%03d', $this->kode_antrean, $sequence);
        } while ((clone $daily)->where('no_antrean', $number)->exists());

        return ['poli_id' => $this->id, 'urutan_antrean' => $sequence, 'no_antrean' => $number];
    }

    protected $fillable = [
        'kode',
        'kode_antrean',
        'nama',
        'ruangan',
        'status',
    ];
}
