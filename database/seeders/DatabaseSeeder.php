<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Distribution;
use App\Models\FoodSurplus;
use App\Models\Merchant;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@foodsave.id'],
            ['name' => 'Admin FoodSave', 'password' => Hash::make('password'), 'role' => 'admin', 'phone' => '081200000001']
        );

        $merchantUser = User::updateOrCreate(
            ['email' => 'roti@foodsave.id'],
            ['name' => 'Budi Santoso', 'password' => Hash::make('password'), 'role' => 'merchant', 'phone' => '081200000002']
        );

        $recipientUser = User::updateOrCreate(
            ['email' => 'panti@foodsave.id'],
            ['name' => 'Siti Aminah', 'password' => Hash::make('password'), 'role' => 'recipient', 'phone' => '081200000003']
        );

        $merchant = Merchant::updateOrCreate(
            ['user_id' => $merchantUser->id],
            [
                'business_name' => 'Toko Roti Harum Manis',
                'category' => 'toko_roti',
                'address' => 'Jl. Dhoho No. 45, Kota Kediri',
                'is_verified' => true,
            ]
        );

        $recipient = Recipient::updateOrCreate(
            ['user_id' => $recipientUser->id],
            [
                'organization_name' => 'Panti Asuhan Kasih Bunda',
                'organization_type' => 'panti_asuhan',
                'beneficiary_count' => 45,
                'address' => 'Jl. Veteran No. 18, Mojoroto, Kediri',
                'is_verified' => true,
            ]
        );

        $surplus1 = FoodSurplus::updateOrCreate(
            ['merchant_id' => $merchant->id, 'title' => 'Paket Roti Manis & Croissant Sore'],
            [
                'description' => 'Roti produksi pagi hari, kondisi masih empuk dan terkemas higienis.',
                'initial_portions' => 30,
                'remaining_portions' => 15,
                'weight_per_portion' => 250,
                'expired_at' => now()->addHours(6),
            ]
        );

        FoodSurplus::updateOrCreate(
            ['merchant_id' => $merchant->id, 'title' => 'Nasi Kotak Ayam Bakar (Surplus Event)'],
            [
                'description' => 'Kelebihan konsumsi seminar, siap disalurkan untuk makan malam.',
                'initial_portions' => 20,
                'remaining_portions' => 20,
                'weight_per_portion' => 450,
                'expired_at' => now()->addHours(4),
            ]
        );

        $claimDelivered = Claim::updateOrCreate(
            ['pickup_code' => 'FS-DONE01'],
            [
                'food_surplus_id' => $surplus1->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => 10,
                'status' => 'picked_up',
            ]
        );

        Distribution::updateOrCreate(
            ['claim_id' => $claimDelivered->id],
            [
                'courier_name' => 'Ahmad Fauzi (Relawan Panti)',
                'portions_delivered' => 10,
                'distributed_at' => now()->subHour(),
                'notes' => 'Diterima lengkap oleh pengurus panti dalam kondisi hangat.',
                'status' => 'delivered',
            ]
        );

        Claim::updateOrCreate(
            ['pickup_code' => 'FS-WAIT02'],
            [
                'food_surplus_id' => $surplus1->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => 5,
                'status' => 'approved',
            ]
        );
    }
}