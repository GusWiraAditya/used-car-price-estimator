<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['id' => 1], // Selalu timpa User dengan ID 1 agar tidak duplikat
            [
                'name' => 'owner',
                'email' => 'owner@gmail.com',
                'password' => \Illuminate\Support\Facades\Hash::make('owner12345'),
                'role' => 'owner',
            ]
        );
    }
}
