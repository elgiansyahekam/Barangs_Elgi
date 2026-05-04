<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User (if not exists)
        User::firstOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'name' => 'Admin Inventaris',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Create Technician Users (if not exists)
        User::firstOrCreate(
            ['email' => 'teknisi1@inventaris.com'],
            [
                'name' => 'Teknisi 1',
                'password' => Hash::make('password123'),
                'role' => 'teknisi',
            ]
        );

        User::firstOrCreate(
            ['email' => 'teknisi2@inventaris.com'],
            [
                'name' => 'Teknisi 2',
                'password' => Hash::make('password123'),
                'role' => 'teknisi',
            ]
        );

        // Create 10 Sample Barang (if not exists)
        Barang::firstOrCreate(
            ['kode_barang' => 'BRG001'],
            [
                'nama_barang' => 'Laptop Dell XPS 13',
                'satuan' => 'Unit',
                'stok' => 25,
                'lokasi' => 'Rak A1',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG002'],
            [
                'nama_barang' => 'Monitor LG 24 Inch',
                'satuan' => 'Unit',
                'stok' => 18,
                'lokasi' => 'Rak A2',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG003'],
            [
                'nama_barang' => 'Keyboard Mechanical RGB',
                'satuan' => 'Unit',
                'stok' => 35,
                'lokasi' => 'Rak B1',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG004'],
            [
                'nama_barang' => 'Mouse Wireless',
                'satuan' => 'Unit',
                'stok' => 42,
                'lokasi' => 'Rak B2',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG005'],
            [
                'nama_barang' => 'USB Cable Type-C',
                'satuan' => 'Box',
                'stok' => 15,
                'lokasi' => 'Rak C1',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG006'],
            [
                'nama_barang' => 'HDMI Cable 2 Meter',
                'satuan' => 'Box',
                'stok' => 22,
                'lokasi' => 'Rak C2',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG007'],
            [
                'nama_barang' => 'Router WiFi 6',
                'satuan' => 'Unit',
                'stok' => 8,
                'lokasi' => 'Rak D1',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG008'],
            [
                'nama_barang' => 'Printer HP LaserJet',
                'satuan' => 'Unit',
                'stok' => 5,
                'lokasi' => 'Rak D2',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG009'],
            [
                'nama_barang' => 'Toner Printer Hitam',
                'satuan' => 'Box',
                'stok' => 32,
                'lokasi' => 'Rak E1',
            ]
        );

        Barang::firstOrCreate(
            ['kode_barang' => 'BRG010'],
            [
                'nama_barang' => 'UPS 2000VA',
                'satuan' => 'Unit',
                'stok' => 3,
                'lokasi' => 'Rak E2',
            ]
        );
    }
}
