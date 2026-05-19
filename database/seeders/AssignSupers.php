<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Supervisor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignSupers extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();
        $supervisors = Supervisor::all();

        for ($i = 0; $i < $employees->count(); $i++) {
            $e = $employees->get($i);
            $s = $supervisors->get($i);
            $e->super_id = $supervisors->get(rand(0, $employees->count() - 1))?->id;
            $e->save();
            if ($i % 7 === 0 && $i !== 0) {
                $s->super_id = $supervisors->get($i - 4)->id;
                $s->save();
            }
        }
    }
}
