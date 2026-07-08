<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Minimal 10 data diskon, tanggal mulai dari 2026-07-08 (saat migration dibuat)
        // Masing-masing tanggal unik, 10 hari berturut-turut
        $data = [
            [
                'tanggal'    => '2026-07-08',
                'nominal'    => 50000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-09',
                'nominal'    => 75000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-10',
                'nominal'    => 100000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-11',
                'nominal'    => 125000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-12',
                'nominal'    => 150000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-13',
                'nominal'    => 200000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-14',
                'nominal'    => 175000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-15',
                'nominal'    => 250000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-16',
                'nominal'    => 300000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
            [
                'tanggal'    => '2026-07-17',
                'nominal'    => 350000,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ],
        ];

        foreach ($data as $item) {
            $this->db->table('discount')->insert($item);
        }
    }
}
