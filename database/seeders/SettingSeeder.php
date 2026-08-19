<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Fonnte Settings
            ['group' => 'fonnte', 'key' => 'fonnte_api_url', 'value' => 'https://api.fonnte.com/send', 'type' => 'text', 'description' => 'Fonnte WhatsApp API URL Endpoint'],
            ['group' => 'fonnte', 'key' => 'fonnte_api_token', 'value' => '', 'type' => 'text', 'description' => 'Fonnte API Token / Device Key'],
            ['group' => 'fonnte', 'key' => 'fonnte_device_id', 'value' => '', 'type' => 'text', 'description' => 'Fonnte Device ID'],
            ['group' => 'fonnte', 'key' => 'fonnte_enabled', 'value' => '0', 'type' => 'boolean', 'description' => 'Aktifkan notifikasi WhatsApp via Fonnte'],
            ['group' => 'fonnte', 'key' => 'fonnte_test_number', 'value' => '', 'type' => 'text', 'description' => 'Nomor WhatsApp untuk pengujian'],

            // SMTP Settings
            ['group' => 'smtp', 'key' => 'smtp_host', 'value' => 'smtp.mailtrap.io', 'type' => 'text', 'description' => 'SMTP Host'],
            ['group' => 'smtp', 'key' => 'smtp_port', 'value' => '2525', 'type' => 'number', 'description' => 'SMTP Port'],
            ['group' => 'smtp', 'key' => 'smtp_username', 'value' => '', 'type' => 'text', 'description' => 'SMTP Username'],
            ['group' => 'smtp', 'key' => 'smtp_password', 'value' => '', 'type' => 'text', 'description' => 'SMTP Password'],
            ['group' => 'smtp', 'key' => 'smtp_encryption', 'value' => 'tls', 'type' => 'text', 'description' => 'SMTP Encryption (tls / ssl)'],
            ['group' => 'smtp', 'key' => 'smtp_from_address', 'value' => 'sil-ppd@poltekparlombok.ac.id', 'type' => 'text', 'description' => 'Email Pengirim Sistem'],
            ['group' => 'smtp', 'key' => 'smtp_from_name', 'value' => 'SIL-PPD Poltekpar Lombok', 'type' => 'text', 'description' => 'Nama Pengirim Email'],

            // General / App Settings
            ['group' => 'general', 'key' => 'institution_name', 'value' => 'Politeknik Pariwisata Lombok', 'type' => 'text', 'description' => 'Nama Instansi'],
            ['group' => 'general', 'key' => 'institution_address', 'value' => 'Jl. Pariwisata No. 1, Lombok Tengah, NTB', 'type' => 'text', 'description' => 'Alamat Instansi'],
            ['group' => 'general', 'key' => 'institution_logo', 'value' => '', 'type' => 'text', 'description' => 'Path Logo Instansi'],
        ];

        foreach ($settings as $item) {
            Setting::firstOrCreate(
                ['group' => $item['group'], 'key' => $item['key']],
                $item
            );
        }
    }
}
