<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kunjungan;
use App\Models\Lansia;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PosyanduCareWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function loginAs(string $email, string $role): User
    {
        $user = User::where('email_user', $email)->firstOrFail();

        $this->post('/login', [
            'email_user' => $email,
            'password' => 'password123',
            'selected_role' => $role,
        ])->assertRedirect();

        return $user->fresh();
    }

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get('/kader1/dashboard')->assertRedirect(route('login'));
        $this->get('/kader2/dashboard')->assertRedirect(route('login'));
        $this->get('/bidan/dashboard')->assertRedirect(route('login'));
    }

    public function test_authentication_role_validation_change_password_forgot_password_and_logout(): void
    {
        // Salah kata sandi
        $this->post('/login', [
            'email_user' => 'kader1@posyanducare.id',
            'password' => 'salah-sandi',
            'selected_role' => 'Kader 1',
        ])->assertSessionHas('login_error');
        $this->assertGuest();

        // Tab peran tidak sesuai
        $this->post('/login', [
            'email_user' => 'kader1@posyanducare.id',
            'password' => 'password123',
            'selected_role' => 'Bidan',
        ])->assertSessionHas('login_error');
        $this->assertGuest();

        // Login sukses sesuai peran
        $this->post('/login', [
            'email_user' => 'kader1@posyanducare.id',
            'password' => 'password123',
            'selected_role' => 'Kader 1',
        ])->assertRedirect(route('kader1.dashboard'));
        $this->assertAuthenticated();

        // Ubah kata sandi saat sedang login
        $this->post('/password/change', [
            'new_password' => 'sandibaru123',
            'new_password_confirmation' => 'sandibaru123',
        ])->assertSessionHas('password_success');

        $kader1 = User::where('email_user', 'kader1@posyanducare.id')->firstOrFail();
        $this->assertTrue(Hash::check('sandibaru123', $kader1->password));

        // Logout
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        // Login menggunakan sandi baru
        $this->post('/login', [
            'email_user' => 'kader1@posyanducare.id',
            'password' => 'sandibaru123',
            'selected_role' => 'Kader 1',
        ])->assertRedirect(route('kader1.dashboard'));
        $this->post('/logout');

        // Lupa kata sandi (email tidak ditemukan -> gagal)
        $this->post('/password/forgot', [
            'forgot_email' => 'tidakada@posyanducare.id',
            'new_password' => 'reset123',
        ])->assertSessionHas('forgot_error');

        // Lupa kata sandi (email terdaftar -> berhasil)
        $this->post('/password/forgot', [
            'forgot_email' => 'kader2@posyanducare.id',
            'new_password' => 'reset1234',
        ])->assertSessionHas('forgot_success');

        $this->post('/login', [
            'email_user' => 'kader2@posyanducare.id',
            'password' => 'reset1234',
            'selected_role' => 'Kader 2',
        ])->assertRedirect(route('kader2.dashboard'));
    }

    public function test_role_middleware_enforces_strict_role_isolation(): void
    {
        $this->loginAs('kader1@posyanducare.id', 'Kader 1');
        $this->get('/kader1/dashboard')->assertStatus(200);
        $this->get('/kader2/dashboard')->assertRedirect(route('kader1.dashboard'));
        $this->get('/bidan/dashboard')->assertRedirect(route('kader1.dashboard'));
        $this->post('/logout');

        $this->loginAs('kader2@posyanducare.id', 'Kader 2');
        $this->get('/kader2/dashboard')->assertStatus(200);
        $this->get('/kader1/dashboard')->assertRedirect(route('kader2.dashboard'));
        $this->get('/bidan/dashboard')->assertRedirect(route('kader2.dashboard'));
        $this->post('/logout');

        $this->loginAs('bidan@posyanducare.id', 'Bidan');
        $this->get('/bidan/dashboard')->assertStatus(200);
        $this->get('/kader1/dashboard')->assertRedirect(route('bidan.dashboard'));
        $this->get('/kader2/dashboard')->assertRedirect(route('bidan.dashboard'));
    }

    public function test_kader1_all_pages_and_patient_visit_queue_crud(): void
    {
        $this->loginAs('kader1@posyanducare.id', 'Kader 1');

        $existingPatient = Pasien::firstOrFail();

        // Semua 6 halaman Kader 1 mengembalikan HTTP 200
        $this->get('/kader1/dashboard')->assertStatus(200);
        $this->get('/kader1/pasien')->assertStatus(200);
        $this->get('/kader1/pasien?q=' . urlencode($existingPatient->nama_pasien) . '&jk=Semua')->assertStatus(200);
        $this->get('/kader1/pasien/tambah')->assertStatus(200);
        $this->get('/kader1/pasien/edit/' . $existingPatient->id_pasien)->assertStatus(200);
        $this->get('/kader1/kunjungan')->assertStatus(200);
        $this->get('/kader1/antrean')->assertStatus(200);

        // Tambah pasien baru & langsung arahkan ke kunjungan
        $this->post('/kader1/pasien', [
            'nama_pasien' => 'Zaki Pratama',
            'nik' => '3201010101240099',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '2024-02-15',
            'alamat' => 'Jl. Anggrek No. 12 RT 03/01',
            'after_save' => 'register_visit',
        ])->assertRedirectContains('/kader1/kunjungan?pasienId=');

        $pasienBaru = Pasien::where('nik', '3201010101240099')->firstOrFail();

        // Edit pasien
        $this->put('/kader1/pasien/' . $pasienBaru->id_pasien, [
            'nama_pasien' => 'Zaki Pratama Putra',
            'nik' => '3201010101240099',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '2024-02-15',
            'alamat' => 'Jl. Anggrek No. 12B RT 03/01',
        ])->assertRedirect(route('kader1.pasien'));

        $this->assertDatabaseHas('pasiens', [
            'id_pasien' => $pasienBaru->id_pasien,
            'nama_pasien' => 'Zaki Pratama Putra',
        ]);

        // Daftarkan kunjungan baru -> buat nomor antrean otomatis
        $this->post('/kader1/kunjungan', [
            'id_pasien' => $pasienBaru->id_pasien,
            'poli' => Kunjungan::POLI_BALITA,
            'tgl_kunjungan' => now()->toDateString(),
        ])->assertRedirect(route('kader1.kunjungan'))
            ->assertSessionHas('created_kunjungan_id');

        // Halaman kunjungan bisa menampilkan modal tiket slip
        $this->get('/kader1/kunjungan')->assertStatus(200);

        $kunjunganBaru = Kunjungan::where('id_pasien', $pasienBaru->id_pasien)->firstOrFail();
        $this->assertStringStartsWith('BLT-', $kunjunganBaru->no_antrian);
        $this->assertSame(Kunjungan::STATUS_MENUNGGU_PENGUKURAN, $kunjunganBaru->status);

        // Batalkan antrean dari halaman antrean Kader 1
        $this->post('/kader1/antrean/' . $kunjunganBaru->id_kunjungan . '/status', [
            'status' => Kunjungan::STATUS_BATAL,
        ])->assertRedirect();

        $this->assertDatabaseHas('kunjungans', [
            'id_kunjungan' => $kunjunganBaru->id_kunjungan,
            'status' => Kunjungan::STATUS_BATAL,
        ]);

        // Hapus pasien baru
        $this->delete('/kader1/pasien/' . $pasienBaru->id_pasien)
            ->assertRedirect(route('kader1.pasien'));

        $this->assertDatabaseMissing('pasiens', [
            'id_pasien' => $pasienBaru->id_pasien,
        ]);
    }

    public function test_kader2_all_pages_and_measurements_for_balita_ibu_hamil_and_lansia(): void
    {
        // Siapkan 3 kunjungan baru dengan status Menunggu Pengukuran untuk tiap poli
        $pasienBalita = Pasien::create([
            'nama_pasien' => 'Balita Uji',
            'nik' => '3201010101241001',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '2024-01-10',
            'alamat' => 'Dusun Mawar',
        ]);
        $pasienBumil = Pasien::create([
            'nama_pasien' => 'Ibu Hamil Uji',
            'nik' => '3201010101961002',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1996-05-12',
            'alamat' => 'Dusun Melati',
        ]);
        $pasienLansia = Pasien::create([
            'nama_pasien' => 'Lansia Uji',
            'nik' => '3201010101581003',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '1958-03-04',
            'alamat' => 'Dusun Kenanga',
        ]);

        $kBalita = Kunjungan::create([
            'id_pasien' => $pasienBalita->id_pasien,
            'tgl_kunjungan' => now()->toDateString(),
            'poli' => Kunjungan::POLI_BALITA,
            'no_antrian' => 'BLT-099',
            'status' => Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
        ]);
        $kBumil = Kunjungan::create([
            'id_pasien' => $pasienBumil->id_pasien,
            'tgl_kunjungan' => now()->toDateString(),
            'poli' => Kunjungan::POLI_IBU_HAMIL,
            'no_antrian' => 'BML-099',
            'status' => Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
        ]);
        $kLansia = Kunjungan::create([
            'id_pasien' => $pasienLansia->id_pasien,
            'tgl_kunjungan' => now()->toDateString(),
            'poli' => Kunjungan::POLI_LANSIA,
            'no_antrian' => 'LNS-099',
            'status' => Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
        ]);

        $this->loginAs('kader2@posyanducare.id', 'Kader 2');

        // Semua 5 halaman Kader 2 mengembalikan HTTP 200
        $this->get('/kader2/dashboard')->assertStatus(200);
        $this->get('/kader2/antrean')->assertStatus(200);
        $this->get('/kader2/pengukuran/balita')->assertStatus(200);
        $this->get('/kader2/pengukuran/ibu-hamil')->assertStatus(200);
        $this->get('/kader2/pengukuran/lansia')->assertStatus(200);

        // Panggil ukur balita -> status menjadi Sedang Diukur + play_chime
        $this->post('/kader2/antrean/' . $kBalita->id_kunjungan . '/panggil')
            ->assertRedirect(route('kader2.pengukuran.balita', ['kunjunganId' => $kBalita->id_kunjungan]))
            ->assertSessionHas('play_chime', true);
        $this->assertSame(Kunjungan::STATUS_SEDANG_DIUKUR, $kBalita->fresh()->status);

        // Simpan draft balita -> tetap Sedang Diukur
        $this->post('/kader2/pengukuran/balita', [
            'id_kunjungan' => $kBalita->id_kunjungan,
            'berat_badan' => 9.8,
            'panjang_badan' => 76.5,
            'lingkar_kepala' => 45.2,
            'suhu_tubuh' => 36.6,
            'action' => 'draft',
        ])->assertRedirect(route('kader2.antrean'));
        $this->assertSame(Kunjungan::STATUS_SEDANG_DIUKUR, $kBalita->fresh()->status);

        // Kirim hasil pengukuran balita ke Bidan -> Menunggu Bidan
        $this->post('/kader2/pengukuran/balita', [
            'id_kunjungan' => $kBalita->id_kunjungan,
            'berat_badan' => 9.9,
            'panjang_badan' => 77.0,
            'lingkar_kepala' => 45.5,
            'suhu_tubuh' => 36.7,
            'action' => 'submit',
        ])->assertRedirect(route('kader2.antrean'));
        $this->assertSame(Kunjungan::STATUS_MENUNGGU_BIDAN, $kBalita->fresh()->status);
        $this->assertNotNull(Balita::whereHas('pemeriksaan', fn ($q) => $q->where('id_kunjungan', $kBalita->id_kunjungan))->first());

        // Kirim hasil pengukuran Ibu Hamil ke Bidan -> Menunggu Bidan
        $this->post('/kader2/pengukuran/ibu-hamil', [
            'id_kunjungan' => $kBumil->id_kunjungan,
            'berat_badan' => 58.4,
            'tinggi_badan' => 157.0,
            'lingkar_lengan_atas' => 25.0,
            'usia_kehamilan' => 24,
            'tinggi_fundus_uteri' => 23.0,
            'denyut_jantung_janin' => 144,
            'HPHT' => '2026-05-01',
            'HPL' => '2027-02-05',
            'sistolik' => 115,
            'diastolik' => 75,
            'action' => 'submit',
        ])->assertRedirect(route('kader2.antrean'));
        $this->assertSame(Kunjungan::STATUS_MENUNGGU_BIDAN, $kBumil->fresh()->status);
        $this->assertNotNull(IbuHamil::whereHas('pemeriksaan', fn ($q) => $q->where('id_kunjungan', $kBumil->id_kunjungan))->first());

        // Kirim hasil pengukuran Lansia ke Bidan -> Menunggu Bidan
        $this->post('/kader2/pengukuran/lansia', [
            'id_kunjungan' => $kLansia->id_kunjungan,
            'berat_badan' => 64.0,
            'tinggi_badan' => 165.0,
            'sistolik' => 135,
            'diastolik' => 85,
            'lingkar_perut' => 89.0,
            'kolesterol' => 195,
            'gula_darah' => 112,
            'action' => 'submit',
        ])->assertRedirect(route('kader2.antrean'));
        $this->assertSame(Kunjungan::STATUS_MENUNGGU_BIDAN, $kLansia->fresh()->status);
        $this->assertNotNull(Lansia::whereHas('pemeriksaan', fn ($q) => $q->where('id_kunjungan', $kLansia->id_kunjungan))->first());
    }

    public function test_bidan_all_pages_and_clinical_soap_completion_workflow(): void
    {
        $waitingKunjungan = Kunjungan::where('status', Kunjungan::STATUS_MENUNGGU_BIDAN)->firstOrFail();
        $completedKunjungan = Kunjungan::where('status', Kunjungan::STATUS_SELESAI)->firstOrFail();

        $this->loginAs('bidan@posyanducare.id', 'Bidan');

        // Halaman utama Bidan mengembalikan HTTP 200
        $this->get('/bidan/dashboard')->assertStatus(200);
        $this->get('/bidan/pemeriksaan')->assertStatus(200);
        $this->get('/bidan/pemeriksaan/detail/' . $waitingKunjungan->id_kunjungan)->assertStatus(200);
        $this->get('/bidan/riwayat')->assertStatus(200);
        $this->get('/bidan/riwayat/detail/' . $completedKunjungan->id_kunjungan)->assertStatus(200);

        // Panggil masuk pasien -> Menunggu Bidan berubah jadi Sedang Ditinjau
        $this->post('/bidan/pemeriksaan/' . $waitingKunjungan->id_kunjungan . '/panggil')
            ->assertRedirect(route('bidan.pemeriksaan'))
            ->assertSessionHas('play_chime', true);
        $this->assertSame(Kunjungan::STATUS_SEDANG_DITINJAU, $waitingKunjungan->fresh()->status);

        // Buka form SOAP
        $this->get('/bidan/pemeriksaan/form/' . $waitingKunjungan->id_kunjungan)->assertStatus(200);

        // Simpan draft SOAP -> tetap Sedang Ditinjau
        $this->post('/bidan/pemeriksaan/form/' . $waitingKunjungan->id_kunjungan, [
            'action' => 'draft',
            'subjektif' => 'Keluhan awal sedang dievaluasi',
            'objek' => 'KU baik, tanda vital terukur',
            'assessment' => '',
            'planning' => '',
        ])->assertRedirect(route('bidan.pemeriksaan'));
        $this->assertSame(Kunjungan::STATUS_SEDANG_DITINJAU, $waitingKunjungan->fresh()->status);

        // Validasi lengkap saat Selesaikan (S, A, P wajib diisi)
        $this->post('/bidan/pemeriksaan/form/' . $waitingKunjungan->id_kunjungan, [
            'action' => 'complete',
            'subjektif' => 'Keluhan diisi',
            'assessment' => '',
            'planning' => '',
        ])->assertSessionHasErrors(['assessment', 'planning']);

        // Selesaikan SOAP lengkap -> status Selesai & masuk Riwayat Detail
        $this->post('/bidan/pemeriksaan/form/' . $waitingKunjungan->id_kunjungan, [
            'action' => 'complete',
            'subjektif' => 'Pasien kontrol rutin, nafsu makan baik.',
            'objek' => 'BB terukur, suhu normal 36.6 C.',
            'assessment' => 'Kondisi klinis baik dan stabil sesuai usia.',
            'planning' => 'Lanjutkan pemantauan gizi seimbang dan kontrol bulan depan.',
        ])->assertRedirect(route('bidan.riwayat.detail', ['id' => $waitingKunjungan->id_kunjungan]));

        $this->assertSame(Kunjungan::STATUS_SELESAI, $waitingKunjungan->fresh()->status);

        $pemeriksaan = Pemeriksaan::where('id_kunjungan', $waitingKunjungan->id_kunjungan)->firstOrFail();
        $this->assertSame('Kondisi klinis baik dan stabil sesuai usia.', $pemeriksaan->assessment);

        $this->get('/bidan/riwayat/detail/' . $waitingKunjungan->id_kunjungan)
            ->assertStatus(200)
            ->assertSee('Kondisi klinis baik dan stabil sesuai usia.');
    }
}
