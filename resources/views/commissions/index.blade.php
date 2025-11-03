@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-coins"></i> Transaction</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Transaction List</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <div class="tresponsive">
                <table class="table table-striped">
                    <tr>
                        <th>Commission ID</th>
                        <th>Investment ID</th>
                        <th>Agent</th>
                        <th>Amount</th>
                        <th>Level</th>
                        <th>Date</th>
                    </tr>
                    @foreach($commissions as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->investment_id }}</td>
                        <td>{{ $c->agent->name }} (ID: {{ $c->agent->user_id }})</td>
                        <td>{{ $c->amount }}</td>
                        <td>{{ $c->level }}</td>
                        <td>{{ $c->created_at }}</td>
                    </tr>
                    @endforeach
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection