<?php

namespace Erp\Financial\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Erp\Financial\App\Models\Employee;
use Erp\Financial\App\Models\GlJournal;
use Erp\Financial\App\Models\GlJournalLine;
use Erp\Financial\App\Models\VacationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountStatementController extends Controller
{
    public function index(Request $request)
    {
        $employees  = Employee::query()->orderBy('name')->get();
        $employeeId = $request->query('employee_id');

        $lines = collect();
        $runningBalance = 0;

        if ($employeeId) {
            // We rely on gl_journals.employee_id (no FK, as you prefer)
            $lines = GlJournalLine::query()
                ->select([
                     'gl_journal_lines.id',
                     'gl_journal_lines.debit',
                     'gl_journal_lines.credit',
                     'gl_journal_lines.remark',
                     'j.journal_date',
                     'j.reference',
                     'j.description',
                     'a.name_en as account_name',
               ])
                ->join('gl_journals as j', 'gl_journal_lines.journal_id', '=', 'j.id')
                ->join('chart_of_accounts as a', 'gl_journal_lines.account_id', '=', 'a.id')
                ->where('j.employee_id', $employeeId)
                ->orderBy('j.journal_date')
                ->orderBy('gl_journal_lines.id')
                ->get();

            // compute running balance: debit - credit
            $runningBalance = 0;
            $lines          = $lines->map(function ($row) use (&$runningBalance) {
                $runningBalance += ((float)$row->debit - (float)$row->credit);
                $row->balance   = $runningBalance;
                return $row;
            });
        }

        $totals = [
            'debit'   => $lines->sum('debit'),
            'credit'  => $lines->sum('credit'),
            'balance' => $lines->last()->balance ?? 0,
        ];

        return view('financial::account_statement.account-statement', compact('employees', 'employeeId', 'lines', 'totals'));
    }
}
