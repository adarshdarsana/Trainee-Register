<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeTraining;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTrainingTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Arun Kumar',
            'pen' => '554433',
            'designation' => 'Fire and Rescue Officer',
            'rank_number' => 'R-102',
            'station_office' => 'Fire & Rescue Station, Thrissur',
            'district' => 'Thrissur',
            'region' => 'Ernakulam Region',
            'executive_status' => 'Executive',
            'date_of_entry' => '2016-06-01',
            'date_of_birth' => '1991-04-10',
            'date_of_retirement' => '2047-04-30',
            'academic_qualification' => 'B.Sc Chemistry',
            'technical_qualification' => 'Diploma in Fire Engineering',
            'home_address' => 'Rose Villa, Thrissur District',
            'particulars_remarks' => 'Verified service book',
            'general_remarks' => 'Good performance',
        ], $overrides);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $employee = Employee::factory()->create();

        $this->get(route('employees.index'))->assertRedirect(route('login'));
        $this->get(route('employees.create'))->assertRedirect(route('login'));
        $this->post(route('employees.store'), [])->assertRedirect(route('login'));
        $this->get(route('employees.show', $employee))->assertRedirect(route('login'));
        $this->get(route('employees.edit', $employee))->assertRedirect(route('login'));
        $this->put(route('employees.update', $employee), [])->assertRedirect(route('login'));
        $this->delete(route('employees.destroy', $employee))->assertRedirect(route('login'));
    }

    public function test_index_lists_employees_and_filters_by_search_with_pagination_query_string(): void
    {
        $viewer = User::factory()->viewer()->create();

        $match = Employee::factory()->create([
            'name' => 'Unique Searchable Officer',
            'pen' => '777888',
            'station_office' => 'Fire & Rescue Station, Alappuzha',
            'district' => 'Alappuzha',
        ]);

        // Create 16 other employees in a different district to trigger pagination.
        Employee::factory()->count(16)->create([
            'name' => 'Other Person',
            'station_office' => 'Fire & Rescue Station, Kannur',
            'district' => 'Kannur',
        ]);

        // Search by PEN
        $this->actingAs($viewer)
            ->get(route('employees.index', ['search' => '777888']))
            ->assertOk()
            ->assertSee('Unique Searchable Officer')
            ->assertDontSee('Other Person');

        // Search by Name
        $this->actingAs($viewer)
            ->get(route('employees.index', ['search' => 'Unique Searchable']))
            ->assertOk()
            ->assertSee($match->pen);

        // Search by Station
        $this->actingAs($viewer)
            ->get(route('employees.index', ['search' => 'Alappuzha']))
            ->assertOk()
            ->assertSee($match->pen);

        // Search with > 15 matches preserves query string in pagination links
        $this->actingAs($viewer)
            ->get(route('employees.index', ['search' => 'Kannur']))
            ->assertOk()
            ->assertSee('search=Kannur');
    }

    public function test_store_creates_employee_and_trainings_across_categories(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = $this->validPayload([
            'trainings' => [
                'basic' => [
                    [
                        'course_name' => 'Recruit Fireman Course',
                        'batch_number' => 'B-12',
                        'station_attachment' => 'Thrissur Station',
                        'theory_attempts' => 1,
                        'practical_attempts' => 1,
                    ],
                ],
                'in_service' => [
                    [
                        'course_name' => 'Pump Hydraulics',
                        'result' => 'Passed',
                        'theory_attempts' => 1,
                        'practical_attempts' => 2,
                    ],
                ],
                'img' => [
                    [
                        'course_name' => 'e-Governance Workshop',
                        'stp_type' => 'STP',
                        'result' => 'Completed',
                    ],
                ],
                'ncdc_nfsc' => [
                    [
                        'course_name' => 'Station Officers Course',
                        'conducted_by' => 'NFSC',
                        'result' => 'Completed',
                    ],
                ],
                'other' => [
                    [
                        'course_name' => 'Rope Rescue',
                        'conducted_by' => 'NDRF',
                        'result' => 'Successfully completed',
                    ],
                ],
            ],
        ]);

        $response = $this->actingAs($editor)->post(route('employees.store'), $payload);

        $employee = Employee::where('pen', '554433')->firstOrFail();
        $response->assertRedirect(route('employees.show', $employee));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('employees', 1);
        $this->assertDatabaseCount('employee_trainings', 5);
        $this->assertDatabaseHas('employee_trainings', [
            'employee_id' => $employee->id,
            'category' => 'basic',
            'course_name' => 'Recruit Fireman Course',
            'station_attachment' => 'Thrissur Station',
        ]);
        $this->assertDatabaseHas('employee_trainings', [
            'employee_id' => $employee->id,
            'category' => 'img',
            'stp_type' => 'STP',
            'result' => 'Completed',
        ]);
    }

    public function test_blank_course_name_rows_are_ignored(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = $this->validPayload([
            'trainings' => [
                'basic' => [
                    ['course_name' => '   ', 'batch_number' => 'IGNORED-1'],
                    ['course_name' => 'Actual Basic Course', 'batch_number' => 'B-01'],
                ],
                'img' => [
                    ['course_name' => '', 'stp_type' => 'STP'],
                ],
            ],
        ]);

        $this->actingAs($editor)->post(route('employees.store'), $payload)->assertRedirect();

        $this->assertDatabaseCount('employee_trainings', 1);
        $this->assertDatabaseHas('employee_trainings', [
            'category' => 'basic',
            'course_name' => 'Actual Basic Course',
        ]);
    }

    public function test_update_replaces_trainings_and_allows_own_pen(): void
    {
        $editor = User::factory()->editor()->create();
        $employee = Employee::factory()->create(['pen' => '112233']);
        EmployeeTraining::factory()->for($employee)->forCategory('basic')->create([
            'course_name' => 'Old Basic Course',
        ]);
        EmployeeTraining::factory()->for($employee)->forCategory('img')->create([
            'course_name' => 'Old IMG Course',
        ]);

        $payload = $this->validPayload([
            'name' => 'Updated Name',
            'pen' => '112233',
            'trainings' => [
                'other' => [
                    [
                        'course_name' => 'New Water Rescue',
                        'conducted_by' => 'NIWS',
                        'result' => 'Successfully completed',
                    ],
                ],
            ],
        ]);

        $response = $this->actingAs($editor)->put(route('employees.update', $employee), $payload);

        $response->assertRedirect(route('employees.show', $employee));
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Updated Name',
            'pen' => '112233',
        ]);
        $this->assertDatabaseMissing('employee_trainings', [
            'employee_id' => $employee->id,
            'course_name' => 'Old Basic Course',
        ]);
        $this->assertDatabaseCount('employee_trainings', 1);
        $this->assertDatabaseHas('employee_trainings', [
            'employee_id' => $employee->id,
            'category' => 'other',
            'course_name' => 'New Water Rescue',
        ]);
    }

    public function test_duplicate_pen_is_rejected(): void
    {
        $editor = User::factory()->editor()->create();
        $existing = Employee::factory()->create(['pen' => '998877']);
        $other = Employee::factory()->create(['pen' => '665544']);

        $this->actingAs($editor)
            ->post(route('employees.store'), $this->validPayload(['pen' => '998877']))
            ->assertSessionHasErrors('pen');

        $this->actingAs($editor)
            ->put(route('employees.update', $other), $this->validPayload(['pen' => $existing->pen]))
            ->assertSessionHasErrors('pen');
    }

    public function test_retirement_before_date_of_birth_is_rejected(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = $this->validPayload([
            'date_of_birth' => '1990-05-10',
            'date_of_retirement' => '1989-05-10',
        ]);

        $this->actingAs($editor)
            ->post(route('employees.store'), $payload)
            ->assertSessionHasErrors('date_of_retirement');
    }

    public function test_invalid_category_options_and_unknown_categories_are_rejected(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = $this->validPayload([
            'trainings' => [
                'basic' => [
                    ['course_name' => 'Basic', 'result' => 'Passed'],
                ],
                'in_service' => [
                    ['course_name' => 'In-Service', 'result' => 'Completed'],
                ],
                'img' => [
                    ['course_name' => 'IMG', 'stp_type' => 'InvalidType'],
                ],
                'ncdc_nfsc' => [
                    ['course_name' => 'NCDC', 'conducted_by' => 'OtherOrg'],
                ],
                'invalid_category' => [
                    ['course_name' => 'Hack'],
                ],
            ],
        ]);

        $this->actingAs($editor)
            ->post(route('employees.store'), $payload)
            ->assertSessionHasErrors([
                'trainings',
                'trainings.basic.0.result',
                'trainings.in_service.0.result',
                'trainings.img.0.stp_type',
                'trainings.ncdc_nfsc.0.conducted_by',
            ]);
    }

    public function test_destroy_deletes_employee_and_cascades_trainings(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = Employee::factory()->create();
        EmployeeTraining::factory()->count(3)->for($employee)->forCategory('basic')->create();

        $response = $this->actingAs($admin)->delete(route('employees.destroy', $employee));

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseCount('employee_trainings', 0);
    }

    public function test_show_displays_particulars_and_nil_for_empty_categories(): void
    {
        $viewer = User::factory()->viewer()->create();
        $employee = Employee::factory()->create([
            'name' => 'Proforma Show Officer',
            'pen' => '445566',
        ]);
        EmployeeTraining::factory()->for($employee)->forCategory('basic')->create([
            'course_name' => 'Basic Safety Course',
        ]);

        $response = $this->actingAs($viewer)->get(route('employees.show', $employee));

        $response->assertOk()
            ->assertSee('Training Register — Proforma-A', false)
            ->assertSee('Proforma Show Officer')
            ->assertSee('445566')
            ->assertSee('Basic Safety Course')
            ->assertSee('Nil');
    }

    public function test_role_based_authorization_is_enforced(): void
    {
        $viewer = User::factory()->viewer()->create();
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();
        $employee = Employee::factory()->create();

        // Viewer: read only
        $this->actingAs($viewer)->get(route('employees.index'))->assertOk();
        $this->actingAs($viewer)->get(route('employees.show', $employee))->assertOk();
        $this->actingAs($viewer)->get(route('employees.create'))->assertForbidden();
        $this->actingAs($viewer)->post(route('employees.store'), $this->validPayload())->assertForbidden();
        $this->actingAs($viewer)->get(route('employees.edit', $employee))->assertForbidden();
        $this->actingAs($viewer)->put(route('employees.update', $employee), $this->validPayload(['pen' => $employee->pen]))->assertForbidden();
        $this->actingAs($viewer)->delete(route('employees.destroy', $employee))->assertForbidden();

        // Editor: can create & update, cannot delete
        $this->actingAs($editor)->get(route('employees.create'))->assertOk();
        $this->actingAs($editor)->get(route('employees.edit', $employee))->assertOk();
        $this->actingAs($editor)->delete(route('employees.destroy', $employee))->assertForbidden();

        // Admin: can delete
        $this->actingAs($admin)->delete(route('employees.destroy', $employee))->assertRedirect(route('employees.index'));
    }

    public function test_index_filters_by_district_region_and_executive_status(): void
    {
        $viewer = User::factory()->viewer()->create();

        Employee::factory()->create([
            'name' => 'Target Executive',
            'pen' => '100001',
            'district' => 'Thrissur',
            'region' => 'Ernakulam Region',
            'executive_status' => 'Executive',
        ]);

        Employee::factory()->create([
            'name' => 'Same District NonExec',
            'pen' => '100002',
            'district' => 'Thrissur',
            'region' => 'Ernakulam Region',
            'executive_status' => 'Non-Executive',
        ]);

        Employee::factory()->create([
            'name' => 'Other Region Officer',
            'pen' => '100003',
            'district' => 'Kozhikode',
            'region' => 'Kozhikode Region',
            'executive_status' => 'Executive',
        ]);

        $this->actingAs($viewer)
            ->get(route('employees.index', [
                'district' => 'Thrissur',
                'region' => 'Ernakulam Region',
                'executive_status' => 'Executive',
            ]))
            ->assertOk()
            ->assertSee('Target Executive')
            ->assertDontSee('Same District NonExec')
            ->assertDontSee('Other Region Officer');
    }
}
