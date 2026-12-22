<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\Permintaan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermintaanKonsultasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_skenario_1_pemohon_1_membuat_permintaan_jl02_dan_hanya_melihat_miliknya(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $pemohon2 = User::where('name', 'pemohon_2')->firstOrFail();
        $jl02 = Jadwal::where('kode', 'JL02')->firstOrFail();

        $response = $this->actingAs($pemohon1)->post('/permintaan', [
            'jadwal_id' => $jl02->id,
            'catatan' => 'Konsultasi hasil praktikum',
            // Coba manipulasi user_id dan status dari form
            'user_id' => $pemohon2->id,
            'status' => 'disetujui',
        ]);

        $response->assertRedirect('/permintaan');

        $this->assertDatabaseHas('permintaans', [
            'kode' => 'KS03',
            'user_id' => $pemohon1->id,
            'jadwal_id' => $jl02->id,
            'catatan' => 'Konsultasi hasil praktikum',
            'status' => Permintaan::STATUS_MENUNGGU,
        ]);

        $indexResponse = $this->actingAs($pemohon1)->get('/permintaan');
        $indexResponse->assertOk();
        $indexResponse->assertSee('KS01');
        $indexResponse->assertSee('KS03');
        $indexResponse->assertSee('Rabu 13.00');
        $indexResponse->assertSee('Konsultasi hasil praktikum');
        $indexResponse->assertDontSee('KS02');
    }

    public function test_skenario_2_admin_menyetujui_ks01_dan_menolak_ks02_dengan_catatan(): void
    {
        $admin = User::where('name', 'admin')->firstOrFail();
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $ks01 = Permintaan::where('kode', 'KS01')->firstOrFail();
        $ks02 = Permintaan::where('kode', 'KS02')->firstOrFail();

        $res1 = $this->actingAs($admin)->post("/permintaan/{$ks01->id}/putusan", [
            'aksi' => 'disetujui',
            'catatan_admin' => 'Disetujui, silakan hadir tepat waktu.',
        ]);
        $res1->assertRedirect("/permintaan/{$ks01->id}");

        $res2 = $this->actingAs($admin)->post("/permintaan/{$ks02->id}/putusan", [
            'aksi' => 'ditolak',
            'catatan_admin' => 'Ditolak, jadwal laboratorium penuh.',
        ]);
        $res2->assertRedirect("/permintaan/{$ks02->id}");

        $this->assertDatabaseHas('permintaans', [
            'id' => $ks01->id,
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui, silakan hadir tepat waktu.',
        ]);
        $this->assertDatabaseHas('permintaans', [
            'id' => $ks02->id,
            'status' => Permintaan::STATUS_DITOLAK,
            'catatan_admin' => 'Ditolak, jadwal laboratorium penuh.',
        ]);

        // Admin melihat semua permintaan
        $adminIndex = $this->actingAs($admin)->get('/permintaan');
        $adminIndex->assertOk();
        $adminIndex->assertSee('KS01');
        $adminIndex->assertSee('KS02');
        $adminIndex->assertSee('disetujui');
        $adminIndex->assertSee('ditolak');

        // Pemohon 1 melihat catatan admin untuk miliknya
        $pemohonIndex = $this->actingAs($pemohon1)->get('/permintaan');
        $pemohonIndex->assertOk();
        $pemohonIndex->assertSee('Disetujui, silakan hadir tepat waktu.');
        $pemohonIndex->assertDontSee('Ditolak, jadwal laboratorium penuh.');
    }

    public function test_skenario_3_pemohon_1_membuka_detail_ks02_milik_pemohon_2_ditolak_403(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $ks02 = Permintaan::where('kode', 'KS02')->firstOrFail();

        $response = $this->actingAs($pemohon1)->get("/permintaan/{$ks02->id}");

        $response->assertForbidden();
    }

    public function test_skenario_4_pemohon_1_mengirim_langsung_aksi_setuju_ks01_ditolak_403(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $ks01 = Permintaan::where('kode', 'KS01')->firstOrFail();

        $response = $this->actingAs($pemohon1)->post("/permintaan/{$ks01->id}/putusan", [
            'aksi' => 'disetujui',
            'catatan_admin' => 'Coba setujui sendiri',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('permintaans', [
            'id' => $ks01->id,
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ]);
    }

    public function test_skenario_5_validasi_menolak_jadwal_tidak_ada_atau_catatan_kosong(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $jl01 = Jadwal::where('kode', 'JL01')->firstOrFail();
        $jumlahAwal = Permintaan::count();

        $resInvalidJadwal = $this->actingAs($pemohon1)->post('/permintaan', [
            'jadwal_id' => 99999,
            'catatan' => 'Catatan valid',
        ]);
        $resInvalidJadwal->assertSessionHasErrors('jadwal_id');

        $resEmptyCatatan = $this->actingAs($pemohon1)->post('/permintaan', [
            'jadwal_id' => $jl01->id,
            'catatan' => '',
        ]);
        $resEmptyCatatan->assertSessionHasErrors('catatan');

        $this->assertSame($jumlahAwal, Permintaan::count());
    }

    public function test_skenario_6_batalkan_permintaan_baru_dan_larang_putusan_ulang_ks01(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $admin = User::where('name', 'admin')->firstOrFail();
        $jl02 = Jadwal::where('kode', 'JL02')->firstOrFail();
        $ks01 = Permintaan::where('kode', 'KS01')->firstOrFail();

        // Buat permintaan baru oleh pemohon_1
        $this->actingAs($pemohon1)->post('/permintaan', [
            'jadwal_id' => $jl02->id,
            'catatan' => 'Konsultasi hasil praktikum',
        ])->assertRedirect('/permintaan');

        $baru = Permintaan::where('kode', 'KS03')->firstOrFail();

        // Batalkan permintaan baru yang masih menunggu
        $this->actingAs($pemohon1)
            ->delete("/permintaan/{$baru->id}")
            ->assertRedirect('/permintaan');

        $this->assertDatabaseMissing('permintaans', ['id' => $baru->id]);

        // Admin memutuskan KS01 menjadi disetujui
        $this->actingAs($admin)->post("/permintaan/{$ks01->id}/putusan", [
            'aksi' => 'disetujui',
            'catatan_admin' => 'Disetujui admin.',
        ])->assertRedirect("/permintaan/{$ks01->id}");

        // Coba putuskan ulang KS01 -> ditolak dan status final tetap
        $reprocess = $this->actingAs($admin)->post("/permintaan/{$ks01->id}/putusan", [
            'aksi' => 'ditolak',
            'catatan_admin' => 'Ubah menjadi ditolak.',
        ]);
        $reprocess->assertForbidden();

        $this->assertDatabaseHas('permintaans', [
            'id' => $ks01->id,
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui admin.',
        ]);
    }

    public function test_catatan_berisi_tag_html_tampil_sebagai_teks_aman(): void
    {
        $pemohon1 = User::where('name', 'pemohon_1')->firstOrFail();
        $jl02 = Jadwal::where('kode', 'JL02')->firstOrFail();
        $payload = "<script>alert('xss')</script><b>Tebal</b>";

        $this->actingAs($pemohon1)->post('/permintaan', [
            'jadwal_id' => $jl02->id,
            'catatan' => $payload,
        ])->assertRedirect('/permintaan');

        $response = $this->actingAs($pemohon1)->get('/permintaan');
        $response->assertOk();
        $response->assertDontSee($payload, false);
        $response->assertSee($payload, true);
    }
}
