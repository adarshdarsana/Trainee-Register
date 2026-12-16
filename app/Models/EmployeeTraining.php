<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeTraining extends Model
{
    use HasFactory;

    public const CATEGORY_BASIC = 'basic';

    public const CATEGORY_IN_SERVICE = 'in_service';

    public const CATEGORY_IMG = 'img';

    public const CATEGORY_NCDC_NFSC = 'ncdc_nfsc';

    public const CATEGORY_OTHER = 'other';

    public const CATEGORIES = [
        self::CATEGORY_BASIC,
        self::CATEGORY_IN_SERVICE,
        self::CATEGORY_IMG,
        self::CATEGORY_NCDC_NFSC,
        self::CATEGORY_OTHER,
    ];

    protected $fillable = [
        'employee_id',
        'category',
        'course_name',
        'stp_type',
        'batch_number',
        'order_details',
        'station',
        'duration_text',
        'duration_from',
        'duration_to',
        'training_centre',
        'station_attachment',
        'conducted_by',
        'result',
        'theory_attempts',
        'practical_attempts',
        'result_order_details',
        'remarks',
        'employee_signature',
        'officer_signature',
    ];

    protected function casts(): array
    {
        return [
            'duration_from' => 'date',
            'duration_to' => 'date',
            'theory_attempts' => 'integer',
            'practical_attempts' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
