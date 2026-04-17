<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Biodata;

class BiodataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Biodata::create([
            'name' => 'Kim Pasignasigna',
            'age' => 23,
            'institution' => 'Aces Tagam College Inc.',
            'course' => 'BSIT',
            'address' => 'Villa Cacacho, Mankilam, Tagum City',
            'experience' => 'of being cheated HAHAHA',
            'hobby' => 'reading, playing online games',
            'skills' => 'I can stay on someone who hurt me',
            'profile_image' => null,
        ]);
    }
}
