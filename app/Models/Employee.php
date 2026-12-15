<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'pen',
        'designation',
        'rank_number',
        'station_office',
        'district',
        'region',
        'executive_status',
        'date_of_entry',
        'date_of_birth',
        'date_of_retirement',
        'academic_qualification',
        'technical_qualification',
        'home_address',
        'particulars_remarks',
        'general_remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_of_entry' => 'date',
            'date_of_birth' => 'date',
            'date_of_retirement' => 'date',
        ];
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(EmployeeTraining::class)->orderBy('id');
    }

    public function basicCourses(): HasMany
    {
        return $this->trainings()->where('category', EmployeeTraining::CATEGORY_BASIC);
    }

    public function inServiceCourses(): HasMany
    {
        return $this->trainings()->where('category', EmployeeTraining::CATEGORY_IN_SERVICE);
    }

    public function imgCourses(): HasMany
    {
        return $this->trainings()->where('category', EmployeeTraining::CATEGORY_IMG);
    }

    public function ncdcNfscCourses(): HasMany
    {
        return $this->trainings()->where('category', EmployeeTraining::CATEGORY_NCDC_NFSC);
    }

    public function otherTrainings(): HasMany
    {
        return $this->trainings()->where('category', EmployeeTraining::CATEGORY_OTHER);
    }
}
