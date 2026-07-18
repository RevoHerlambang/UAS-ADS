<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * Seeder untuk membuat role, permission, dan akun default setiap role.
 */
class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================================
        // Define all permissions
        // ============================================================
        $permissions = [
            // User management
            'user.index', 'user.create', 'user.edit', 'user.delete',

            // Master data
            'poli.index', 'poli.create', 'poli.edit', 'poli.delete',
            'dokter.index', 'dokter.create', 'dokter.edit', 'dokter.delete',
            'perawat.index', 'perawat.create', 'perawat.edit', 'perawat.delete',
            'diagnosa.index', 'diagnosa.create', 'diagnosa.edit', 'diagnosa.delete',

            // Pasien
            'pasien.index', 'pasien.create', 'pasien.edit', 'pasien.delete', 'pasien.view',

            // Pendaftaran
            'pendaftaran.index', 'pendaftaran.create', 'pendaftaran.edit', 'pendaftaran.delete',

            // Antrian
            'antrian.index', 'antrian.kelola',

            // Pemeriksaan
            'pemeriksaan.index', 'pemeriksaan.create', 'pemeriksaan.edit',

            // Rekam Medis
            'rekam-medis.index', 'rekam-medis.create', 'rekam-medis.edit', 'rekam-medis.view',

            // Apotek / Resep
            'resep.index', 'resep.create', 'resep.edit', 'resep.proses',
            'obat.index', 'obat.create', 'obat.edit', 'obat.delete',
            'stok.index', 'stok.create',

            // Laporan
            'laporan.index', 'laporan.export',

            // Dashboard
            'dashboard.admin', 'dashboard.dokter', 'dashboard.perawat',
            'dashboard.apoteker', 'dashboard.pasien', 'dashboard.petugas',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ============================================================
        // Create roles and assign permissions
        // ============================================================

        // --- Administrator: akses penuh ---
        $roleAdmin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $roleAdmin->givePermissionTo(Permission::all());

        // --- Dokter ---
        $roleDokter = Role::firstOrCreate(['name' => 'Dokter', 'guard_name' => 'web']);
        $roleDokter->givePermissionTo([
            'dashboard.dokter',
            'pasien.index', 'pasien.view',
            'pendaftaran.index',
            'antrian.index',
            'pemeriksaan.index',
            'rekam-medis.index', 'rekam-medis.create', 'rekam-medis.edit', 'rekam-medis.view',
            'resep.index', 'resep.create', 'resep.edit',
            'diagnosa.index',
        ]);

        // --- Perawat ---
        $rolePerawat = Role::firstOrCreate(['name' => 'Perawat', 'guard_name' => 'web']);
        $rolePerawat->givePermissionTo([
            'dashboard.perawat',
            'pasien.index', 'pasien.view',
            'pendaftaran.index',
            'antrian.index', 'antrian.kelola',
            'pemeriksaan.index', 'pemeriksaan.create', 'pemeriksaan.edit',
            'rekam-medis.view',
        ]);

        // --- Apoteker ---
        $roleApoteker = Role::firstOrCreate(['name' => 'Apoteker', 'guard_name' => 'web']);
        $roleApoteker->givePermissionTo([
            'dashboard.apoteker',
            'resep.index', 'resep.proses',
            'obat.index', 'obat.create', 'obat.edit',
            'stok.index', 'stok.create',
            'pasien.view',
        ]);

        // --- Petugas Pelayanan ---
        $rolePetugas = Role::firstOrCreate(['name' => 'Petugas Pelayanan', 'guard_name' => 'web']);
        $rolePetugas->givePermissionTo([
            'dashboard.petugas',
            'pasien.index', 'pasien.create', 'pasien.edit', 'pasien.view',
            'pendaftaran.index', 'pendaftaran.create', 'pendaftaran.edit',
            'antrian.index', 'antrian.kelola',
        ]);

        // --- Pasien ---
        $rolePasien = Role::firstOrCreate(['name' => 'Pasien', 'guard_name' => 'web']);
        $rolePasien->givePermissionTo([
            'dashboard.pasien',
            'rekam-medis.view',
            'resep.index',
        ]);

        // ============================================================
        // Create default user accounts for each role
        // ============================================================
        $this->createUserAccounts($roleAdmin, $roleDokter, $rolePerawat, $roleApoteker, $rolePetugas, $rolePasien);
    }

    /**
     * Buat akun default untuk setiap role.
     */
    private function createUserAccounts(
        Role $roleAdmin,
        Role $roleDokter,
        Role $rolePerawat,
        Role $roleApoteker,
        Role $rolePetugas,
        Role $rolePasien
    ): void {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000001',
                'role'     => $roleAdmin,
            ],
            [
                'name'     => 'Dr. Budi Santoso',
                'email'    => 'dokter@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000002',
                'role'     => $roleDokter,
            ],
            [
                'name'     => 'Siti Rahayu, S.Kep',
                'email'    => 'perawat@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000003',
                'role'     => $rolePerawat,
            ],
            [
                'name'     => 'Ahmad Apoteker, S.Farm',
                'email'    => 'apoteker@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000004',
                'role'     => $roleApoteker,
            ],
            [
                'name'     => 'Petugas Pelayanan',
                'email'    => 'petugas@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000005',
                'role'     => $rolePetugas,
            ],
            [
                'name'     => 'Pasien Demo',
                'email'    => 'pasien@puskesmas.local',
                'password' => bcrypt('password'),
                'phone'    => '08100000006',
                'role'     => $rolePasien,
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            $user->syncRoles([$role]);
        }
    }
}
