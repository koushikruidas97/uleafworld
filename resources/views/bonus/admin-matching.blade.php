@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-xl font-semibold mb-4">All Users - Creative Matching Bonus</h2>

    <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
        <table class="min-w-full border border-gray-300 text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">User ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Left MP</th>
                    <th class="border p-2">Right MP</th>
                    <th class="border p-2">Pairs Today</th>
                    <th class="border p-2">Bonus Today</th>
                    <th class="border p-2">Monthly Bonus</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bonusData as $data)
                <tr>
                    <td class="border p-2">{{ $data['user']->id }}</td>
                    <td class="border p-2">{{ $data['user']->name }}</td>
                    <td class="border p-2">{{ $data['user']->left_mp }}</td>
                    <td class="border p-2">{{ $data['user']->right_mp }}</td>
                    <td class="border p-2">{{ $data['pairsToday'] }}</td>
                    <td class="border p-2">₹ {{ number_format($data['bonusToday'], 2) }}</td>
                    <td class="border p-2">₹ {{ number_format($data['bonusMonthly'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
