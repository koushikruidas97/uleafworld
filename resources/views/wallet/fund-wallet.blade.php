@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fa fa-folder"></i> Fund Wallet</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Fund Wallet</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
       @if ($errors->any())
        <div style="color: red; margin-bottom: 10px">
            <ul style="margin: 0; padding-left: 20px">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
       
        @if($fundRequests->count())
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="mb-0">Current Wallet Balance:</h5>
                <p style="font-size: 24px; font-weight: bold;">₹{{ number_format($user->fund_wallet, 2) }}</p>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Fund History</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Screenshot</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fundRequests as $request)
                        <tr>
                            <td>₹{{ number_format($request->amount, 2) }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $request->screenshot) }}" target="_blank">View</a>
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($request->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                                @else
                                <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $request->created_at->format('d M Y h:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
