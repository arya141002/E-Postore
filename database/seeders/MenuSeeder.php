<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'label' => 'Dashboard',
            'route_name' => 'dashboard',
            'icon' => 'typcn typcn-device-desktop',
            'order' => 1
        ]);
    }
}
