<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\EmployeeTraining;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeTrainingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Employee::class);

        $search = trim((string) $request->query('search', ''));
        $district = trim((string) $request->query('district', ''));
        $region = trim((string) $request->query('region', ''));
        $executiveStatus = trim((string) $request->query('executive_status', ''));

        $employees = Employee::withCount('trainings')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('pen', 'like', "%{$search}%")
                        ->orWhere('station_office', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            })
            ->when($district !== '', fn ($q) => $q->where('district', $district))
            ->when($region !== '', fn ($q) => $q->where('region', $region))
            ->when(in_array($executiveStatus, ['Executive', 'Non-Executive'], true), function ($q) use ($executiveStatus) {
                $q->where('executive_status', $executiveStatus);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $districts = Employee::query()->select('district')->distinct()->orderBy('district')->pluck('district');
        $regions = Employee::query()->select('region')->distinct()->orderBy('region')->pluck('region');

        return view('employees.index', compact(
            'employees',
            'search',
            'district',
            'region',
            'executiveStatus',
            'districts',
            'regions'
        ));
    }

    public function create(): View
    {
        $this->authorize('create', Employee::class);

        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->authorize('create', Employee::class);

        $validated = $request->validated();

        $employee = DB::transaction(function () use ($validated) {
            $employee = Employee::create(Arr::except($validated, ['trainings']));
            $this->syncTrainings($employee, $validated['trainings'] ?? []);

            return $employee;
        });

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee training record created successfully.');
    }

    public function show(Employee $employee): View
    {
        $this->authorize('view', $employee);

        $employee->load('trainings');
        $trainingsByCategory = $employee->trainings->groupBy('category');

        return view('employees.show', compact('employee', 'trainingsByCategory'));
    }

    public function edit(Employee $employee): View
    {
        $this->authorize('update', $employee);

        $employee->load('trainings');
        $trainingsByCategory = $employee->trainings->groupBy('category');

        return view('employees.edit', compact('employee', 'trainingsByCategory'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->authorize('update', $employee);

        $validated = $request->validated();

        DB::transaction(function () use ($employee, $validated) {
            $employee->update(Arr::except($validated, ['trainings']));
            $employee->trainings()->delete();
            $this->syncTrainings($employee, $validated['trainings'] ?? []);
        });

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee training record updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->authorize('delete', $employee);

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee record deleted successfully.');
    }

    /**
     * Persist non-empty training rows per category for an employee.
     */
    protected function syncTrainings(Employee $employee, array $trainingsByCategory): void
    {
        $categoriesConfig = config('training_categories', []);
        $rowsToCreate = [];

        foreach (EmployeeTraining::CATEGORIES as $category) {
            $rows = $trainingsByCategory[$category] ?? [];
            if (! is_array($rows)) {
                continue;
            }

            $allowedFields = $this->categoryFields($categoriesConfig[$category]['columns'] ?? []);

            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $courseName = trim((string) ($row['course_name'] ?? ''));
                if ($courseName === '') {
                    continue;
                }

                $payload = Arr::only($row, $allowedFields);
                $payload['course_name'] = $courseName;
                $payload['category'] = $category;

                $rowsToCreate[] = $payload;
            }
        }

        if ($rowsToCreate !== []) {
            $employee->trainings()->createMany($rowsToCreate);
        }
    }

    /**
     * Extract leaf field names configured for a training category.
     */
    private function categoryFields(array $columns): array
    {
        $fields = [];
        foreach ($columns as $col) {
            if (isset($col['group'])) {
                foreach ($col['children'] as $child) {
                    $fields[] = $child['field'];
                }
            } else {
                $fields[] = $col['field'];
            }
        }

        return $fields;
    }
}
