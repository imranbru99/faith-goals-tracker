<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\FaithAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 1'],
            [
                'aim_name' => 'Aim 1',
                'season_name' => 'advent',
                'review_on' => '2026-12-02',
                'evidence' => 'Evidence you accept 1',
                'seen' => true,
                'weeks' => 3,
                'review' => 'Notes for review on record 1.'
            ]
        );
        \App\Models\FaithAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 2'],
            [
                'aim_name' => 'Aim 2',
                'season_name' => 'lent',
                'review_on' => '2026-12-03',
                'evidence' => 'Evidence you accept 2',
                'seen' => false,
                'weeks' => 7,
                'review' => 'Notes for review on record 2.'
            ]
        );
        \App\Models\FaithAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 3'],
            [
                'aim_name' => 'Aim 3',
                'season_name' => 'ordinary',
                'review_on' => '2026-12-04',
                'evidence' => 'Evidence you accept 3',
                'seen' => true,
                'weeks' => 11,
                'review' => 'Notes for review on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Creedmark Ministry',
                'reach' => 'desk1@faith-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Creedmark Ministry',
                'reach' => 'desk2@faith-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Creedmark Ministry',
                'reach' => 'desk3@faith-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
