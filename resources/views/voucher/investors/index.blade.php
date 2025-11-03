@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-users"></i> Interest List</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Interest List</span>
                </p>
            </div>
        </div>
    </div>
    @php
    $user = session('user');
    @endphp
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <h2>Investment Details</h2>
                <p>Investor Name: {{ $investor->name ?? 'N/A' }}</p>
                <p>Investment ID: {{ $investmentId }}</p>
                <div class="tresponsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Interest Amount</th>
                            <th>Settled</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vouchers as $voucher)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($voucher->month)->format('F Y') }}</td>
                            <td>₹{{ number_format($voucher->interest_amount, 2) }}</td>
                            <td>
                                @if($voucher->settled)
                                ✅ Settled
                                @else
                                ❌ Not Settled
                                @endif
                            </td>
                            <td>

                                @if ($user && $user->role === 'admin')
                                @if(!$voucher->settled)
                                <form action="{{ route('voucher.settle', $voucher->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH') <!-- Keep this if you use PATCH in route -->
                                    <button type="submit" class="btn btn-success btn-sm">Settle</button>
                                </form>

                                @else
                                <button class="btn btn-secondary btn-sm" disabled>Settled</button>
                                @endif
                                @endif
                                @if ($user && $user->role === 'admin')
                                <a href="{{ route('voucher.download', $voucher->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                    Download PDF
                                </a>
                                @elseif ($user && $user->role === 'agent')
                                <a href="{{ route('agent.voucher.download', $voucher->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                    Download PDF
                                </a>
                                @elseif ($user && $user->role === 'investor')
                                 <a href="{{ route('investor.voucher.download', $voucher->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                    Download PDF
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection