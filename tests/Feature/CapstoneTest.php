<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CapstoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_pasien_can_register_and_view_examination_history(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum', 'keterangan' => 'Umum']);
        $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        $this->actingAs($pasien)
            ->get(route('pasien.daftar'))
            ->assertOk()
            ->assertSee('Pendaftaran Poli');

        $this->actingAs($pasien)
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $poli->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Demam',
            ])
            ->assertRedirect(route('pasien.riwayat.index'));

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'no_antrian' => 1,
        ]);

        $daftar = DaftarPoli::first();

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.index'))
            ->assertOk()
            ->assertSee('Belum Diperiksa');

        $periksa = Periksa::create([
            'id_daftar_poli' => $daftar->id,
            'tgl_periksa' => now(),
            'catatan' => 'Minum obat dan istirahat.',
            'biaya_periksa' => 165000,
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Strip',
            'harga' => 15000,
            'stok' => 10,
        ]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat->id]);

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.index'))
            ->assertOk()
            ->assertSee('Sudah Diperiksa');

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.show', $daftar->id))
            ->assertOk()
            ->assertSee('Minum obat dan istirahat.')
            ->assertSee('Paracetamol')
            ->assertSee('165.000');
    }

    public function test_dokter_can_save_examination_with_medicines(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Anak', 'keterangan' => 'Anak']);
        $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);
        $daftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk',
            'no_antrian' => 1,
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Ambroksol',
            'kemasan' => 'Botol',
            'harga' => 20000,
            'stok' => 5,
        ]);

        $this->actingAs($dokter)
            ->get(route('periksa-pasien.index'))
            ->assertOk()
            ->assertSee('Batuk');

        $this->actingAs($dokter)
            ->post(route('periksa-pasien.store'), [
                'id_daftar_poli' => $daftar->id,
                'obat_json' => json_encode([$obat->id]),
                'catatan' => 'Diperiksa.',
                'biaya_periksa' => 20000,
            ])
            ->assertRedirect(route('periksa-pasien.index'));

        $this->assertDatabaseHas('periksa', [
            'id_daftar_poli' => $daftar->id,
            'biaya_periksa' => 170000,
        ]);
        $this->assertDatabaseHas('detail_periksa', ['id_obat' => $obat->id]);

        $this->actingAs($dokter)
            ->get(route('riwayat-pasien.index'))
            ->assertOk()
            ->assertSee('170.000');
    }

    public function test_admin_can_export_excel_and_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'dokter']);
        User::factory()->create(['role' => 'pasien']);
        Obat::create([
            'nama_obat' => 'Ibuprofen',
            'kemasan' => 'Strip',
            'harga' => 10000,
            'stok' => 7,
        ]);

        $this->actingAs($admin)
            ->get(route('export.dokter.excel'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($admin)
            ->get(route('export.dokter.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->get(route('export.pasien.excel'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('export.obat.excel'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('export.obat.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_all_roles_can_change_password_with_validation(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = User::factory()->create([
                'role' => $role,
                'password' => Hash::make('rahasia123'),
            ]);

            $this->actingAs($user)
                ->get(route('profile.password'))
                ->assertOk()
                ->assertSee('Ganti Password');

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'salah',
                    'password' => 'passwordbaru',
                    'password_confirmation' => 'passwordbaru',
                ])
                ->assertSessionHasErrors('current_password');

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'rahasia123',
                    'password' => 'passwordbaru',
                    'password_confirmation' => 'passwordbedajuga',
                ])
                ->assertSessionHasErrors('password_confirmation');

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'rahasia123',
                    'password' => 'passwordbaru',
                    'password_confirmation' => 'passwordbaru',
                ])
                ->assertRedirect(route('profile.password'))
                ->assertSessionHas('success', 'Password berhasil diganti.');

            $this->assertTrue(Hash::check('passwordbaru', $user->fresh()->password));
        }
    }
}
