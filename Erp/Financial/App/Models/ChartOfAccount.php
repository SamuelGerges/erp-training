<?php

namespace Erp\Financial\App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'name_ar',
        'name_en',
        'type',
        'parent_id',
        'level',
        'is_postable',
    ];
}
