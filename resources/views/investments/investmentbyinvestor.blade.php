@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Investment</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Investment</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-sm-12 mt-5 text-end">
         @php $user = session('user'); @endphp
         @if ($user && $user->role === 'admin')
        <a href="{{ route('investors.index') }}" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Investors List
        </a>
         @else
         <a href="{{ route('agent.invest') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Invest
        </a>
         @endif
    </div>
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <div class="tresponsive">
                <h5>Investment Details </h5>
                <p><strong>Investor:</strong> {{ $investments[0]->investor->name?? 'NA'}}</p>
                <table class="table table-striped">
                    <tr>
                        <th>ID</th>
                        <th>Investor</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Invested At</th>
                        <th>Closed At</th>
                        <th>Action</th>
                    </tr>
                    @foreach($investments as $investment)
                    <tr>
                        <td>{{ $investment->id }}</td>
                        <td>{{ $investment->investor->name }}</td>
                        <td>{{ $investment->plan->name }}</td>
                        <td>{{ $investment->amount }}</td>
                        <td>{{ $investment->invested_at }}</td>
                        <td>
                             @php
                            $user = session('user');
                            @endphp
                            
                                @if(is_null($investment->closed_at))
                                    @if ($user && $user->role === 'admin')
                                    <form action="{{ route('investment.close', $investment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-danger btn-sm">Close Investment</button>
                                    </form>
                                     @endif
                                @else
                                <span class="text-danger fw-bold">Account Closed</span><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($investment->closed_at)->format('d M Y, h:i A') }}</small>
                                @endif
                            
                            
                        </td>

                        <td>
                            @php
                            $user = session('user');
                            @endphp
                            @if ($user && $user->role === 'admin')
                            <a href="{{ route('investor.vouchers', [$investment->investor_id, $investment->id]) }}" class="btn btn-sm btn-primary my-1">
                                View Vouchers
                            </a>

                            <a href="{{ route('investments.commissions', $investment->id) }}" class="btn btn-sm btn-primary">
                                View Commission
                            </a>
                            @elseif ($user && $user->role === 'agent')
                            <a href="{{ route('agent.investor.vouchers', [$investment->investor_id, $investment->id]) }}" class="btn btn-sm btn-primary my-1">
                                View Vouchers
                            </a>

                            <a href="{{ route('investments.agentcommissions', $investment->id) }}" class="btn btn-sm btn-primary">
                                View Commission
                            </a>
                            @endif
                            @if ($user && $user->role === 'investor')
                            <a href="{{ route('investor.voucherlist', [$investment->investor_id, $investment->id]) }}" class="btn btn-sm btn-primary my-1">
                                View Vouchers
                            </a>
                            @endif
                            <a href="{{ route('investment.downloadReceipt', $investment->id) }}" class="btn btn-sm btn-success my-1">
                                Download Receipt
                            </a>

                        </td>
                    </tr>
                    @endforeach
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection