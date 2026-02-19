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

class VacationRequestController extends Controller
{
    public function index()
    {
        $vacations = VacationRequest::with('employee')
            ->latest()
            ->get();

        $employees = Employee::all();

        return view('financial::vacations.index', compact('vacations', 'employees'));
    }

    public function store(Request $request){
        $request->validate([
           'employee_id' => 'required',
           'date_from'   => 'required|date',
           'date_to'     => 'required|date|after_or_equal:date_from',
           'leave_type'  => 'required',
        ]);

        $from = Carbon::parse($request->date_from);
        $to   = Carbon::parse($request->date_to);

        $days = $from->diffInDays($to) + 1;

        $employee = Employee::query()->findOrFail($request->employee_id);

        // Demo cost
        $amount = (float) ($days * (float) $employee->daily_rate);


        // Choose accounts from your seeded IDs
        $debitAccountId  = 24; // Payroll expenses (Expense)
        $creditAccountId = 19; // Salary entitlements (Liability)



        DB::transaction(function () use ($request, $employee, $days, $amount, $debitAccountId, $creditAccountId) {

            // 1) create vacation
            $vacation = VacationRequest::query()
                ->create([
                     'employee_id' => $employee->id,
                     'date_from'   => $request->date_from,
                     'date_to'     => $request->date_to,
                     'days_count'  => $days,
                     'leave_type'  => $request->leave_type,
                ]);

            // 2) create GL journal
            $journal = GlJournal::query()
                ->create([
                     'user_id'       => auth()->id(),
                     'journal_date'  => now()->toDateString(),
                     'reference'     => 'VAC-' . $vacation->id,
                     'description'   => "Vacation request #{$vacation->id} for employee {$employee->name} ({$days} days)",
                     'employee_id'   => $employee->id,   // you said no FK -> ok
                     'source_module' => 'HR',
                     'source_type'   => 'vacation_requests',
                     'source_id'     => $vacation->id,
                     'status'        => 'posted',
                ]);

            // 3) journal lines (balanced)
            GlJournalLine::query()->insert([
               [
                   'journal_id'     => $journal->id,
                   'account_id'     => $debitAccountId,
                   'debit'          => $amount,
                   'credit'         => 0,
                   'remark'         => 'Vacation expense',
                   'created_at'     => now(),
                   'updated_at'     => now(),
               ],
               [
                   'journal_id'     => $journal->id,
                   'account_id'     => $creditAccountId,
                   'debit'          => 0,
                   'credit'         => $amount,
                   'remark'         => 'Vacation payable',
                   'created_at'     => now(),
                   'updated_at'     => now(),
               ],
           ]);
        });

        return redirect()->route('vacation.index')->with('success', 'Vacation added + GL journal posted.');
    }
}
