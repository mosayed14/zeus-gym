<?php

namespace App\Services;

use App\Models\User;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register a new user based on role.
     */
    public function register(array $data, string $role): User
    {
        return DB::transaction(function () use ($data, $role) {
            $user = User::create([
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $profileData = $this->prepareProfileData($data, $role);

            switch ($role) {
                case 'admin':
                    $profile = Admin::create($profileData);
                    $user->assignRole('Admin');
                    break;
                case 'staff':
                    $profile = Staff::create($profileData);
                    $user->assignRole('Staff');
                    break;
                case 'subscriber':
                    $profile = Subscriber::create($profileData);
                    $user->assignRole('Member');
                    break;
                default:
                    throw new \InvalidArgumentException("Invalid role: {$role}");
            }

            $user->userable()->associate($profile);
            $user->save();

            return $user;
        });
    }

    /**
     * Prepare profile data based on role.
     */
    private function prepareProfileData(array $data, string $role): array
    {
        $baseData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'gender' => $data['gender'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        switch ($role) {
            case 'admin':
                return array_merge($baseData, [
                    'status' => 'active',
                ]);

            case 'staff':
                return array_merge($baseData, [
                    'employee_id' => Staff::generateEmployeeId(),
                    'qr_code' => $this->generateQrCode('staff', $data['name'], $data['email']),
                    'employment_status' => 'active',
                    'salary' => $data['salary'] ?? 0,
                    'work_start_time' => $data['work_start_time'] ?? '09:00',
                    'work_end_time' => $data['work_end_time'] ?? '17:00',
                    'grace_period_minutes' => $data['grace_period_minutes'] ?? 15,
                    'deduction_per_minute' => $data['deduction_per_minute'] ?? 0.50,
                ]);

            case 'subscriber':
                return array_merge($baseData, [
                    'member_id' => Subscriber::generateMemberId(),
                    'qr_code' => $this->generateQrCode('member', $data['name'], $data['email']),
                    'barcode' => $this->generateBarcode(),
                    'account_status' => 'pending', // Start as pending for approval
                ]);

            default:
                throw new \InvalidArgumentException("Invalid role: {$role}");
        }
    }

    /**
     * Generate QR code data.
     */
    private function generateQrCode(string $type, string $name, string $email): string
    {
        return json_encode([
            'type' => $type,
            'name' => $name,
            'email' => $email,
            'generated_at' => now()->toISOString(),
        ]);
    }

    /**
     * Generate barcode data.
     */
    private function generateBarcode(): string
    {
        return 'MBR' . date('Y') . str_pad(random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Login user and update last login.
     */
    public function login(User $user): bool
    {
        $user->updateLastLogin();
        return true;
    }

    /**
     * Get user by credentials with profile.
     */
    public function getUserByCredentials(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }

    /**
     * Create admin user (system setup).
     */
    public function createAdmin(array $data): User
    {
        return $this->register($data, 'admin');
    }

    /**
     * Create staff user.
     */
    public function createStaff(array $data): User
    {
        return $this->register($data, 'staff');
    }

    /**
     * Register subscriber (public registration).
     */
    public function registerSubscriber(array $data): User
    {
        return $this->register($data, 'subscriber');
    }
}
