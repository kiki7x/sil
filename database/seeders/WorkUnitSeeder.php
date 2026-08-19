<?php

namespace Database\Seeders;

use App\Models\WorkUnit;
use Illuminate\Database\Seeder;

class WorkUnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'code' => 'ADUM',
                'name' => 'Bagian Administrasi Umum dan Keuangan',
                'head_name' => 'Kasubbag ADUM',
                'is_active' => true,
            ],
            [
                'code' => 'AKP',
                'name' => 'Bagian Administrasi Akademik, Kemahasiswaan, dan Kerjasama',
                'head_name' => 'Koordinator AKP',
                'is_active' => true,
            ],
            [
                'code' => 'PRODI-SK',
                'name' => 'Program Studi Seni Kuliner',
                'head_name' => 'Ketua Prodi Seni Kuliner',
                'is_active' => true,
            ],
            [
                'code' => 'PRODI-TH',
                'name' => 'Program Studi Tata Hidang',
                'head_name' => 'Ketua Prodi Tata Hidang',
                'is_active' => true,
            ],
            [
                'code' => 'PRODI-DK',
                'name' => 'Program Studi Divisi Kamar',
                'head_name' => 'Ketua Prodi Divisi Kamar',
                'is_active' => true,
            ],
            [
                'code' => 'PRODI-PKA',
                'name' => 'Program Studi Pengelolaan Konvensi dan Acara',
                'head_name' => 'Ketua Prodi PKA',
                'is_active' => true,
            ],
            [
                'code' => 'UNIT-BMN',
                'name' => 'Unit Pengelola Barang Milik Negara (BMN)',
                'head_name' => 'Koordinator Unit BMN',
                'is_active' => true,
            ],
            [
                'code' => 'UNIT-TIK',
                'name' => 'Unit Teknologi Informasi dan Komunikasi',
                'head_name' => 'Kepala Unit TIK',
                'is_active' => true,
            ],
            [
                'code' => 'UNIT-PBJ',
                'name' => 'Unit Kerja Pengadaan Barang/Jasa (UKPBJ)',
                'head_name' => 'Kepala UKPBJ',
                'is_active' => true,
            ],
        ];

        foreach ($units as $unit) {
            WorkUnit::firstOrCreate(['code' => $unit['code']], $unit);
        }
    }
}
