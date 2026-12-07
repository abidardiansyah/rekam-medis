<?php

namespace Tests\Feature;

use App\Models\Apotek;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KasirApotekTest extends TestCase
{
    use RefreshDatabase;

    public function test_walk_in_sale_rolls_back_underpayment_and_only_charges_once(): void
    {
        $this->actingAs(User::factory()->create());
        $item = Apotek::create(['kode_obat' => 'T01', 'nama_obat' => 'Obat uji', 'kategori' => 'Umum',
            'satuan' => 'tablet', 'status' => 'tersedia', 'stok_jual' => 0, 'harga_jual' => 1000]);
        $payload = ['nomor' => (string) Str::uuid(), 'jumlah' => [$item->id => 2], 'tunai' => 1000];
        $this->post(route('apotek.store'), $payload)->assertSessionHasErrors('tunai');
        $this->assertDatabaseCount('penjualan_apotek', 0);
        $payload['tunai'] = 5000;
        foreach ([1, 2] as $attempt) {
            $this->post(route('apotek.store'), $payload)->assertRedirect(route('apotek.index'))->assertSessionHas('nota');
        }
        $this->get(route('apotek.index'))->assertOk();
        $this->assertDatabaseCount('penjualan_apotek', 1);
        $this->assertDatabaseHas('penjualan_apotek', ['total' => 2000, 'tunai' => 5000]);
        $this->assertDatabaseCount('registrasis', 0);

        $this->get(route('apotek.history'))
            ->assertOk()
            ->assertSee('Obat uji')
            ->assertSee('Rp 2.000');
    }
}
