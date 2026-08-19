<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar Resource
        $resources = [
            'work_unit',
            'user',
            'vendor',
            'procurement_proposal',
            'procurement_package',
            'vendor_invitation',
            'vendor_offer',
            'negotiation',
            'selection_report',
            'contract',
            'progress_claim',
            'progress_inspection',
            'disbursement',
            'handover',
            'asset_registration',
            'document_template',
            'setting',
            'notification',
            'dashboard',
        ];

        // Actions dasar
        $actions = ['view_any', 'view', 'create', 'update', 'delete', 'approve', 'verify', 'export'];

        // Generate Permissions
        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$action}_{$resource}"]);
            }
        }

        // Definisi Roles
        $roles = [
            'admin' => 'Admin Sistem',
            'kasubbag_adum' => 'Kasubbag Administrasi Umum',
            'kpa' => 'Kuasa Pengguna Anggaran (KPA)',
            'ppk' => 'Pejabat Pembuat Komitmen (PPK)',
            'pejabat_pengadaan' => 'Pejabat Pengadaan',
            'bendahara' => 'Bendahara Pengeluaran',
            'vendor' => 'Penyedia / Vendor',
            'pengelola_bmn' => 'Pengelola BMN',
            'unit_kerja' => 'User Unit Kerja / Prodi',
        ];

        foreach ($roles as $roleKey => $roleName) {
            Role::firstOrCreate(['name' => $roleKey]);
        }

        // 1. Admin - Full Access
        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo(Permission::all());

        // 2. Kasubbag ADUM
        $adumRole = Role::findByName('kasubbag_adum');
        $adumRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_procurement_proposal', 'view_procurement_proposal', 'approve_procurement_proposal',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 3. KPA
        $kpaRole = Role::findByName('kpa');
        $kpaRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_procurement_proposal', 'view_procurement_proposal', 'approve_procurement_proposal',
            'view_any_procurement_package', 'view_procurement_package',
            'view_any_contract', 'view_contract',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 4. PPK
        $ppkRole = Role::findByName('ppk');
        $ppkRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_procurement_proposal', 'view_procurement_proposal', 'approve_procurement_proposal',
            'view_any_procurement_package', 'view_procurement_package', 'create_procurement_package', 'update_procurement_package',
            'view_any_vendor', 'view_vendor',
            'view_any_vendor_invitation', 'view_vendor_invitation',
            'view_any_vendor_offer', 'view_vendor_offer',
            'view_any_negotiation', 'view_negotiation',
            'view_any_selection_report', 'view_selection_report',
            'view_any_contract', 'view_contract', 'create_contract', 'update_contract',
            'view_any_progress_claim', 'view_progress_claim', 'approve_progress_claim',
            'view_any_progress_inspection', 'view_progress_inspection', 'create_progress_inspection', 'update_progress_inspection',
            'view_any_disbursement', 'view_disbursement',
            'view_any_handover', 'view_handover', 'create_handover', 'update_handover',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 5. Pejabat Pengadaan
        $pejabatPengadaanRole = Role::findByName('pejabat_pengadaan');
        $pejabatPengadaanRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_vendor', 'view_vendor',
            'view_any_procurement_package', 'view_procurement_package',
            'view_any_vendor_invitation', 'view_vendor_invitation', 'create_vendor_invitation', 'update_vendor_invitation',
            'view_any_vendor_offer', 'view_vendor_offer',
            'view_any_negotiation', 'view_negotiation', 'create_negotiation', 'update_negotiation',
            'view_any_selection_report', 'view_selection_report', 'create_selection_report', 'update_selection_report',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 6. Bendahara
        $bendaharaRole = Role::findByName('bendahara');
        $bendaharaRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_contract', 'view_contract',
            'view_any_progress_inspection', 'view_progress_inspection',
            'view_any_disbursement', 'view_disbursement', 'create_disbursement', 'update_disbursement', 'verify_disbursement',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 7. Vendor
        $vendorRole = Role::findByName('vendor');
        $vendorRole->givePermissionTo([
            'view_vendor', 'update_vendor',
            'view_any_vendor_invitation', 'view_vendor_invitation', 'update_vendor_invitation',
            'view_any_vendor_offer', 'view_vendor_offer', 'create_vendor_offer', 'update_vendor_offer',
            'view_any_negotiation', 'view_negotiation',
            'view_any_contract', 'view_contract',
            'view_any_progress_claim', 'view_progress_claim', 'create_progress_claim', 'update_progress_claim',
            'view_any_disbursement', 'view_disbursement',
            'view_any_handover', 'view_handover',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 8. Pengelola BMN
        $bmnRole = Role::findByName('pengelola_bmn');
        $bmnRole->givePermissionTo([
            'view_any_work_unit', 'view_work_unit',
            'view_any_handover', 'view_handover',
            'view_any_asset_registration', 'view_asset_registration', 'create_asset_registration', 'update_asset_registration', 'delete_asset_registration',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);

        // 9. Unit Kerja / Pengusul
        $unitKerjaRole = Role::findByName('unit_kerja');
        $unitKerjaRole->givePermissionTo([
            'view_any_procurement_proposal', 'view_procurement_proposal', 'create_procurement_proposal', 'update_procurement_proposal',
            'view_any_document_template', 'view_document_template',
            'view_any_dashboard', 'view_dashboard',
            'view_any_notification', 'view_notification',
        ]);
    }
}
