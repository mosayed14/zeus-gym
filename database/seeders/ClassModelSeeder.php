<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassModel;
use Carbon\Carbon;

class ClassModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            [
                'name' => 'CrossFit Training',
                'description' => 'High-intensity training session with functional movements',
                'trainer_id' => null,
                'max_capacity' => 20,
                'current_bookings' => 5,
                'schedule' => Carbon::now()->addDays(1)->setTime(9, 0),
                'duration_minutes' => 60,
                'category' => 'strength',
                'is_active' => true,
                'deducts_session' => true,
            ],
            [
                'name' => 'Yoga Flow',
                'description' => 'Relaxing yoga session for all levels',
                'trainer_id' => null,
                'max_capacity' => 15,
                'current_bookings' => 8,
                'schedule' => Carbon::now()->addDays(2)->setTime(18, 0),
                'duration_minutes' => 75,
                'category' => 'flexibility',
                'is_active' => true,
                'deducts_session' => false,
            ],
            [
                'name' => 'HIIT Cardio',
                'description' => 'High-intensity interval training for cardio fitness',
                'trainer_id' => null,
                'max_capacity' => 25,
                'current_bookings' => 12,
                'schedule' => Carbon::now()->addDays(3)->setTime(7, 0),
                'duration_minutes' => 45,
                'category' => 'cardio',
                'is_active' => true,
                'deducts_session' => true,
            ],
            [
                'name' => 'Strength Training',
                'description' => 'Build muscle and increase strength',
                'trainer_id' => null,
                'max_capacity' => 18,
                'current_bookings' => 3,
                'schedule' => Carbon::now()->addHours(4)->setTime(17, 0),
                'duration_minutes' => 60,
                'category' => 'strength',
                'is_active' => true,
                'deducts_session' => true,
            ],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }

        $this->command->info('Sample class models created successfully!');
    }
}
