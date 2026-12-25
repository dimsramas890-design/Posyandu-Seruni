<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kunjungan;
use App\Models\Lansia;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today()->toDateString();

        // 1. Roles (3 peran operasional)
        $roleKader1 = Role::create(['nama_role' => 'Kader 1']);
        $roleKader2 = Role::create(['nama_role' => 'Kader 2']);
        $roleBidan = Role::create(['nama_role' => 'Bidan']);

        // 2. Users (Petugas Posyandu Seruni)
        $userKader1 = User::create([
            'nama_user' => 'Siti Rahmawati',
            'email_user' => 'kader1@posyanducare.id',
            'password' => Hash::make('password123'),
            'alamat_user' => 'Jl. Radar Baru Blok E 5 RT 04/RW 04',
        ]);

        $userKader2 = User::create([
            'nama_user' => 'Dewi Lestari',
            'email_user' => 'kader2@posyanducare.id',
            'password' => Hash::make('password123'),
            'alamat_user' => 'Jl. Radar Baru Blok E 5 RT 04/RW 04',
        ]);

        $userBidan = User::create([
            'nama_user' => 'Bd. Ratna Wulandari, Amd.Keb',
            'email_user' => 'bidan@posyanducare.id',
            'password' => Hash::make('password123'),
            'alamat_user' => 'Jl. Radar Baru Blok E 5 RT 04/RW 04',
        ]);

        // 3. User Roles
        UserRole::create(['id_user' => $userKader1->id_user, 'id_role' => $roleKader1->id_role]);
        UserRole::create(['id_user' => $userKader2->id_user, 'id_role' => $roleKader2->id_role]);
        UserRole::create(['id_user' => $userBidan->id_user, 'id_role' => $roleBidan->id_role]);

        // 4. Master Pasien
        $pasien1 = Pasien::create([
            'nama_pasien' => 'Rayyan Al-Fatih',
            'nik' => '3201123456780001',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '2024-05-14',
            'alamat' => 'Dusun Sukarasa RT 03/RW 02',
        ]);

        $pasien2 = Pasien::create([
            'nama_pasien' => 'Annisa Nurul Aulia',
            'nik' => '3201123456780002',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '2023-11-20',
            'alamat' => 'Dusun Sukarasa RT 01/RW 01',
        ]);

        $pasien3 = Pasien::create([
            'nama_pasien' => 'Ny. Marlina Kusuma (Ibu Hamil)',
            'nik' => '3201123456780003',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1998-04-12',
            'alamat' => 'Jl. Kenanga Indah No. 4 RT 02/RW 03',
        ]);

        $pasien4 = Pasien::create([
            'nama_pasien' => 'Ny. Dwi Hartati (Ibu Hamil)',
            'nik' => '3201123456780004',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1995-08-25',
            'alamat' => 'Kampung Baru RT 04/RW 01',
        ]);

        $pasien5 = Pasien::create([
            'nama_pasien' => 'Bp. Sumardi (Lansia)',
            'nik' => '3201123456780005',
            'jenis_kelamin' => 'L',
            'tgl_lahir' => '1959-03-10',
            'alamat' => 'Dusun Cempaka RT 01/RW 05',
        ]);

        $pasien6 = Pasien::create([
            'nama_pasien' => 'Ibu Warsiti (Lansia)',
            'nik' => '3201123456780006',
            'jenis_kelamin' => 'P',
            'tgl_lahir' => '1961-07-18',
            'alamat' => 'Dusun Cempaka RT 02/RW 05',
        ]);

        // 5. Kunjungan Harian & Riwayat
        $kunjungan1 = Kunjungan::create([
            'id_pasien' => $pasien1->id_pasien,
            'tgl_kunjungan' => $today,
            'poli' => Kunjungan::POLI_BALITA,
            'no_antrian' => 'BLT-001',
            'status' => Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
        ]);

        $kunjungan2 = Kunjungan::create([
            'id_pasien' => $pasien3->id_pasien,
            'tgl_kunjungan' => $today,
            'poli' => Kunjungan::POLI_IBU_HAMIL,
            'no_antrian' => 'BML-001',
            'status' => Kunjungan::STATUS_SEDANG_DIUKUR,
        ]);

        $kunjungan3 = Kunjungan::create([
            'id_pasien' => $pasien5->id_pasien,
            'tgl_kunjungan' => $today,
            'poli' => Kunjungan::POLI_LANSIA,
            'no_antrian' => 'LNS-001',
            'status' => Kunjungan::STATUS_MENUNGGU_BIDAN,
        ]);

        $kunjungan4 = Kunjungan::create([
            'id_pasien' => $pasien2->id_pasien,
            'tgl_kunjungan' => $today,
            'poli' => Kunjungan::POLI_BALITA,
            'no_antrian' => 'BLT-002',
            'status' => Kunjungan::STATUS_SEDANG_DITINJAU,
        ]);

        $kunjungan5 = Kunjungan::create([
            'id_pasien' => $pasien6->id_pasien,
            'tgl_kunjungan' => $today,
            'poli' => Kunjungan::POLI_LANSIA,
            'no_antrian' => 'LNS-002',
            'status' => Kunjungan::STATUS_SELESAI,
        ]);

        $kunjungan6 = Kunjungan::create([
            'id_pasien' => $pasien4->id_pasien,
            'tgl_kunjungan' => '2026-10-15',
            'poli' => Kunjungan::POLI_IBU_HAMIL,
            'no_antrian' => 'BML-001',
            'status' => Kunjungan::STATUS_SELESAI,
        ]);

        // 6. Pemeriksaan Umum + Detail Kategori
        $pemeriksaan1 = Pemeriksaan::create([
            'id_kunjungan' => $kunjungan3->id_kunjungan,
            'tgl_pemeriksaan' => $today . ' 08:40:00',
            'tinggi_badan' => 165.0,
            'berat_badan' => 64.5,
            'sistolik' => 140,
            'diastolik' => 90,
            'suhu_tubuh' => 36.6,
            'denyut_nadi' => 78,
        ]);

        Lansia::create([
            'id_pemeriksaan' => $pemeriksaan1->id_pemeriksaan,
            'lingkar_perut' => 86.0,
            'kolesterol' => 210,
            'gula_darah' => 115,
        ]);

        $pemeriksaan2 = Pemeriksaan::create([
            'id_kunjungan' => $kunjungan4->id_kunjungan,
            'tgl_pemeriksaan' => $today . ' 08:50:00',
            'tinggi_badan' => 84.0,
            'berat_badan' => 11.8,
            'sistolik' => 90,
            'diastolik' => 60,
            'suhu_tubuh' => 36.8,
            'denyut_nadi' => 108,
        ]);

        Balita::create([
            'id_pemeriksaan' => $pemeriksaan2->id_pemeriksaan,
            'lingkar_kepala' => 46.5,
            'panjang_badan' => 84.0,
        ]);

        $pemeriksaan3 = Pemeriksaan::create([
            'id_kunjungan' => $kunjungan5->id_kunjungan,
            'tgl_pemeriksaan' => $today . ' 08:15:00',
            'subjektif' => 'Pasien mengeluh sedikit pegal di persendian lutut pada pagi hari, tidur cukup.',
            'objek' => 'TD 135/85 mmHg, lingkar perut 82.0 cm, kolesterol 228 mg/dL, gula darah sewaktu 124 mg/dL.',
            'assessment' => 'Hipertensi derajat 1 terkontrol disertai dislipidemia ringan pada lansia.',
            'planning' => 'Anjuran diet rendah garam dan rendah lemak jenuh, peregangan ringan setiap pagi, kontrol ulang bulan depan.',
            'tinggi_badan' => 152.0,
            'berat_badan' => 53.0,
            'sistolik' => 135,
            'diastolik' => 85,
            'suhu_tubuh' => 36.5,
            'denyut_nadi' => 76,
        ]);

        Lansia::create([
            'id_pemeriksaan' => $pemeriksaan3->id_pemeriksaan,
            'lingkar_perut' => 82.0,
            'kolesterol' => 228,
            'gula_darah' => 124,
        ]);

        $pemeriksaan4 = Pemeriksaan::create([
            'id_kunjungan' => $kunjungan6->id_kunjungan,
            'tgl_pemeriksaan' => '2026-10-15 09:10:00',
            'subjektif' => 'Ibu mengeluh mual di pagi hari, nafsu makan berkurang, gerakan janin aktif dirasakan.',
            'objek' => 'LiLA 24.5 cm (Normal), TFU 20 cm, DJJ 142 dpm reguler.',
            'assessment' => 'G2P1A0 Gravida 22 Minggu, Kehamilan Normal dengan Emesis Gravidarum Ringan.',
            'planning' => 'Pemberian tablet Fe 30 tablet diminum malam hari, edukasi makan porsi kecil tapi sering, jadwal kontrol bulan depan.',
            'tinggi_badan' => 158.0,
            'berat_badan' => 55.4,
            'sistolik' => 110,
            'diastolik' => 75,
            'suhu_tubuh' => 36.7,
            'denyut_nadi' => 80,
        ]);

        IbuHamil::create([
            'id_pemeriksaan' => $pemeriksaan4->id_pemeriksaan,
            'lingkar_lengan_atas' => 24.5,
            'usia_kehamilan' => 22,
            'tinggi_fundus_uteri' => 20.0,
            'denyut_jantung_janin' => 142,
            'HPHT' => '2026-05-12',
            'HPL' => '2027-02-16',
        ]);
    }
}
