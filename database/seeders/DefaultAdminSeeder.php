<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DefaultAdminSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            'name' => 'zerraguiabdelilah',
            'email' => 'zerraguiabdelilah@beaumiel.local',
            'password' => '0661755048',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'phone' => '0661755048',
        ];

        $admin = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->orderBy('id')
            ->first();

        if ($admin) {
            $admin->update($attributes);

            return;
        }

        User::query()->create($attributes);
    }
}
