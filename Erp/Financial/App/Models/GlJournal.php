<?php

namespace Erp\Financial\App\Models;

use Illuminate\Database\Eloquent\Model;

class GlJournal extends Model
{
    protected $table = 'gl_journals';

    protected $fillable = [
        'journal_date',
        'reference',
        'description',
        'user_id',
        'employee_id',
        'source_module',
        'source_type',
        'source_id',
        'status',
    ];
}
