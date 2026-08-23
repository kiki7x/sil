<?php

namespace Database\Seeders;

use App\Enums\VendorVerificationStatus;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adumUnit = WorkUnit::where('code', 'ADUM')->first();
        $bmnUnit = WorkUnit::where('code', 'UNIT-BMN')->first();
        $pbjUnit = WorkUnit::where('code', 'UNIT-PBJ')->first();
        $prodiUnit = WorkUnit::where('code', 'PRODI-SK')->first();

        $password = Hash::make('password');

        // 1. Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@ppl.ac.id'],
            [
                'name' => 'Administrator SIL-PPD',
                'password' => $password,
                'phone' => '081234567890',
                'nip' => '198501012010011001',
                'position' => 'Pranata Komputer / Admin',
                'work_unit_id' => $adumUnit?->id,
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // 2. Kasubbag ADUM
        $adum = User::firstOrCreate(
            ['email' => 'adum@ppl.ac.id'],
            [
                'name' => 'Kasubbag Administrasi Umum',
                'password' => $password,
                'phone' => '081234567891',
                'nip' => '198002022005011002',
                'position' => 'Kasubbag Administrasi Umum',
                'work_unit_id' => $adumUnit?->id,
                'is_active' => true,
            ]
        );
        $adum->assignRole('kasubbag_adum');

        // 3. KPA
        $kpa = User::firstOrCreate(
            ['email' => 'kpa@ppl.ac.id'],
            [
                'name' => 'Direktur / Pejabat KPA',
                'password' => $password,
                'phone' => '081234567892',
                'nip' => '197503032000031003',
                'position' => 'Kuasa Pengguna Anggaran',
                'work_unit_id' => $adumUnit?->id,
                'is_active' => true,
            ]
        );
        $kpa->assignRole('kpa');

        // 4. PPK
        $ppk = User::firstOrCreate(
            ['email' => 'ppk@ppl.ac.id'],
            [
                'name' => 'Pejabat Pembuat Komitmen (PPK)',
                'password' => $password,
                'phone' => '081234567893',
                'nip' => '198204042008011004',
                'position' => 'Pejabat Pembuat Komitmen',
                'work_unit_id' => $adumUnit?->id,
                'is_active' => true,
            ]
        );
        $ppk->assignRole('ppk');

        // 5. Pejabat Pengadaan
        $pejabatPengadaan = User::firstOrCreate(
            ['email' => 'pejabat.pengadaan@ppl.ac.id'],
            [
                'name' => 'Pejabat Pengadaan Barang/Jasa',
                'password' => $password,
                'phone' => '081234567894',
                'nip' => '198805052012011005',
                'position' => 'Pejabat Pengadaan',
                'work_unit_id' => $pbjUnit?->id,
                'is_active' => true,
            ]
        );
        $pejabatPengadaan->assignRole('pejabat_pengadaan');

        // 6. Bendahara
        $bendahara = User::firstOrCreate(
            ['email' => 'bendahara@ppl.ac.id'],
            [
                'name' => 'Bendahara Pengeluaran',
                'password' => $password,
                'phone' => '081234567895',
                'nip' => '198606062010012006',
                'position' => 'Bendahara Pengeluaran',
                'work_unit_id' => $adumUnit?->id,
                'is_active' => true,
            ]
        );
        $bendahara->assignRole('bendahara');

        // 7. Pengelola BMN
        $bmn = User::firstOrCreate(
            ['email' => 'bmn@ppl.ac.id'],
            [
                'name' => 'Pengelola BMN',
                'password' => $password,
                'phone' => '081234567896',
                'nip' => '199007072014021007',
                'position' => 'Pengelola BMN',
                'work_unit_id' => $bmnUnit?->id,
                'is_active' => true,
            ]
        );
        $bmn->assignRole('pengelola_bmn');

        // 8. Unit Kerja / Pengusul (Prodi Seni Kuliner)
        $prodi = User::firstOrCreate(
            ['email' => 'prodi.kuliner@ppl.ac.id'],
            [
                'name' => 'Kaprodi Seni Kuliner',
                'password' => $password,
                'phone' => '081234567897',
                'nip' => '198908082015031008',
                'position' => 'Ketua Program Studi Seni Kuliner',
                'work_unit_id' => $prodiUnit?->id,
                'is_active' => true,
            ]
        );
        $prodi->assignRole('unit_kerja');

        // 9. Sample Vendor User
        $vendorUser = User::firstOrCreate(
            ['email' => 'vendor@ppl.ac.id'],
            [
                'name' => 'Direktur PT Lombok Maju Bersama',
                'password' => $password,
                'phone' => '081234567898',
                'position' => 'Direktur Utama',
                'is_active' => true,
            ]
        );
        $vendorUser->assignRole('vendor');

        // Sample Vendor Profile
        Vendor::firstOrCreate(
            ['user_id' => $vendorUser->id],
            [
                'company_name' => 'PT. Lombok Maju Bersama',
                'director_name' => 'Ahmad Fauzi, S.T.',
                'address' => 'Jl. Majapahit No. 45, Mataram, NTB',
                'phone' => '081234567898',
                'email' => 'vendor@ppl.ac.id',
                'npwp' => '01.234.567.8-901.000',
                'nib' => '9120001234567',
                'verification_status' => VendorVerificationStatus::Verified,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]
        );
    }
}
