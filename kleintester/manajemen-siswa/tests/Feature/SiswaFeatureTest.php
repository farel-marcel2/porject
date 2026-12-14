<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_dashboard_dapat_diakses(): void
    {
        $this->get(route('dashboard'))->assertOk()->assertSee('Selamat datang');
    }

    public function test_siswa_dapat_ditambahkan_dan_dicari(): void
    {
        $data = [
            'nomor_induk' => 'SIW-001',
            'nama_lengkap' => 'Nadia Putri',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-05-20',
            'alamat' => 'Jl. Mawar No. 10',
            'nomor_telepon' => '081234567890',
            'email' => 'nadia@example.com',
        ];

        $this->post(route('siswas.store'), $data)
            ->assertRedirect(route('siswas.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('siswas', ['nama_lengkap' => 'Nadia Putri']);
        $this->get(route('siswas.index', ['search' => 'Nadia']))
            ->assertOk()
            ->assertSee('Nadia Putri');
    }

    public function test_siswa_dapat_diperbarui_dan_dihapus(): void
    {
        $siswa = Siswa::factory()->create();

        $this->put(route('siswas.update', $siswa), [
            'nomor_induk' => $siswa->nomor_induk,
            'nama_lengkap' => 'Nama Baru',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2011-06-15',
            'alamat' => 'Alamat Baru',
            'nomor_telepon' => '081111111111',
            'email' => 'baru@example.com',
        ])->assertRedirect(route('siswas.index'));

        $this->assertDatabaseHas('siswas', ['id' => $siswa->id, 'nama_lengkap' => 'Nama Baru']);

        $this->delete(route('siswas.destroy', $siswa))->assertRedirect(route('siswas.index'));
        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }
}
