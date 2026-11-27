<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            throw new RuntimeException('Учебные записи можно создавать только в локальной среде.');
        }

        $accounts = [
            ['phone' => '+70000000001', 'full_name' => 'Учебный клиент', 'role' => User::ROLE_CLIENT],
            ['phone' => '+70000000002', 'full_name' => 'Учебный сотрудник', 'role' => User::ROLE_EMPLOYEE],
        ];

        foreach ($accounts as $account) {
            if (User::where('phone', $account['phone'])->exists()) {
                continue;
            }

            $code = $this->command->secret($account['full_name'].' '.$account['phone'].' — задайте четырёхзначный код');
            if (! is_string($code) || ! preg_match('/\A[0-9]{4}\z/', $code)) {
                throw new RuntimeException('Учебный код должен состоять из четырёх цифр.');
            }

            User::firstOrCreate(['phone' => $account['phone']], $account + ['code_hash' => Hash::make($code)]);
        }
    }
}
