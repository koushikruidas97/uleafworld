@extends('layouts.app')

@section('content')
<div class="container">
    <h3>My ULEAF Matching Bonus</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>UP Earned</th>
                <th>Amount (Rs)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bonuses as $bonus)
            <tr>
                <td>{{ $bonus->date->format('d-m-Y') }}</td>
                <td>{{ $bonus->uleaf_point }}</td>
                <td>{{ $bonus->amount }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
