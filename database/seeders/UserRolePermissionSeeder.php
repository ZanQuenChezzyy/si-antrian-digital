<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Layanan;
use App\Models\Loket;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ----------------------------
        // 1. Permissions
        // ----------------------------
        $permissions = [
            'View Any User',
            'View User',
            'Create User',
            'Update User',
            'Delete User',
            'Restore User',
            'Force Delete User',
            'View Any Role',
            'View Role',
            'Create Role',
            'Update Role',
            'Delete Role',
            'Restore Role',
            'Force Delete Role',
            'View Any Permission',
            'View Permission',
            'Create Permission',
            'Update Permission',
            'Delete Permission',
            'Restore Permission',
            'Force Delete Permission',
            'View Any Antrian',
            'View Antrian',
            'Create Antrian',
            'Update Antrian',
            'Delete Antrian',
            'Restore Antrian',
            'Force Delete Antrian',
            'View Any Layanan',
            'View Layanan',
            'Create Layanan',
            'Update Layanan',
            'Delete Layanan',
            'Restore Layanan',
            'Force Delete Layanan',
            'View Any Loket',
            'View Loket',
            'Create Loket',
            'Update Loket',
            'Delete Loket',
            'Restore Loket',
            'Force Delete Loket',
            'View Any Pengaturan',
            'View Pengaturan',
            'Create Pengaturan',
            'Update Pengaturan',
            'Delete Pengaturan',
            'Restore Pengaturan',
            'Force Delete Pengaturan',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ----------------------------
        // 2. Roles & Assign Permissions
        // ----------------------------
        $roles = [
            'Administrator' => $permissions,
            'Petugas' => [
                'View Any Antrian',
                'View Antrian',
                'Create Antrian',
                'Update Antrian',
                'Delete Antrian',
                'Restore Antrian',
                'Force Delete Antrian',
                'View Any Layanan',
                'View Layanan',
                'View Any Loket',
                'View Loket'
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }

        // ----------------------------
        // 4. Layanans
        // ----------------------------
        $layanansData = [
            ['kode' => 'ADM', 'nama' => 'Administrasi', 'awalan' => 'A', 'estimasi_waktu' => 5, 'aktif' => 1],
            ['kode' => 'PGL', 'nama' => 'Pengaduan', 'awalan' => 'B', 'estimasi_waktu' => 10, 'aktif' => 1],
            ['kode' => 'REG', 'nama' => 'Registrasi', 'awalan' => 'C', 'estimasi_waktu' => 7, 'aktif' => 1],
            ['kode' => 'BYR', 'nama' => 'Pembayaran', 'awalan' => 'D', 'estimasi_waktu' => 8, 'aktif' => 1],
            ['kode' => 'INF', 'nama' => 'Informasi', 'awalan' => 'E', 'estimasi_waktu' => 5, 'aktif' => 1],
        ];

        $layanans = [];
        foreach ($layanansData as $l) {
            $layanans[$l['kode']] = Layanan::firstOrCreate(['kode' => $l['kode']], $l);
        }

        // ----------------------------
        // 5. Lokets
        // ----------------------------
        $loketsData = [
            ['nomor' => 1, 'nama' => 'Loket 1', 'layanan_kode' => 'ADM', 'aktif' => 1],
            ['nomor' => 2, 'nama' => 'Loket 2', 'layanan_kode' => 'PGL', 'aktif' => 1],
            ['nomor' => 3, 'nama' => 'Loket 3', 'layanan_kode' => 'REG', 'aktif' => 1],
            ['nomor' => 4, 'nama' => 'Loket 4', 'layanan_kode' => 'ADM', 'aktif' => 1],
            ['nomor' => 5, 'nama' => 'Kasir', 'layanan_kode' => 'BYR', 'aktif' => 1],
        ];

        $lokets = [];
        foreach ($loketsData as $l) {
            $lokets[$l['nomor']] = Loket::firstOrCreate(
                ['nomor' => $l['nomor']],
                [
                    'nama' => $l['nama'],
                    'layanan_id' => $layanans[$l['layanan_kode']]->id,
                    'aktif' => $l['aktif'],
                ]
            );
        }

        // ----------------------------
        // 6. Users
        // ----------------------------
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Administrator',
                'counter_id' => null,
            ],
            [
                'name' => 'Budi Hermawan',
                'email' => 'loket1@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Petugas',
                'counter_id' => $lokets[1]->id,
            ],
            [
                'name' => 'Satrio Manggolo Putro',
                'email' => 'loket2@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Petugas',
                'counter_id' => $lokets[2]->id,
            ],
            [
                'name' => 'Maggots The Big Tree',
                'email' => 'loket3@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Petugas',
                'counter_id' => $lokets[3]->id,
            ],
            [
                'name' => 'Jonathan The Killer',
                'email' => 'loket4@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Petugas',
                'counter_id' => $lokets[4]->id,
            ],
            [
                'name' => 'Consiliegre',
                'email' => 'loket5@starter.com',
                'password' => Hash::make('12345678'),
                'role' => 'Petugas',
                'counter_id' => $lokets[5]->id,
            ],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => $u['password'],
                    'counter_id' => $u['counter_id'],
                ]
            );
            $user->assignRole($u['role']);
        }

        // ----------------------------
        // 6. Pengaturans
        // ----------------------------
        $pengaturans = [
            ['kunci' => 'admin_username', 'nilai' => 'admin', 'deskripsi' => 'Username admin'],
            ['kunci' => 'admin_password', 'nilai' => Hash::make('12345678'), 'deskripsi' => 'Password admin'],
            ['kunci' => 'nama_perusahaan', 'nilai' => 'Lembaga Pemasyarakatan Kelas IIA Bontang', 'deskripsi' => 'Nama Instansi'],
            ['kunci' => 'waktu_reset_antrian', 'nilai' => '00:00:00', 'deskripsi' => 'Waktu reset antrian'],
        ];

        foreach ($pengaturans as $p) {
            Pengaturan::firstOrCreate(['kunci' => $p['kunci']], $p);
        }

        $this->command->info('Seeder awal berhasil dijalankan: Roles, Permissions, Users, Layanans, Lokets, dan Pengaturans telah dibuat!');
    }
}
