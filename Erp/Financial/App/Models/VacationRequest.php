<?php

namespace Erp\Financial\App\Models;

use Illuminate\Database\Eloquent\Model;

class VacationRequest extends Model
{
    protected $table = 'vacation_requests';

    protected $fillable = [
        'employee_id',
        'leave_type',
        'date_from',
        'date_to',
        'days_count',

    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
