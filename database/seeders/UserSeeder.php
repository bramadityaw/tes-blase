<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Employee;
use App\Models\SuperAdmin;
use App\Models\Supervisor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->delete();
        Admin::factory()->state([
            'user_name' => 'admin',
            'email' => 'admin@XYZ.co.id',
            'password' => Hash::make('pw_admin'),
        ])->create();

        SuperAdmin::factory()->state([
            'user_name' => 'admin_it',
            'email' => 'admin_it@XYZ.co.id',
            'password' => Hash::make('pw_admin_it'),
        ])->create();

        for ($i = 0; $i < 10; $i++) {
            $uname = fake()->userName();
            Employee::factory()->state([
                'user_name' => $uname,
                'email' => $uname . '@XYZ.co.id',
                'password' => Hash::make($uname . '_employ'),
            ])->create();
            $uname = fake()->userName();
            Supervisor::factory()->state([
                'user_name' => $uname,
                'email' => $uname . '@XYZ.co.id',
                'password' => Hash::make($uname . '_super'),
            ])->create();
        }
    }
}
