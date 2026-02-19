@extends('core::layouts.app')

@section('title','Vacation Requests')

@section('content')

    <h2 class="text-2xl font-bold mb-4">Vacation Requests</h2>

    {{-- Add Vacation Button --}}
    <button id="showFormBtn"
            class="bg-blue-600 text-black px-4 py-2 rounded mb-4">
        + Add Vacation
    </button>

    {{-- Vacation Form --}}
    <div id="vacationForm" class="hidden bg-white p-4 rounded border mb-6">

        <form method="POST" action="{{ route('vacation.store') }}">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                {{-- Employee --}}
                <div>
                    <label class="block mb-1">Employee</label>
                    <select name="employee_id" class="w-full border rounded p-2" required>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Leave Type --}}
                <div>
                    <label class="block mb-1">Leave Type</label>
                    <select name="leave_type" class="w-full border rounded p-2">
                        <option value="annual">Annual</option>
                        <option value="sick">Sick</option>
                        <option value="unpaid">Unpaid</option>
                    </select>
                </div>

                {{-- Date From --}}
                <div>
                    <label class="block mb-1">Date From</label>
                    <input type="date" name="date_from"
                           class="w-full border rounded p-2" required>
                </div>

                {{-- Date To --}}
                <div>
                    <label class="block mb-1">Date To</label>
                    <input type="date" name="date_to"
                           class="w-full border rounded p-2" required>
                </div>

            </div>

            <button type="submit"
                    class="mt-4 bg-green-600 text-black px-4 py-2 rounded">
                Save Vacation
            </button>
        </form>
    </div>

    {{-- Vacation Table --}}
    <div class="bg-white rounded border overflow-x-auto">
        <table class="w-full border-collapse text-center">

            <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border">#</th>
                <th class="p-3 border">Employee</th>
                <th class="p-3 border">From</th>
                <th class="p-3 border">To</th>
                <th class="p-3 border">Days</th>
                <th class="p-3 border">Type</th>
            </tr>
            </thead>

            <tbody>
            @forelse($vacations as $vac)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 border">{{ $vac->id }}</td>
                    <td class="p-3 border">{{ $vac->employee->name ?? '-' }}</td>
                    <td class="p-3 border">{{ $vac->date_from }}</td>
                    <td class="p-3 border">{{ $vac->date_to }}</td>
                    <td class="p-3 border">{{ $vac->days_count }}</td>
                    <td class="p-3 border">{{ ucfirst($vac->leave_type) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-4 text-gray-500 border">
                        No vacation requests found.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>


    {{-- Toggle Script --}}
    <script>
        document.getElementById('showFormBtn')
            .addEventListener('click', function () {
                document.getElementById('vacationForm')
                    .classList.toggle('hidden');
            });
    </script>

@endsection
