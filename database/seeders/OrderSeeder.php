<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel orders.
     */
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'id' => 1,
                'user_id' => 1,
                'invoice_number' => 'INV-20241101-001',
                'gross_amount' => 45000,
                'status' => 'paid',
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(3),
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'invoice_number' => 'INV-20241102-002',
                'gross_amount' => 30000,
                'status' => 'pending',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'invoice_number' => 'INV-20241103-003',
                'gross_amount' => 52000,
                'status' => 'paid',
                'created_at' => Carbon::now()->subDay(),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'id' => 4,
                'user_id' => 3,
                'invoice_number' => 'INV-20241104-004',
                'gross_amount' => 27000,
                'status' => 'cancelled',
                'created_at' => Carbon::now()->subHours(5),
                'updated_at' => Carbon::now()->subHours(5),
            ],
            [
                'id' => 5,
                'user_id' => 2,
                'invoice_number' => 'INV-20241105-005',
                'gross_amount' => 60000,
                'status' => 'paid',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
