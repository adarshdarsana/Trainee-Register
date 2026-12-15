<?php

namespace Database\Factories;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        $districtsByRegion = [
            'Thiruvananthapuram Region' => ['Thiruvananthapuram', 'Kollam', 'Pathanamthitta'],
            'Ernakulam Region' => ['Ernakulam', 'Thrissur', 'Kottayam'],
            'Kozhikode Region' => ['Kozhikode', 'Malappuram', 'Kannur'],
        ];

        $region = $this->faker->randomElement(array_keys($districtsByRegion));
        $district = $this->faker->randomElement($districtsByRegion[$region]);
        $executiveStatus = $this->faker->randomElement(['Executive', 'Non-Executive']);

        $designations = $executiveStatus === 'Executive'
            ? [
                'Fire and Rescue Officer',
                'Senior Fire and Rescue Officer',
                'Assistant Station Officer',
                'Station Officer',
                'Fire and Rescue Officer (Driver)',
            ]
            : ['Senior Clerk', 'Clerk', 'Office Attendant'];

        $dob = Carbon::instance($this->faker->dateTimeBetween('-53 years', '-26 years'));
        $dateOfEntry = $dob->copy()->addYears($this->faker->numberBetween(20, 25))->addDays($this->faker->numberBetween(0, 180));
        $dateOfRetirement = $dob->copy()->addYears(56)->endOfMonth();

        return [
            'name' => $this->faker->name(),
            'pen' => $this->faker->unique()->numerify('######'),
            'designation' => $this->faker->randomElement($designations),
            'rank_number' => $executiveStatus === 'Executive'
                ? 'R-' . $this->faker->numerify('###')
                : null,
            'station_office' => 'Fire & Rescue Station, ' . $district,
            'district' => $district,
            'region' => $region,
            'executive_status' => $executiveStatus,
            'date_of_entry' => $dateOfEntry->format('Y-m-d'),
            'date_of_birth' => $dob->format('Y-m-d'),
            'date_of_retirement' => $dateOfRetirement->format('Y-m-d'),
            'academic_qualification' => $this->faker->randomElement([
                'SSLC',
                'Plus Two',
                'B.Sc Physics',
                'B.A. Economics',
                'B.Tech Mechanical',
            ]),
            'technical_qualification' => $this->faker->optional(0.7)->randomElement([
                'Diploma in Fire Engineering',
                'Heavy Passenger & Goods Driving License',
                'Certificate in Industrial Safety',
                'ITI Electrician',
            ]),
            'home_address' => $this->faker->streetAddress() . ', ' . $district . ' District, PIN ' . $this->faker->numerify('6#####'),
            'particulars_remarks' => $this->faker->optional(0.3)->sentence(6),
            'general_remarks' => $this->faker->optional(0.4)->sentence(8),
        ];
    }
}
