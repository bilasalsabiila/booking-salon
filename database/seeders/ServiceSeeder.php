<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Potong Rambut Pria', 'description' => 'Potong rambut standar untuk pria', 'price' => 50000, 'duration_minutes' => 30],
            ['name' => 'Potong Rambut Wanita', 'description' => 'Potong rambut standar untuk wanita', 'price' => 75000, 'duration_minutes' => 45],
            ['name' => 'Creambath', 'description' => 'Perawatan rambut dengan creambath', 'price' => 100000, 'duration_minutes' => 60],
            ['name' => 'Hair Coloring', 'description' => 'Pewarnaan rambut', 'price' => 250000, 'duration_minutes' => 120],
            ['name' => 'Smoothing', 'description' => 'Pelurusan rambut permanen', 'price' => 500000, 'duration_minutes' => 180],
            ['name' => 'Rebonding', 'description' => 'Pelurusan rambut dengan rebonding', 'price' => 600000, 'duration_minutes' => 240],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}