<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create or update a default admin and a test user (avoid duplicates)
        User::updateOrCreate(
            ['email' => 'admin@admin.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'pengurus',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'ortu',
                'email_verified_at' => now(),
            ]
        );
        
        // Create sample permission requests and health records
        \App\Models\PermissionRequest::factory()->count(8)->create(['status'=>'approved']);
        \App\Models\PermissionRequest::factory()->count(5)->create(['status'=>'pending']);

        \App\Models\HealthRecord::factory()->count(20)->create();

        // Create santri
        $santris = \App\Models\Santri::factory()->count(30)->create();

        // For each santri create 0-3 izin entries and related records
        foreach ($santris as $santri) {
            $count = rand(0,3);
            for ($i = 0; $i < $count; $i++) {
                $izin = \App\Models\IzinKesehatan::factory()->create([
                    'santri_id' => $santri->id,
                    'tanggal_izin' => now()->subDays(rand(0,365))->toDateString(),
                ]);

                if (rand(1,100) <= 40) {
                    \App\Models\SuratRekomendasi::factory()->create(['izin_id' => $izin->id]);
                }

                if (rand(1,100) <= 70) {
                    \App\Models\HasilPemeriksaan::factory()->create(['izin_id' => $izin->id]);
                }

                if (rand(1,100) <= 50) {
                    \App\Models\Lampiran::factory()->create(['izin_id' => $izin->id]);
                }

                // add a few activity logs
                \App\Models\LogActivity::factory()->count(rand(1,3))->create(['izin_id' => $izin->id]);
            }
        }
    }
}
