<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['user_id' => 1, 'role' => 'superadmin', 'is_enable' => true],
            ['user_id' => 2, 'role' => 'admin', 'is_enable' => true],
            ['user_id' => 3, 'role' => 'member', 'is_enable' => true],
            ['user_id' => 4, 'role' => 'member', 'is_enable' => true],
        ];

        foreach ($roles as $data) {
            Role::insert([
                'user_id' => $data['user_id'],
                'role' =>  $data['role'],
                'is_enable' =>  $data['is_enable'],
                'created_at' =>  Carbon::now(),
                'updated_at' =>  Carbon::now(),
            ]);
        }
    }
}
