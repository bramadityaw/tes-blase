<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperHeadSeeder extends Seeder
{
    /**
     * Assigns the department head as the supervisor for the departments' supervisors
     */
    public function run(): void
    {
        $departments = Department::all();
        foreach ($departments as $department) {
            $head = $department->head;
            $supervisors = $department->supervisors;
            foreach ($supervisors as $supervisor) {
                if ($supervisor != $head && ! $supervisor->super_id) {
                    $supervisor->super_id = $head->id;
                    $supervisor->save();
                }
            }
        }
    }
}
