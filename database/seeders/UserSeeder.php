<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        $users = [
            [
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
                'email' => 'superadmin@gmail.com',
                'nama_lengkap' => 'SuperAdmin',
                'alamat' => $faker->address, 
                'no_telepon' => '08678842881',
                'tanggal_lahir' => '2000-01-01',
                'jenis_kelamin' => 'laki-laki',
                'avatar' => 'https://static.wikia.nocookie.net/valorant/images/b/b0/Omen_icon.png/revision/latest/smart/width/250/height/250?cb=20230523180801',
                'is_active' => true,
                'is_enable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'email' => 'admin@gmail.com',
                'nama_lengkap' => 'Pustakawan',
                'alamat' => $faker->address, 
                'no_telepon' => '08678428281',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'perempuan',
                'is_active' => true,
                'is_enable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'username' => 'lortel',
                'password' => Hash::make('password123'),
                'email' => 'lortel@gmail.com',
                'nama_lengkap' => 'Lortel Kecheln',
                'alamat' => $faker->address, 
                'no_telepon' => '08732146172',
                'tanggal_lahir' => '2006-01-01',
                'jenis_kelamin' => 'perempuan',
                'avatar' => 'https://static.wikia.nocookie.net/valorant/images/b/b0/Omen_icon.png/revision/latest/smart/width/250/height/250?cb=20230523180801',
                'is_active' => true,
                'is_enable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'username' => 'edward',
                'password' => Hash::make('password123'),
                'email' => 'edward@gmail.com',
                'nama_lengkap' => 'Edward Rothstaylor',
                'alamat' => $faker->address, 
                'no_telepon' => '08732146172',
                'tanggal_lahir' => '2006-01-01',
                'jenis_kelamin' => 'laki-laki',
                'avatar' => 'https://static.wikia.nocookie.net/valorant/images/b/b0/Omen_icon.png/revision/latest/smart/width/250/height/250?cb=20230523180801',
                'is_active' => true,
                'is_enable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ];

        foreach ($users as $data) {
            User::insert([
                'username' => $data['username'],
                'password' =>  $data['password'],
                'email' =>  $data['email'],
                'nama_lengkap' =>  $data['nama_lengkap'],
                'alamat' =>  $data['alamat'], 
                'no_telepon' =>  $data['no_telepon'],
                'tanggal_lahir' =>  $data['tanggal_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'is_active' =>  $data['is_active'],
                'is_enable' =>  $data['is_enable'],
                'created_at' =>  $data['created_at'],
                'updated_at' =>  $data['updated_at'],
            ]);
        }
    }

}
