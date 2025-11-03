@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4">All Users Activation Reward Bonus</h2>

        <table class="w-full border-collapse border border-gray-300 text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 p-2">User</th>
                    <th class="border border-gray-300 p-2">Date</th>
                    <th class="border border-gray-300 p-2">Amount</th>
                    <th class="border border-gray-300 p-2">Plan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rewards as $reward)
                <tr>
                    <td class="border border-gray-300 p-2">{{ $reward['user'] }}</td>
                    <td class="border border-gray-300 p-2">{{ $reward['date'] }}</td>
                    <td class="border border-gray-300 p-2">₹ {{ number_format($reward['amount'], 2) }}</td>
                    <td class="border border-gray-300 p-2">{{ $reward['plan'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-3 text-gray-500">No rewards available</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
