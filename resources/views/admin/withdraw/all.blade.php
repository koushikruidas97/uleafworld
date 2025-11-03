@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-wallet"></i> All Withdrawals</p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <div class="tresponsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Agent</th>
                                <th>Wallet</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Pay Through</th>
                                <th>Bank</th>
                                <th>Account</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($withdrawals as $index => $w)
                                <tr>
                                    <td>{{ $withdrawals->firstItem() + $index }}</td>
                                    <td>{{ $w->agent->name ?? 'N/A' }}</td>
                                    <td>{{ ucfirst($w->wallet_name) }}</td>
                                    <td>₹ {{ number_format($w->amount, 2) }}</td>
                                    <td>
                                        @if($w->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($w->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $w->pay_through }}</td>
                                    <td>{{ $w->bank_name }}</td>
                                    <td>{{ $w->acc_no }}</td>
                                    <td>{{ $w->created_at->format('d M Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="text-center">No withdrawals found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $withdrawals->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
