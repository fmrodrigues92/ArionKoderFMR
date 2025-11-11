<?php

namespace Database\Seeders;

use ArionKoderFMR\Infrastructure\Models\Organization;
use ArionKoderFMR\Infrastructure\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $org = Organization::firstOrCreate(['name' => 'Acme Inc']);

        Project::firstOrCreate([
            'organization_id' => $org->id,
            'title' => 'Website Redesign'
        ], [
            'description' => 'Refresh corporate website',
            'status' => 'Planning',
            'is_public' => true,
        ]);

        Project::firstOrCreate([
            'organization_id' => $org->id,
            'title' => 'Mobile App'
        ], [
            'description' => 'Client mobile application',
            'status' => 'Active',
            'is_public' => true,
        ]);
    }
}
