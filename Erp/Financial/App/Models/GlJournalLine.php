<?php

namespace Erp\Financial\App\Models;

use Illuminate\Database\Eloquent\Model;

class GlJournalLine extends Model
{
    protected $table = 'gl_journal_lines';

    protected $fillable = [
        'journal_id',
        'account_id',
        'debit',
        'credit',
        'remark',
    ];
}
