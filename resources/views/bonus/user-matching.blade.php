@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-xl font-semibold mb-4">My Creative Matching Bonus</h2>

    <div class="bg-white shadow rounded-lg p-6">
        <p><strong>Left MP:</strong> {{ $leftMP }}</p>
        <p><strong>Right MP:</strong> {{ $rightMP }}</p>
        <p><strong>Pairs Today:</strong> {{ $pairsToday }}</p>
        <p><strong>Bonus Today:</strong> ₹ {{ number_format($bonusToday, 2) }}</p>
        <p><strong>Estimated Monthly Bonus:</strong> ₹ {{ number_format($bonusMonthly, 2) }}</p>
    </div>
</div>
@endsection
