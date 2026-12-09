<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_receipt_and_handover_share_one_transaction(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create());
        $dokter = Dokter::create(['nama'=>'Dokter Uji', 'spesialisasi'=>'Umum', 'no_sip'=>'1', 'telepon'=>'1']);
        $pasien = Pasien::create(['nama'=>'Pasien Uji', 'no_rm'=>'TEST-1', 'tanggal_lahir'=>'1995-01-01', 'jenis_kelamin'=>'P', 'telepon'=>'1', 'alamat'=>'Kota']);
        $obat = Obat::create(['kode_obat'=>'UJI', 'nama_obat'=>'Obat Uji', 'harga'=>500, 'stok'=>5, 'status'=>'aktif']);
        $record = RekamMedis::create(['record_number'=>'TEST', 'pasien_id'=>$pasien->id, 'dokter_id'=>$dokter->id, 'status'=>'completed',
            'tanggal_kunjungan'=>today(), 'keluhan_utama'=>'Uji', 'diagnosa'=>'Uji', 'resep_obat'=>[['obat_id'=>$obat->id, 'medication'=>$obat->nama_obat]]]);

        $this->get('/kasir?q=TEST-1')->assertOk()->assertSee($pasien->nama);
        $this->get(route('kasir.show', $record))->assertOk()->assertSee('Obat Uji');
        $payload = ['metode'=>'Tunai', 'dibayar'=>1000, 'biaya_pemeriksaan'=>2000, 'biaya_lain'=>['administrasi'=>250], 'jumlah'=>[$obat->id=>2]];
        $this->post(route('kasir.bayar', $record), $payload)->assertSessionHasErrors('dibayar');
        $this->assertSame(5, $obat->fresh()->stok);
        $payload['dibayar'] = 4000;
        $this->post(route('kasir.bayar', $record), $payload)->assertSessionHas('success');
        $this->post(route('kasir.bayar', $record), $payload)->assertNotFound();
        $this->assertSame(3, $obat->fresh()->stok);
        $this->assertDatabaseHas('pembayaran_kunjungan', ['total'=>3250, 'status_obat'=>'disiapkan']);
        $this->get('/kasir?status=lunas')->assertOk()->assertSee($pasien->nama);
        $this->get(route('kasir.show', $record))->assertOk()->assertSee('Cetak Kwitansi');
        $handover = route('kasir.serahkan', $record);
        $this->post($handover, ['status'=>'diserahkan'])->assertSessionHasErrors('status');
        $this->post($handover, ['status'=>'siap'])->assertSessionHas('success');
        $this->post($handover, ['status'=>'diserahkan'])->assertSessionHas('success');
        $this->assertDatabaseHas('pembayaran_kunjungan', ['status_obat'=>'diserahkan']);
    }
}
