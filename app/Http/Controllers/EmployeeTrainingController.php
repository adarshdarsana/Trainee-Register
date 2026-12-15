<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeTrainingController extends Controller
{
    public function index(): View
    {
        return view('employees.index');
    }

    public function create(): View
    {
        return view('employees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('employees.index');
    }

    public function show(Employee $employee): View
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        return redirect()->route('employees.show', $employee);
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        return redirect()->route('employees.index');
    }
}
