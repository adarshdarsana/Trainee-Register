<?php

use App\Models\EmployeeTraining;

return [
    EmployeeTraining::CATEGORY_BASIC => [
        'key' => EmployeeTraining::CATEGORY_BASIC,
        'title' => 'Basic Courses',
        'tbody_id' => 'tbody-basic',
        'page_break_before' => false,
        'columns' => [
            [
                'field' => 'course_name',
                'label' => 'Name of Course',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'batch_number',
                'label' => 'Batch No.',
                'type' => 'text',
                'width' => '110px',
            ],
            [
                'field' => 'order_details',
                'label' => 'Appointment Order Details',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'station',
                'label' => 'Posted Station',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'Duration',
                'children' => [
                    [
                        'field' => 'duration_text',
                        'label' => 'Period',
                        'type' => 'text',
                        'width' => '100px',
                    ],
                    [
                        'field' => 'duration_from',
                        'label' => 'From',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'duration_to',
                        'label' => 'To',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                ],
            ],
            [
                'field' => 'training_centre',
                'label' => 'Training Centre',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'station_attachment',
                'label' => 'Station Attachment',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'No. of Attempts',
                'children' => [
                    [
                        'field' => 'theory_attempts',
                        'label' => 'Theory',
                        'type' => 'number',
                        'min' => 0,
                        'width' => '80px',
                    ],
                    [
                        'field' => 'practical_attempts',
                        'label' => 'Practical',
                        'type' => 'number',
                        'min' => 0,
                        'width' => '80px',
                    ],
                ],
            ],
            [
                'field' => 'result_order_details',
                'label' => 'Result Order Details',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'remarks',
                'label' => 'Remarks',
                'type' => 'text',
                'width' => '150px',
            ],
            [
                'group' => 'Signature',
                'children' => [
                    [
                        'field' => 'employee_signature',
                        'label' => 'Employee',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'officer_signature',
                        'label' => 'Officer',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                ],
            ],
        ],
    ],

    EmployeeTraining::CATEGORY_IN_SERVICE => [
        'key' => EmployeeTraining::CATEGORY_IN_SERVICE,
        'title' => 'IV. In-Service Courses',
        'tbody_id' => 'tbody-in-service',
        'page_break_before' => true,
        'columns' => [
            [
                'field' => 'course_name',
                'label' => 'Name of Course',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'batch_number',
                'label' => 'Batch No.',
                'type' => 'text',
                'width' => '110px',
            ],
            [
                'field' => 'order_details',
                'label' => 'Deputation Order Details',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'station',
                'label' => 'Deputed From (Station)',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'Duration',
                'children' => [
                    [
                        'field' => 'duration_text',
                        'label' => 'Period',
                        'type' => 'text',
                        'width' => '100px',
                    ],
                    [
                        'field' => 'duration_from',
                        'label' => 'From',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'duration_to',
                        'label' => 'To',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                ],
            ],
            [
                'field' => 'training_centre',
                'label' => 'Training Centre',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'result',
                'label' => 'Result',
                'type' => 'select',
                'options' => ['Passed', 'Failed'],
                'width' => '120px',
            ],
            [
                'group' => 'No. of Attempts',
                'children' => [
                    [
                        'field' => 'theory_attempts',
                        'label' => 'Theory',
                        'type' => 'number',
                        'min' => 0,
                        'width' => '80px',
                    ],
                    [
                        'field' => 'practical_attempts',
                        'label' => 'Practical',
                        'type' => 'number',
                        'min' => 0,
                        'width' => '80px',
                    ],
                ],
            ],
            [
                'field' => 'result_order_details',
                'label' => 'Result Order Details',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'remarks',
                'label' => 'Remarks',
                'type' => 'text',
                'width' => '150px',
            ],
            [
                'group' => 'Signature',
                'children' => [
                    [
                        'field' => 'employee_signature',
                        'label' => 'Employee',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'officer_signature',
                        'label' => 'Officer',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                ],
            ],
        ],
    ],

    EmployeeTraining::CATEGORY_IMG => [
        'key' => EmployeeTraining::CATEGORY_IMG,
        'title' => 'V. IMG Courses',
        'tbody_id' => 'tbody-img',
        'page_break_before' => false,
        'columns' => [
            [
                'field' => 'course_name',
                'label' => 'Name of Course',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'stp_type',
                'label' => 'STP / Non STP',
                'type' => 'select',
                'options' => ['STP', 'Non STP'],
                'width' => '120px',
            ],
            [
                'field' => 'batch_number',
                'label' => 'Batch No.',
                'type' => 'text',
                'width' => '110px',
            ],
            [
                'field' => 'order_details',
                'label' => 'Order Details',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'station',
                'label' => 'Station / Office',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'Duration',
                'children' => [
                    [
                        'field' => 'duration_text',
                        'label' => 'Period',
                        'type' => 'text',
                        'width' => '100px',
                    ],
                    [
                        'field' => 'duration_from',
                        'label' => 'From',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'duration_to',
                        'label' => 'To',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                ],
            ],
            [
                'field' => 'training_centre',
                'label' => 'Training Centre',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'result',
                'label' => 'Result',
                'type' => 'select',
                'options' => ['Completed', 'Discontinued'],
                'width' => '135px',
            ],
            [
                'field' => 'remarks',
                'label' => 'Remarks',
                'type' => 'text',
                'width' => '150px',
            ],
            [
                'group' => 'Signature',
                'children' => [
                    [
                        'field' => 'employee_signature',
                        'label' => 'Employee',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'officer_signature',
                        'label' => 'Officer',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                ],
            ],
        ],
    ],

    EmployeeTraining::CATEGORY_NCDC_NFSC => [
        'key' => EmployeeTraining::CATEGORY_NCDC_NFSC,
        'title' => 'VI. NCDC / NFSC Courses',
        'tbody_id' => 'tbody-ncdc-nfsc',
        'page_break_before' => false,
        'columns' => [
            [
                'field' => 'course_name',
                'label' => 'Name of Course',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'conducted_by',
                'label' => 'Conducted By',
                'type' => 'select',
                'options' => ['NCDC', 'NFSC'],
                'width' => '120px',
            ],
            [
                'field' => 'batch_number',
                'label' => 'Batch No.',
                'type' => 'text',
                'width' => '110px',
            ],
            [
                'field' => 'order_details',
                'label' => 'Order Details',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'station',
                'label' => 'Station / Office',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'Duration',
                'children' => [
                    [
                        'field' => 'duration_text',
                        'label' => 'Period',
                        'type' => 'text',
                        'width' => '100px',
                    ],
                    [
                        'field' => 'duration_from',
                        'label' => 'From',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'duration_to',
                        'label' => 'To',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                ],
            ],
            [
                'field' => 'training_centre',
                'label' => 'Training Centre',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'result',
                'label' => 'Result',
                'type' => 'select',
                'options' => ['Completed', 'Discontinued'],
                'width' => '135px',
            ],
            [
                'field' => 'remarks',
                'label' => 'Remarks',
                'type' => 'text',
                'width' => '150px',
            ],
            [
                'group' => 'Signature',
                'children' => [
                    [
                        'field' => 'employee_signature',
                        'label' => 'Employee',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'officer_signature',
                        'label' => 'Officer',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                ],
            ],
        ],
    ],

    EmployeeTraining::CATEGORY_OTHER => [
        'key' => EmployeeTraining::CATEGORY_OTHER,
        'title' => 'VII. Other Trainings',
        'tbody_id' => 'tbody-other',
        'page_break_before' => true,
        'columns' => [
            [
                'field' => 'course_name',
                'label' => 'Name of Course',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'conducted_by',
                'label' => 'Conducted By',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'field' => 'batch_number',
                'label' => 'Batch No.',
                'type' => 'text',
                'width' => '110px',
            ],
            [
                'field' => 'order_details',
                'label' => 'Order Details',
                'type' => 'text',
                'width' => '180px',
            ],
            [
                'field' => 'station',
                'label' => 'Station / Office',
                'type' => 'text',
                'width' => '160px',
            ],
            [
                'group' => 'Duration',
                'children' => [
                    [
                        'field' => 'duration_text',
                        'label' => 'Period',
                        'type' => 'text',
                        'width' => '100px',
                    ],
                    [
                        'field' => 'duration_from',
                        'label' => 'From',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'duration_to',
                        'label' => 'To',
                        'type' => 'date',
                        'width' => '130px',
                    ],
                ],
            ],
            [
                'field' => 'training_centre',
                'label' => 'Training Centre',
                'type' => 'text',
                'width' => '170px',
            ],
            [
                'field' => 'result',
                'label' => 'Result',
                'type' => 'select',
                'options' => ['Successfully completed', 'Discontinued'],
                'width' => '165px',
            ],
            [
                'field' => 'remarks',
                'label' => 'Remarks',
                'type' => 'text',
                'width' => '150px',
            ],
            [
                'group' => 'Signature',
                'children' => [
                    [
                        'field' => 'employee_signature',
                        'label' => 'Employee',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                    [
                        'field' => 'officer_signature',
                        'label' => 'Officer',
                        'type' => 'text',
                        'width' => '130px',
                    ],
                ],
            ],
        ],
    ],
];
