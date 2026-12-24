<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Seeds what every installation needs: admin roles and the website's starting content. */
    public function run(): void
    {
        $this->call([RolesAndPermissionsSeeder::class, WebsiteContentSeeder::class, LiveSyncSeeder::class]);
    }
}
