<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'SA001',
                'phone' => '+201000000001',
                'account_status' => 'active',
                'role' => 'Super Admin',
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'AD001',
                'phone' => '+201000000002',
                'account_status' => 'active',
                'role' => 'Admin',
            ],
            [
                'name' => 'Reception Staff',
                'email' => 'reception@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'RC001',
                'phone' => '+201000000006',
                'account_status' => 'active',
                'role' => 'Reception',
            ],
            [
                'name' => 'John Staff',
                'email' => 'staff@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'ST001',
                'phone' => '+201000000003',
                'account_status' => 'active',
                'role' => 'Staff',
            ],
            [
                'name' => 'Sarah Member',
                'email' => 'member@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'ME001',
                'phone' => '+201000000004',
                'birth_date' => '1990-01-15',
                'gender' => 'female',
                'account_status' => 'active',
                'role' => 'Member',
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'password' => bcrypt('password'),
                'card_id' => 'ME002',
                'phone' => '+201000000005',
                'birth_date' => '1985-05-20',
                'gender' => 'male',
                'account_status' => 'pending',
                'role' => 'Member',
            ],
            [
                'name' => 'Ahmed Mohamed',
                'email' => 'ahmed@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'ME003',
                'phone' => '+201000000007',
                'birth_date' => '1992-03-10',
                'gender' => 'male',
                'address' => 'Cairo, Egypt',
                'account_status' => 'active',
                'role' => 'Member',
            ],
            [
                'name' => 'Fatima Ali',
                'email' => 'fatima@zeusgym.com',
                'password' => bcrypt('password'),
                'card_id' => 'ME004',
                'phone' => '+201000000008',
                'birth_date' => '1995-08-22',
                'gender' => 'female',
                'address' => 'Alexandria, Egypt',
                'account_status' => 'active',
                'role' => 'Member',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']); // Remove role from user data
            
            $user = User::firstOrCreate([
                'email' => $userData['email']
            ], $userData);

            // Assign role
            $user->assignRole($role);
        }
    }
}
