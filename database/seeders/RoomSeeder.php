<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomClass;
use App\Models\Bed;
use App\Models\Setting;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Kelas Kamar (VVIP, VIP, dll)
        $classes = [
            ['name' => 'VVIP', 'slug' => 'vvip', 'color' => '#F59E0B'], // Emas
            ['name' => 'VIP', 'slug' => 'vip', 'color' => '#10B981'],  // Hijau Emerald
            ['name' => 'Kelas 1', 'slug' => 'kelas-1', 'color' => '#3B82F6'], // Biru
            ['name' => 'Kelas 2', 'slug' => 'kelas-2', 'color' => '#6366F1'], // Indigo
            ['name' => 'Kelas 3', 'slug' => 'kelas-3', 'color' => '#8B5CF6'], // Ungu
            ['name' => 'ICU', 'slug' => 'icu', 'color' => '#EF4444'], // Merah
            ['name' => 'Isolasi', 'slug' => 'isolasi', 'color' => '#6B7280'], // Abu-abu
        ];

        foreach ($classes as $classData) {
            $room = RoomClass::create([
                'name' => $classData['name'],
                'slug' => $classData['slug'],
                'color_code' => $classData['color'],
            ]);

            // 2. Isi setiap kelas dengan 8-10 Bed Dummy
            // Kita acak jumlah bed biar natural
            $totalBeds = rand(8, 12); 
            
            for ($i = 1; $i <= $totalBeds; $i++) {
                // Tentukan status secara acak (80% Kosong, 20% Terisi)
                $status = rand(1, 10) > 2 ? 'kosong' : 'terisi';
                
                // Kalau terisi, kasih nama pasien dummy
                $patient = $status == 'terisi' ? 'Pasien Dummy ' . $i : null;

                Bed::create([
                    'room_class_id' => $room->id,
                    'bed_number' => $classData['name'] . '-' . str_pad($i, 2, '0', STR_PAD_LEFT), // Contoh: VVIP-01
                    'status' => $status,
                    'patient_name' => $patient,
                ]);
            }
        }

        // 3. Buat Setting Running Text Default
        Setting::create([
            'key' => 'running_text',
            'value' => 'Selamat Datang di RS Sakinah Mojokerto. Ketersediaan kamar diperbarui secara real-time. Hubungi resepsionis untuk informasi lebih lanjut.',
        ]);
        
        // 4. Buat Akun Admin (Biar kamu bisa login nanti)
        \App\Models\User::create([
            'name' => 'Admin Pusat',
            'email' => 'admin@rssakinah.com',
            'password' => bcrypt('password123'), // Passwordnya: password123
        ]);
    }
}