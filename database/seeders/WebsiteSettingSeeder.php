<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        foreach (config('website') as $section) {
            foreach ($section as $key => [, , $default]) {
                WebsiteSetting::query()->insertOrIgnore([
                    'key' => $key,
                    'value' => json_encode($default, JSON_THROW_ON_ERROR),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
