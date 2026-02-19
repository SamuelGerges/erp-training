@extends('core::layouts.app')

@section('title','Account Statement')

@section('content')

    <h2 class="text-2xl font-bold mb-4">Employee Account Statement</h2>

    {{-- Filter --}}
    <div class="bg-white p-4 rounded border mb-4">
        <form method="GET" action="{{ route('gl.statement') }}" class="flex gap-3 items-end">

            <div>
                <label class="block mb-1">Employee</label>
                <select name="employee_id" class="border rounded p-2 w-64">
                    <option value="">-- Select Employee --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" @selected((string)$employeeId === (string)$emp->id)>
                            {{ $emp->name }} ({{ $emp->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="bg-gray-900 text-black px-4 py-2 rounded">
                Filter
            </button>

            @if($employeeId)
                <a href="{{ route('gl.statement') }}" class="px-4 py-2 rounded border">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Totals --}}
    @if($employeeId)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-white p-4 rounded border text-center">
                <div class="text-gray-600">Total Debit</div>
                <div class="text-xl font-bold">{{ number_format($totals['debit'], 2) }}</div>
            </div>
            <div class="bg-white p-4 rounded border text-center">
                <div class="text-gray-600">Total Credit</div>
                <div class="text-xl font-bold">{{ number_format($totals['credit'], 2) }}</div>
            </div>
            <div class="bg-white p-4 rounded border text-center">
                <div class="text-gray-600">Ending Balance</div>
                <div class="text-xl font-bold">{{ number_format($totals['balance'], 2) }}</div>
            </div>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded border overflow-x-auto">
        <table class="w-full border-collapse text-center">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border">Date</th>
                <th class="p-3 border">Ref</th>
                <th class="p-3 border">Description</th>
                <th class="p-3 border">Account</th>
                <th class="p-3 border">Debit</th>
                <th class="p-3 border">Credit</th>
                <th class="p-3 border">Balance</th>
            </tr>
            </thead>

            <tbody>
            @forelse($lines as $row)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 border">{{ $row->journal_date }}</td>
                    <td class="p-3 border">{{ $row->reference ?? '-' }}</td>
                    <td class="p-3 border">{{ $row->description ?? $row->remark ?? '-' }}</td>
                    <td class="p-3 border">{{ $row->account_name }}</td>
                    <td class="p-3 border">{{ number_format($row->debit, 2) }}</td>
                    <td class="p-3 border">{{ number_format($row->credit, 2) }}</td>
                    <td class="p-3 border font-semibold">{{ number_format($row->balance, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 text-gray-500 border">
                        @if($employeeId)
                            No movements found for this employee.
                        @else
                            Select an employee to show statement.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

@endsection
