@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Deposit Fund</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Deposit Fund</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
        {{-- Success Message --}} @if (session('success'))
        <div style="color: green; font-weight: bold; margin-bottom: 10px">
            {{ session('success') }}
        </div>
        @endif {{-- Error Messages --}} @if ($errors->any())
        <div style="color: red; margin-bottom: 10px">
            <ul style="margin: 0; padding-left: 20px">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
 
        @if($fundRequests->count())
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Your Fund Requests</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                   <thead>
                    <tr>
                        <th>User</th> {{-- New --}}
                        <th>Amount</th>
                        <th>Payment ID/UTR</th>
                        <th>Screenshot</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fundRequests as $request)
                    <tr>
                        <td>
                            {{ $request->user->name ?? 'N/A' }}<br>
                            <small>({{ $request->user->user_id ?? '' }})</small>
                        </td>
                        <td>₹{{ number_format($request->amount, 2) }}</td>
                         <td>{{ $request->payment_id }}</td>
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
                        <td>
                            @if($request->status == 'pending')
                                <form action="{{ route('deposit.changeStatus', $request->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                
                                <form action="{{ route('deposit.changeStatus', $request->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            @else
                                <span>-</span>
                            @endif
                        </td>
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
