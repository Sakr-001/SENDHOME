<?php

namespace Database\Seeders;

use App\Models\Cashier;
use App\Models\Recipient;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->makeUser('Admin', 'admin@demo.test', 'admin');
        $sender = $this->makeUser('Demo Son', 'sender@demo.test', 'sender');
        $mother = $this->makeUser('Demo Mother', 'mother@demo.test', 'recipient');

        foreach ([1, 2] as $number) {
            $user = $this->makeUser("Cashier $number", "cashier$number@demo.test", 'cashier');

            Cashier::updateOrCreate(
                ['user_id' => $user->id],
                ['balance' => 5000000, 'is_available' => true] // 50,000 EGP
            );
        }

        Recipient::updateOrCreate(
            ['sender_id' => $sender->id, 'user_id' => $mother->id],
            ['wallet_type' => 'vodafone_cash', 'wallet_number' => 'DEMO-0001']
        );

        Setting::updateOrCreate(
            ['id' => 1],
            ['exchange_rate_piasters' => 5000, 'platform_fee_bps' => 100, 'cashier_fee_bps' => 100]
        );
    }

    private function makeUser(string $name, string $email, string $role): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = 'password'; // hashed by the model
        $user->role = $role;
        $user->is_active = true;
        $user->save();

        return $user;
    }
}
