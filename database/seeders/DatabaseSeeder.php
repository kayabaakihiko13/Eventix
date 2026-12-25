<?php

namespace Database\Seeders;

use App\Models\Crews;
use App\Models\Tickets;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'testuser'],
            [
                'firstname' => 'Test',
                'lastname' => 'User',
                'email' => 'test@example.com',
                'password' => 'password',
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $admin = User::updateOrCreate(
            ['username' => 'testadmin'],
            [
                'firstname' => 'Test',
                'lastname' => 'Admin',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        Crews::updateOrCreate(
            ['username' => 'testcrew'],
            [
                'firstname' => 'Test',
                'lastname' => 'Crew',
                'email' => 'crew@example.com',
                'password' => 'password',
                'number_phone' => '081234567890',
                'identity_file_path' => 'identities/demo.png',
            ]
        );

        $events = [
            'Neon Night Festival 2027' => [
                'student' => 99000,
                'regular' => 149000,
                'vip' => 299000,
            ],
            'Soundwave Music Fest' => [
                'student' => 120000,
                'regular' => 199000,
                'vip' => 349000,
            ],
            'Startup & Creative Summit' => [
                'student' => 49000,
                'regular' => 99000,
                'vip' => 199000,
            ],
        ];

        $stocks = [
            'student' => 50,
            'regular' => 150,
            'vip' => 30,
        ];

        $labels = [
            'student' => 'Student',
            'regular' => 'Regular',
            'vip' => 'VIP',
        ];

        foreach ($events as $eventName => $prices) {
            foreach ($prices as $jenis => $harga) {
                $deskripsi = $eventName.' - Tiket '.$labels[$jenis];

                Tickets::updateOrCreate(
                    [
                        'jenis' => $jenis,
                        'deskripsi' => $deskripsi,
                    ],
                    [
                        'user_id' => $admin->user_id,
                        'harga' => $harga,
                        'stock' => $stocks[$jenis],
                        'status' => true,
                    ]
                );
            }
        }
    }
}
