<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\PortfolioDefaults;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortfolioDefaults::all() as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
