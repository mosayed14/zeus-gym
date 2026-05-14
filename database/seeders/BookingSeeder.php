<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\ClassModel;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first active member and first class
        $user = User::where('account_status', 'active')->whereHas('roles', function($query) {
            $query->where('name', 'Member');
        })->first();
        
        $classModel = ClassModel::first();
        
        if ($user && $classModel) {
            // Create a sample booking
            Booking::create([
                'user_id' => $user->id,
                'class_model_id' => $classModel->id,
                'booking_time' => Carbon::now(),
                'status' => 'booked',
                'notes' => 'Sample booking for testing',
            ]);
            
            $this->command->info('Sample booking created successfully!');
        } else {
            $this->command->info('Could not create booking - missing user or class');
        }
    }
}
