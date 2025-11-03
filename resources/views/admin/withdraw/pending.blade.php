@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-wallet"></i> Pending Withdrawal Requests</p>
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
                                <th>Pay Through</th>
                                <th>Bank</th>
                                <th>Account Name</th>
                                <th>Account No</th>
                                <th>IFSC</th>
                                <th>Requested At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($withdrawals as $index => $w)
                                <tr>
                                    <td>{{ $withdrawals->firstItem() + $index }}</td>
                                    <td>{{ $w->agent->name ?? 'N/A' }}<br><small>ID: {{ $w->agent_id }}</small></td>
                                    <td>{{ ucfirst($w->wallet_name) }}</td>
                                    <td>₹ {{ number_format($w->amount, 2) }}</td>
                                    <td>{{ $w->pay_through }}</td>
                                    <td>{{ $w->bank_name ?? '-' }}</td>
                                    <td>{{ $w->acc_name ?? '-' }}</td>
                                    <td>{{ $w->acc_no ?? '-' }}</td>
                                    <td>{{ $w->ifsc ?? '-' }}</td>
                                    <td>{{ $w->created_at->format('d M Y h:i A') }}</td>
                                    <td>
                                        <form action="{{ route('admin.withdrawals.approve', $w->id) }}" method="POST" onsubmit="return confirm('Approve this withdrawal?')">
                                            @csrf
                                            @method('POST')
                                            <button class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center">No pending withdrawal requests.</td>
                                </tr>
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
