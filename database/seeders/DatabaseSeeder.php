<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $country = Country::create([ 'name' => 'Egypt', 'iso_code' => 'EG' ]);
        $city = City::create([ 'name' => 'Cairo', 'country_id' => $country->id ]);

        $backendSkill = Skill::create([ 'name' => 'Laravel', 'slug' => 'laravel' ]);
        $designSkill = Skill::create([ 'name' => 'UI/UX', 'slug' => 'ui-ux' ]);
        $tag = Tag::create([ 'name' => 'backend', 'slug' => 'backend' ]);

        $client = User::factory()->create([
            'first_name' => 'Sarah',
            'last_name' => 'Alami',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'city_id' => $city->id,
            'is_verified' => true,
            'is_active' => true,
            'api_token' => Str::random(80),
        ]);

        $freelancer = User::factory()->create([
            'first_name' => 'Omar',
            'last_name' => 'Hassan',
            'email' => 'freelancer@example.com',
            'phone' => '+201234567890',
            'password' => Hash::make('password'),
            'role' => 'freelancer',
            'city_id' => $city->id,
            'bio' => 'Experienced backend developer with Laravel and API design expertise.',
            'hourly_rate' => 45.00,
            'is_verified' => true,
            'is_active' => true,
            'api_token' => Str::random(80),
        ]);

        $freelancer->skills()->attach([
            $backendSkill->id => ['years_experience' => 4, 'is_primary' => true],
            $designSkill->id => ['years_experience' => 2, 'is_primary' => false],
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'title' => 'HireHub Backend API MVP',
            'description' => 'Build a Laravel 12 API with user profiles, projects, bids, tags and review workflows.',
            'budget_type' => 'fixed',
            'budget_min' => 2500.00,
            'budget_max' => 3500.00,
            'currency' => 'USD',
            'deadline' => now()->addWeeks(2)->toDateString(),
            'status' => 'open',
        ]);

        $project->tags()->attach($tag->id);

        $project->bids()->create([
            'freelancer_id' => $freelancer->id,
            'amount' => 3000.00,
            'currency' => 'USD',
            'delivery_days' => 12,
            'cover_letter' => 'I can deliver a clean REST API with profile, project and bid workflows using Laravel 12.',
            'status' => 'pending',
        ]);
    }
}
