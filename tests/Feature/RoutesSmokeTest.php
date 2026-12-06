<?php

namespace Tests\Feature;

use App\Http\Controllers\JadwalDokterController;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_guest_can_view_login_page_and_is_redirected_from_dashboard(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk();
        $this->get('/dashboard')->assertRedirect('/');
    }

    public function test_medical_records_page_renders_today_visits_and_detail_controls(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create())
            ->get(route('rekam-medis.index'))
            ->assertOk()
            ->assertSee('Belum ada pasien terdaftar untuk hari ini.')
            ->assertSee('id="contentArea"', false)
            ->assertSee('id="addRecordForm"', false)
            ->assertSee('id="modal"', false);
    }

    public function test_jadwal_dokter_by_dokter_controller_returns_only_active_schedules(): void
    {
        $user = User::factory()->create();
        $dokter = Dokter::create([
            'nama' => 'drg. Test',
            'spesialisasi' => 'Konservasi Gigi',
            'no_sip' => 'SIP-001/2026',
            'telepon' => '08123456789',
            'email' => 'dokter@example.com',
            'status' => 'aktif',
        ]);

        JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
            'ruangan' => 'Poli 1',
            'status' => 'aktif',
        ]);

        JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:00',
            'jam_selesai' => '12:00',
            'ruangan' => 'Poli 1',
            'status' => 'nonaktif',
        ]);

        $response = $this->actingAs($user)
            ->getJson("/api/jadwal-dokter/{$dokter->id}")
            ->assertOk();

        $response->assertJsonCount(1);
        $this->assertTrue(method_exists(JadwalDokterController::class, 'byDokter'));
    }
}
