<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeTraining;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $employees = Employee::factory(10)->create();

        // Ensure every category is represented and each employee gets 2-6 trainings.
        $categories = EmployeeTraining::CATEGORIES;

        foreach ($employees as $index => $employee) {
            $count = fake()->numberBetween(2, 6);

            for ($i = 0; $i < $count; $i++) {
                // Guarantee first 5 employees cover all 5 categories sequentially, then randomise.
                $category = ($i === 0 && $index < count($categories))
                    ? $categories[$index]
                    : fake()->randomElement($categories);

                EmployeeTraining::factory()
                    ->for($employee)
                    ->forCategory($category)
                    ->create();
            }
        }
    }
}
