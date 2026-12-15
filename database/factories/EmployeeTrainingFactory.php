<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeTraining;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeTraining>
 */
class EmployeeTrainingFactory extends Factory
{
    protected $model = EmployeeTraining::class;

    public function definition(): array
    {
        $category = $this->faker->randomElement(EmployeeTraining::CATEGORIES);

        return array_merge(
            ['employee_id' => Employee::factory()],
            $this->attributesForCategory($category)
        );
    }

    public function forCategory(string $category): static
    {
        return $this->state(fn () => $this->attributesForCategory($category));
    }

    /**
     * Build realistic column values respecting the category/column matrix.
     */
    private function attributesForCategory(string $category): array
    {
        $from = Carbon::instance($this->faker->dateTimeBetween('-8 years', '-2 months'));
        $days = $this->faker->randomElement([5, 14, 30, 90, 180]);
        $to = $from->copy()->addDays($days);

        $durationText = match ($days) {
            5 => '5 Days',
            14 => '2 Weeks',
            30 => '1 Month',
            90 => '3 Months',
            default => '6 Months',
        };

        $station = $this->faker->randomElement([
            'Fire & Rescue Station, Thiruvananthapuram',
            'Fire & Rescue Station, Ernakulam',
            'Fire & Rescue Station, Thrissur',
            'Fire & Rescue Station, Kozhikode',
        ]);

        $base = [
            'category' => $category,
            'batch_number' => 'Batch-' . $this->faker->numberBetween(1, 45) . '/' . $from->format('Y'),
            'order_details' => 'Order No. TR-' . $this->faker->numerify('###') . '/' . $from->format('Y') . ' dtd ' . $from->copy()->subDays(10)->format('d-m-Y'),
            'station' => $station,
            'duration_text' => $durationText,
            'duration_from' => $from->format('Y-m-d'),
            'duration_to' => $to->format('Y-m-d'),
            'stp_type' => null,
            'station_attachment' => null,
            'conducted_by' => null,
            'result' => null,
            'theory_attempts' => null,
            'practical_attempts' => null,
            'result_order_details' => null,
            'remarks' => $this->faker->optional(0.3)->sentence(5),
            'employee_signature' => $this->faker->name(),
            'officer_signature' => 'Station Officer',
        ];

        return match ($category) {
            EmployeeTraining::CATEGORY_BASIC => array_merge($base, [
                'course_name' => $this->faker->randomElement([
                    'Basic Fire Fighting & Rescue Course',
                    'Recruit Fireman Training Course',
                ]),
                'order_details' => 'Appt Order No. A1-' . $this->faker->numerify('####') . '/' . $from->format('Y'),
                'training_centre' => 'Kerala Fire & Rescue Services Academy, Thrissur',
                'station_attachment' => $station,
                'theory_attempts' => $this->faker->randomElement([1, 1, 2]),
                'practical_attempts' => $this->faker->randomElement([1, 1, 2]),
                'result_order_details' => 'Res Order No. B2-' . $this->faker->numerify('###') . '/' . $to->format('Y'),
            ]),
            EmployeeTraining::CATEGORY_IN_SERVICE => array_merge($base, [
                'course_name' => $this->faker->randomElement([
                    'Refresher Course on Breathing Apparatus',
                    'Pump Operation & Hydraulics',
                    'Sub Officers In-Service Course',
                ]),
                'order_details' => 'Dep Order No. D1-' . $this->faker->numerify('###') . '/' . $from->format('Y'),
                'training_centre' => 'State Fire Training Academy, Viyyur',
                'result' => $this->faker->randomElement(['Passed', 'Passed', 'Failed']),
                'theory_attempts' => 1,
                'practical_attempts' => $this->faker->randomElement([1, 2]),
                'result_order_details' => 'Res Order No. S1-' . $this->faker->numerify('###') . '/' . $to->format('Y'),
            ]),
            EmployeeTraining::CATEGORY_IMG => array_merge($base, [
                'course_name' => $this->faker->randomElement([
                    'Office Procedures & e-Governance',
                    'Disaster Management & Incident Command',
                    'Service Rules & Financial Code',
                ]),
                'stp_type' => $this->faker->randomElement(['STP', 'Non STP']),
                'training_centre' => $this->faker->randomElement([
                    'IMG Thiruvananthapuram',
                    'IMG Regional Centre, Kakkanad',
                    'IMG Regional Centre, Kozhikode',
                ]),
                'result' => $this->faker->randomElement(['Completed', 'Completed', 'Discontinued']),
            ]),
            EmployeeTraining::CATEGORY_NCDC_NFSC => array_merge($base, [
                'course_name' => $this->faker->randomElement([
                    'Station Officers & Instructors Course',
                    'CBRN Emergency Response Course',
                    'Collapsed Structure Search & Rescue',
                ]),
                'conducted_by' => $this->faker->randomElement(['NCDC', 'NFSC']),
                'training_centre' => $this->faker->randomElement(['NFSC Nagpur', 'NCDC Nagpur']),
                'result' => $this->faker->randomElement(['Completed', 'Completed', 'Discontinued']),
            ]),
            EmployeeTraining::CATEGORY_OTHER => array_merge($base, [
                'course_name' => $this->faker->randomElement([
                    'First Aid & Trauma Care',
                    'Scuba Diving & Swift Water Rescue',
                    'High Angle Rope Rescue',
                ]),
                'conducted_by' => $this->faker->randomElement([
                    'NDRF 4th Battalion',
                    'Indian Red Cross Society',
                    'National Institute of Water Sports',
                ]),
                'training_centre' => $this->faker->randomElement([
                    'Arakkonam NDRF Centre',
                    'Thiruvananthapuram Medical College',
                    'Kochi Naval Base',
                ]),
                'result' => $this->faker->randomElement(['Successfully completed', 'Successfully completed', 'Discontinued']),
            ]),
            default => $base,
        };
    }
}
