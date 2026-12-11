<?php

namespace Database\Seeders;

use App\Models\Field;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        Field::firstOrCreate(
            ['name' => 'Lapangan A'],
            [
                'description' => 'Lapangan Futsal Standard',
                'image' => null,
                'status' => 'active',
            ]
        );

        Field::firstOrCreate(
            ['name' => 'Lapangan B'],
            [
                'description' => 'Lapangan Futsal Intermediate',
                'image' => null,
                'status' => 'active',
            ]
        );

        Field::firstOrCreate(
            ['name' => 'Lapangan C'],
            [
                'description' => 'Lapangan Futsal Advanced',
                'image' => null,
                'status' => 'active',
            ]
        );
    }
}