<?php

namespace Database\Seeders;

use App\Models\PaymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentTypes = [
            ['nama' => 'Transfer Bank BCA'],
            ['nama' => 'Transfer Bank Mandiri'],
            ['nama' => 'Transfer Bank BNI'],
            ['nama' => 'Transfer Bank BRI'],
            ['nama' => 'E-Wallet GoPay'],
            ['nama' => 'E-Wallet OVO'],
            ['nama' => 'E-Wallet Dana'],
            ['nama' => 'E-Wallet ShopeePay'],
            ['nama' => 'Cash/Tunai'],
            ['nama' => 'Kartu Kredit/Debit'],
        ];

        foreach ($paymentTypes as $type) {
            PaymentType::create($type);
        }
    }
}
